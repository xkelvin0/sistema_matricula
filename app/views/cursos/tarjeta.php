<?php
/** Tarjeta reutilizable de curso. @var array $curso */
$mapaImagenes = [
    'EJ-DRN-01' => 'img/cursos/curso-1.jpg',
    'EJ-CIN-02' => 'img/cursos/curso-2.jpg',
    'EJ-DAD-03' => 'img/cursos/curso-3.jpg',
    'EJ-URB-04' => 'img/cursos/curso-4.jpg',
    'EJ-SUC-05' => 'img/cursos/curso-5.jpg',
    'EJ-RED-06' => 'img/cursos/curso-6.jpg',
    'EJ-DLP-07' => 'img/cursos/curso-7.jpg',
    'EJ-CPA-08' => 'img/cursos/curso-8.jpg',
    'EJ-DPE-09' => 'img/cursos/curso-9.jpg',
    'EJ-DCO-10' => 'img/cursos/curso-10.jpg',
    'EJ-DTR-11' => 'img/cursos/curso-11.jpg',
    'EJ-LIT-12' => 'img/cursos/curso-12.jpg',
];
$codigoCurso = (string) ($curso['codigo'] ?? '');
$imagenCurso = !empty($curso['imagen'])
    ? (string) $curso['imagen']
    : ($mapaImagenes[$codigoCurso] ?? 'img/cursos/curso-' . ((((int) $curso['id'] - 1) % 12) + 1) . '.jpg');
?>
<article class="tarjeta tarjeta-curso">
    <div class="tarjeta-curso-imagen">
        <img src="<?= e(asset($imagenCurso)) ?>" alt="<?= e($curso['nombre']) ?>" loading="lazy">
    </div>
    <header class="tarjeta-curso-cabecera">
        <span class="pastilla pastilla-modalidad"><?= e($curso['modalidad']) ?></span>
        <?php if ((int) $curso['destacado'] === 1): ?>
            <span class="pastilla pastilla-dorada">Destacado</span>
        <?php endif; ?>
    </header>

    <h3><?= e($curso['nombre']) ?></h3>
    <p class="tarjeta-curso-docente">Docente: <strong><?= e($curso['docente']) ?></strong></p>
    <p class="tarjeta-curso-descripcion"><?= e(mb_strimwidth((string) $curso['descripcion'], 0, 160, '...')) ?></p>

    <ul class="tarjeta-curso-datos">
        <li><span>Duracion</span><strong><?= e($curso['duracion_texto']) ?> (<?= (int) $curso['duracion_horas'] ?> h)</strong></li>
        <li><span>Certificacion</span><strong><?= e($curso['certificacion']) ?></strong></li>
        <li><span>Inversion</span><strong class="precio"><?= e(soles($curso['precio'])) ?></strong></li>
    </ul>

    <footer class="tarjeta-curso-pie">
        <a class="boton boton-secundario" href="<?= e(url('cursos.detalle', ['id' => (int) $curso['id']])) ?>">Ver detalle</a>
        <a class="boton boton-primario" href="<?= e(url('matricula', ['curso' => (int) $curso['id']])) ?>">Matricularme</a>
    </footer>
</article>
