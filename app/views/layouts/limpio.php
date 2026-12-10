<?php /** @var string $titulo @var string $contenido */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/estilos.css')) ?>">
</head>
<body class="cuerpo-simple">
<main>
    <?php require __DIR__ . '/alertas.php'; ?>
    <?= $contenido ?>
</main>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
