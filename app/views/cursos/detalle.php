<?php /** @var array $curso */ ?>
<section class="encabezado-pagina">
    <div class="contenedor">
        <nav class="migas" aria-label="Ruta de navegacion">
            <a href="<?= e(url('home')) ?>">Inicio</a> &rsaquo;
            <a href="<?= e(url('cursos')) ?>">Cursos</a> &rsaquo;
            <span><?= e($curso['nombre']) ?></span>
        </nav>
        <p class="etiqueta"><?= e($curso['codigo']) ?> &middot; <?= e($curso['modalidad']) ?></p>
        <h1><?= e($curso['nombre']) ?></h1>
    </div>
</section>

<section class="contenedor seccion">
    <div class="detalle-curso">
        <article>
            <h2>Descripcion del programa</h2>
            <p class="texto-largo"><?= nl2br(e($curso['descripcion'])) ?></p>

            <h2>Lo que incluye</h2>
            <ul class="lista-chequeo">
                <li>Clases <?= e(mb_strtolower((string) $curso['modalidad'])) ?> con docente especializado.</li>
                <li>Materiales descargables y evaluaciones en el aula virtual.</li>
                <li><?= e($curso['certificacion']) ?>.</li>
                <li>Acompanamiento administrativo durante todo el proceso de matricula.</li>
            </ul>

            <h2>Como me matriculo</h2>
            <ol class="lista-ordenada">
                <li>Pulsa <strong>Matricularme</strong> y completa tus datos personales.</li>
                <li>Registra tu pago y adjunta el comprobante (JPG, PNG o PDF).</li>
                <li>Guarda tu codigo de matricula y consulta el estado cuando lo necesites.</li>
            </ol>
        </article>

        <aside class="ficha-lateral">
            <div class="tarjeta ficha-precio">
                <p class="ficha-etiqueta">Inversion total</p>
                <p class="ficha-precio-valor"><?= e(soles($curso['precio'])) ?></p>
                <dl class="ficha-datos">
                    <div><dt>Docente</dt><dd><?= e($curso['docente']) ?></dd></div>
                    <div><dt>Modalidad</dt><dd><?= e($curso['modalidad']) ?></dd></div>
                    <div><dt>Duracion</dt><dd><?= e($curso['duracion_texto']) ?> &middot; <?= (int) $curso['duracion_horas'] ?> horas academicas</dd></div>
                    <div><dt>Horario</dt><dd><?= e($curso['horario']) ?></dd></div>
                    <div><dt>Certificacion</dt><dd><?= e($curso['certificacion']) ?></dd></div>
                    <div><dt>Acceso</dt><dd>Dentro de las 24 horas posteriores a la confirmacion</dd></div>
                </dl>
                <a class="boton boton-primario boton-ancho" href="<?= e(url('matricula', ['curso' => (int) $curso['id']])) ?>">Matricularme</a>
                <p class="nota">Proceso realizado dentro del sitio institucional. El pago se valida manualmente.</p>
            </div>
        </aside>
    </div>
</section>
