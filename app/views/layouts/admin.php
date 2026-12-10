<?php /** @var string $titulo @var string $contenido */ $u = Auth::usuario(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - Panel</title>
    <link rel="stylesheet" href="<?= e(asset('css/estilos.css')) ?>">
</head>
<body class="cuerpo-admin">
<header class="admin-cabecera">
    <div class="contenedor cabecera-interna">
        <a class="marca marca-clara" href="<?= e(url('admin')) ?>">
            <img class="marca-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Escuela Juridica">
            <span class="marca-texto"><strong>Panel administrativo</strong><small>Matricula EJ Asistida</small></span>
        </a>
        <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu-admin" data-menu>
            <span class="sr-solo">Abrir menu</span><span class="menu-icono" aria-hidden="true"></span>
        </button>
        <nav class="menu" id="menu-admin" aria-label="Navegacion del panel">
            <a href="<?= e(url('admin')) ?>">Dashboard</a>
            <a href="<?= e(url('admin.matriculas')) ?>">Matriculas</a>
            <a href="<?= e(url('admin.cursos')) ?>">Cursos</a>
            <a href="<?= e(url('admin.historial')) ?>">Historial</a>
            <a href="<?= e(url('home')) ?>">Ver sitio</a>
            <a class="menu-admin" href="<?= e(url('logout')) ?>">Cerrar sesion</a>
        </nav>
    </div>
</header>

<div class="admin-barra">
    <div class="contenedor">
        Sesion iniciada como <strong><?= e(($u['nombres'] ?? '') . ' ' . ($u['apellidos'] ?? '')) ?></strong>
        (<?= e($u['usuario'] ?? '') ?> &middot; <?= e($u['rol'] ?? '') ?>)
    </div>
</div>

<main class="admin-contenido">
    <?php require __DIR__ . '/alertas.php'; ?>
    <?= $contenido ?>
</main>

<footer class="pie pie-admin">
    <p class="pie-legal">Matricula EJ Asistida &middot; Panel administrativo &middot; <?= date('Y') ?></p>
</footer>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
