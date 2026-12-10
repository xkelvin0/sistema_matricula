<?php /** @var string $titulo @var string $contenido */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Matricula EJ Asistida: consulta cursos, matriculate, registra tu pago y sigue el estado de tu matricula en un solo lugar.">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/estilos.css')) ?>">
</head>
<body>
<a class="salto-contenido" href="#contenido">Saltar al contenido</a>

<header class="cabecera">
    <div class="contenedor cabecera-interna">
        <a class="marca" href="<?= e(url('home')) ?>">
            <img class="marca-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Escuela Juridica">
            <span class="marca-texto">
                <strong>Matricula EJ Asistida</strong>
                <small>Escuela Juridica</small>
            </span>
        </a>

        <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu-principal" data-menu>
            <span class="sr-solo">Abrir menu</span>
            <span class="menu-icono" aria-hidden="true"></span>
        </button>

        <nav class="menu" id="menu-principal" aria-label="Navegacion principal">
            <a href="<?= e(url('home')) ?>">Inicio</a>
            <a href="<?= e(url('cursos')) ?>">Cursos</a>
            <a href="<?= e(url('matricula')) ?>">Matricularme</a>
            <a href="<?= e(url('seguimiento')) ?>">Seguimiento</a>
            <a class="menu-admin" href="<?= e(url(Auth::autenticado() ? 'admin' : 'login')) ?>">
                <?= Auth::autenticado() ? 'Panel' : 'Acceso administrativo' ?>
            </a>
        </nav>
    </div>
</header>

<main id="contenido">
    <?php require dirname(__DIR__) . '/layouts/alertas.php'; ?>
    <?= $contenido ?>
</main>

<footer class="pie">
    <div class="contenedor pie-interna">
        <div>
            <strong>Matricula EJ Asistida</strong>
            <p><?= e(APP_INSTITUCION) ?></p>
        </div>
        <div>
            <strong>Proceso</strong>
            <ul>
                <li><a href="<?= e(url('cursos')) ?>">Catalogo de cursos</a></li>
                <li><a href="<?= e(url('matricula')) ?>">Registro de matricula</a></li>
                <li><a href="<?= e(url('seguimiento')) ?>">Seguimiento de matricula</a></li>
            </ul>
        </div>
        <div>
            <strong>Soporte</strong>
            <ul>
                <li>informes@escuelajuridica.edu.pe</li>
                <li>WhatsApp: (01) 999 000 777</li>
                <li>Lunes a viernes, 9:00 a 18:00</li>
            </ul>
        </div>
    </div>
    <p class="pie-legal">Proyecto academico &middot; <?= date('Y') ?> &middot; Los pagos se validan manualmente; el sistema no procesa transacciones bancarias reales.</p>
</footer>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
