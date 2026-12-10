<?php
/**
 * Verificador de instalacion de Matricula EJ Asistida.
 *
 * Que hace:
 *  1. Comprueba la conexion con MySQL y que las tablas existan.
 *  2. Crea (o restablece) la cuenta administrativa inicial usando password_hash().
 *  3. Revisa que la carpeta de comprobantes exista y tenga permisos de escritura.
 *
 * Ejecutalo UNA sola vez despues de importar database/matricula_ej.sql
 * y luego elimina este archivo.
 */
declare(strict_types=1);

$raiz = dirname(__DIR__);
require $raiz . '/config/config.php';
require $raiz . '/app/core/helpers.php';
require $raiz . '/app/core/Database.php';

// Solo se permite la ejecucion desde la propia maquina (XAMPP local)
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    exit('Este instalador solo puede ejecutarse desde localhost.');
}

$resultados = [];

function paso(array &$r, string $titulo, bool $ok, string $detalle): void
{
    $r[] = ['titulo' => $titulo, 'ok' => $ok, 'detalle' => $detalle];
}

// 1. Conexion
try {
    $pdo = Database::conexion();
    paso($resultados, 'Conexion con MySQL', true, 'Conectado a la base de datos "' . DB_NAME . '".');
} catch (Throwable $e) {
    paso($resultados, 'Conexion con MySQL', false, $e->getMessage());
    $pdo = null;
}

// 2. Tablas
$tablasOk = false;
if ($pdo !== null) {
    $esperadas = ['usuarios', 'cursos', 'estudiantes', 'matriculas', 'pagos', 'metodos_pago', 'historial_estados'];
    $existen   = [];
    foreach (Database::todos('SHOW TABLES') as $fila) {
        $existen[] = strtolower((string) reset($fila));
    }
    $faltan   = array_diff($esperadas, $existen);
    $tablasOk = $faltan === [];
    paso($resultados, 'Estructura de la base de datos', $tablasOk,
        $tablasOk
            ? 'Las ' . count($esperadas) . ' tablas del modelo fueron encontradas.'
            : 'Faltan tablas: ' . implode(', ', $faltan) . '. Importa database/matricula_ej.sql desde phpMyAdmin.');
}

// 3. Cuenta administrativa
if ($tablasOk) {
    try {
        $hash     = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
        $existente = Database::uno('SELECT id FROM usuarios WHERE usuario = :u LIMIT 1', [':u' => ADMIN_USUARIO]);

        if ($existente !== null) {
            Database::ejecutar(
                "UPDATE usuarios SET password_hash = :hash, activo = 1, rol = 'admin' WHERE id = :id",
                [':hash' => $hash, ':id' => $existente['id']]
            );
            $detalle = 'Contrasena del usuario "' . ADMIN_USUARIO . '" restablecida.';
        } else {
            Database::ejecutar(
                'INSERT INTO usuarios (usuario, nombres, apellidos, email, password_hash, rol, activo)
                 VALUES (:usuario, :nombres, :apellidos, :email, :hash, :rol, 1)',
                [
                    ':usuario'   => ADMIN_USUARIO,
                    ':nombres'   => ADMIN_NOMBRES,
                    ':apellidos' => ADMIN_APELLIDOS,
                    ':email'     => ADMIN_EMAIL,
                    ':hash'      => $hash,
                    ':rol'       => 'admin',
                ]
            );
            $detalle = 'Usuario administrador "' . ADMIN_USUARIO . '" creado.';
        }

        paso($resultados, 'Cuenta administrativa', true, $detalle . ' Contrasena: ' . ADMIN_PASSWORD);
    } catch (Throwable $e) {
        paso($resultados, 'Cuenta administrativa', false, $e->getMessage());
    }
}

// 3.b Cuenta de operador incluida en los datos de prueba
if ($tablasOk) {
    try {
        $operador = Database::uno('SELECT id FROM usuarios WHERE usuario = :u LIMIT 1', [':u' => 'operador']);
        if ($operador !== null) {
            Database::ejecutar(
                'UPDATE usuarios SET password_hash = :hash, activo = 1 WHERE id = :id',
                [':hash' => password_hash(OPERADOR_PASSWORD, PASSWORD_DEFAULT), ':id' => $operador['id']]
            );
            paso($resultados, 'Cuenta de operador', true,
                'Usuario "operador" habilitado. Contrasena: ' . OPERADOR_PASSWORD);
        }
    } catch (Throwable $e) {
        paso($resultados, 'Cuenta de operador', false, $e->getMessage());
    }
}

// 4. Carpeta de comprobantes
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0775, true);
}
$escritura = is_dir(UPLOAD_DIR) && is_writable(UPLOAD_DIR);
paso($resultados, 'Carpeta de comprobantes', $escritura,
    $escritura ? 'Lista para recibir archivos: public/uploads/comprobantes' : 'La carpeta no existe o no tiene permisos de escritura.');

// 5. Extensiones de PHP
$pdoMysql = extension_loaded('pdo_mysql');
$fileinfo = extension_loaded('fileinfo');
paso($resultados, 'Extensiones de PHP', $pdoMysql && $fileinfo,
    'pdo_mysql: ' . ($pdoMysql ? 'activa' : 'INACTIVA') . ' | fileinfo: ' . ($fileinfo ? 'activa' : 'INACTIVA')
    . ' | PHP ' . PHP_VERSION);

$todoOk = array_reduce($resultados, static fn($acc, $p) => $acc && $p['ok'], true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalacion - <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body class="cuerpo-simple">
<main class="contenedor contenedor-estrecho" style="padding:48px 20px;">
    <h1>Verificacion de instalacion</h1>
    <p class="texto-apoyo"><?= e(APP_NAME) ?> &middot; <?= e(APP_INSTITUCION) ?></p>

    <div class="tarjeta">
        <?php foreach ($resultados as $p): ?>
            <div class="instalador-fila">
                <span class="pastilla <?= $p['ok'] ? 'pastilla-ok' : 'pastilla-error' ?>">
                    <?= $p['ok'] ? 'OK' : 'ERROR' ?>
                </span>
                <div>
                    <strong><?= e($p['titulo']) ?></strong>
                    <p class="texto-apoyo"><?= e($p['detalle']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($todoOk): ?>
        <div class="alerta alerta-exito">
            Instalacion verificada. Ya puedes ingresar al sistema.
            <strong>Elimina este archivo (public/instalar.php) antes de entregar el proyecto.</strong>
        </div>
        <p>
            <a class="boton boton-primario" href="index.php?r=home">Ir al inicio</a>
            <a class="boton boton-secundario" href="index.php?r=login">Panel administrativo</a>
        </p>
    <?php else: ?>
        <div class="alerta alerta-error">
            Corrige los puntos marcados como ERROR y vuelve a cargar esta pagina.
        </div>
    <?php endif; ?>
</main>
</body>
</html>
