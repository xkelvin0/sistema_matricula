<?php
declare(strict_types=1);

/** Escapa cualquier texto antes de imprimirlo (proteccion contra XSS). */
function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Carpeta publica desde la que se sirve la aplicacion, calculada en tiempo de ejecucion. */
function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $base   = rtrim(dirname($script), '/');
    return $base;
}

/** URL de una ruta interna: url('cursos') => /.../public/index.php?r=cursos */
function url(string $ruta = 'home', array $parametros = []): string
{
    $query = array_merge(['r' => $ruta], $parametros);
    return base_url() . '/index.php?' . http_build_query($query);
}

/** URL de un recurso estatico dentro de /public. */
function asset(string $ruta): string
{
    return base_url() . '/' . ltrim($ruta, '/');
}

/** Redireccion interna segura. */
function redirigir(string $ruta, array $parametros = []): void
{
    header('Location: ' . url($ruta, $parametros));
    exit;
}

/** Devuelve el token CSRF de la sesion (lo crea si no existe). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Campo oculto con el token CSRF para los formularios. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Valida el token CSRF recibido por POST; corta la ejecucion si no coincide. */
function csrf_verificar(): void
{
    $recibido = $_POST['csrf_token'] ?? '';
    if (!is_string($recibido) || $recibido === '' || !hash_equals(csrf_token(), $recibido)) {
        http_response_code(419);
        exit('<h1>Sesion expirada</h1><p>Vuelve a cargar el formulario e intentalo nuevamente.</p>');
    }
}

/** Guarda un mensaje flash para la siguiente peticion. */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Devuelve y limpia los mensajes flash pendientes. */
function flash_obtener(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

/** Recupera un valor previamente enviado en un formulario con error. */
function viejo(string $campo, string $defecto = ''): string
{
    return (string) ($_SESSION['viejo'][$campo] ?? $defecto);
}

function guardar_viejo(array $datos): void
{
    $_SESSION['viejo'] = $datos;
}

function limpiar_viejo(): void
{
    unset($_SESSION['viejo'], $_SESSION['errores']);
}

function errores_formulario(): array
{
    return $_SESSION['errores'] ?? [];
}

function guardar_errores(array $errores): void
{
    $_SESSION['errores'] = $errores;
}

function error_de(string $campo): ?string
{
    $errores = errores_formulario();
    return $errores[$campo] ?? null;
}

/** Formatea un monto en soles. */
function soles($monto): string
{
    return 'S/ ' . number_format((float) $monto, 2, '.', ',');
}

/** Formatea una fecha de MySQL a formato legible. */
function fecha_larga(?string $fecha): string
{
    if (!$fecha) {
        return '-';
    }
    $ts = strtotime($fecha);
    if ($ts === false) {
        return '-';
    }
    $meses = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
              'agosto', 'setiembre', 'octubre', 'noviembre', 'diciembre'];
    return date('d', $ts) . ' de ' . $meses[(int) date('n', $ts)] . ' de ' . date('Y', $ts) . ' - ' . date('H:i', $ts);
}

function fecha_corta(?string $fecha): string
{
    if (!$fecha) {
        return '-';
    }
    $ts = strtotime($fecha);
    return $ts === false ? '-' : date('d/m/Y H:i', $ts);
}

/** Nombre legible de un estado de matricula. */
function estado_nombre(string $estado): string
{
    return ESTADOS_MATRICULA[$estado] ?? $estado;
}

/** Clase CSS asociada al estado (ademas del texto, para no depender solo del color). */
function estado_clase(string $estado): string
{
    return 'estado-' . str_replace('_', '-', $estado);
}

/** Posicion del estado dentro de la linea de tiempo (1 a 5). */
function estado_posicion(string $estado): int
{
    $orden = array_keys(ESTADOS_MATRICULA);
    $pos   = array_search($estado, $orden, true);
    return $pos === false ? 1 : ((int) $pos) + 1;
}

function proximo_paso(string $estado): string
{
    return PROXIMO_PASO[$estado] ?? '';
}

/**
 * Limpia espacios y caracteres invisibles de una entrada de texto.
 * Si llega un arreglo o un objeto (formulario manipulado) devuelve cadena vacia.
 */
function limpiar($valor): string
{
    if (is_array($valor) || is_object($valor)) {
        return '';
    }
    return trim(preg_replace('/\s+/u', ' ', (string) $valor) ?? '');
}
