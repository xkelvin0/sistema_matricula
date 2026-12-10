<?php /** @var string $mensaje */ ?>
<section class="contenedor seccion seccion-centrada">
    <p class="etiqueta">Error 404</p>
    <h1>No encontramos esta pagina</h1>
    <p class="texto-apoyo"><?= e($mensaje) ?></p>
    <p>
        <a class="boton boton-primario" href="<?= e(url('home')) ?>">Volver al inicio</a>
        <a class="boton boton-secundario" href="<?= e(url('cursos')) ?>">Ver cursos</a>
    </p>
</section>
