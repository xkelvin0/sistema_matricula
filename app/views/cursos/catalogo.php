<?php /** @var array $cursos @var string $texto @var string $modalidad @var array $modalidades */ ?>
<section class="encabezado-pagina">
    <div class="contenedor">
        <p class="etiqueta">Catalogo</p>
        <h1>Cursos, seminarios y diplomados</h1>
        <p>Toda la informacion academica y comercial que necesitas para decidir, en una sola vista.</p>
    </div>
</section>

<section class="contenedor seccion">
    <form class="filtros" method="get" action="<?= e(base_url() . '/index.php') ?>">
        <input type="hidden" name="r" value="cursos">
        <div class="campo">
            <label for="q">Buscar por nombre, tema o docente</label>
            <input type="search" id="q" name="q" value="<?= e($texto) ?>" placeholder="Ej.: registral, contratos, Rojas">
        </div>
        <div class="campo">
            <label for="modalidad">Modalidad</label>
            <select id="modalidad" name="modalidad">
                <option value="">Todas</option>
                <?php foreach ($modalidades as $m): ?>
                    <option value="<?= e($m) ?>" <?= $modalidad === $m ? 'selected' : '' ?>><?= e($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo campo-acciones">
            <button class="boton boton-primario" type="submit">Filtrar</button>
            <a class="boton boton-texto" href="<?= e(url('cursos')) ?>">Limpiar</a>
        </div>
    </form>

    <p class="texto-apoyo" role="status">
        <?= count($cursos) ?> programa(s) encontrado(s).
    </p>

    <?php if ($cursos === []): ?>
        <div class="alerta alerta-info">
            No hay cursos que coincidan con tu busqueda. Prueba con otro termino o revisa todo el catalogo.
        </div>
    <?php else: ?>
        <div class="rejilla rejilla-3">
            <?php foreach ($cursos as $curso): ?>
                <?php require __DIR__ . '/tarjeta.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
