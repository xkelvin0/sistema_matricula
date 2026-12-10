<?php /** @var array $destacados @var int $totalCursos */ ?>
<section class="portada">
    <div class="portada-slider" aria-hidden="true">
        <div class="portada-slide activa" style="background-image: url('<?= e(asset('img/hero-1.jpg')) ?>');"></div>
        <div class="portada-slide" style="background-image: url('<?= e(asset('img/hero-2.jpg')) ?>');"></div>
        <div class="portada-slide" style="background-image: url('<?= e(asset('img/hero-3.jpg')) ?>');"></div>
    </div>
    <div class="portada-overlay" aria-hidden="true"></div>
    <div class="contenedor portada-interna">
        <div class="portada-texto">
            <p class="etiqueta">Escuela de Especializacion Juridica y Comunicacion Estrategica</p>
            <h1>Matricula EJ Asistida</h1>
            <p class="portada-bajada">
                Consulta la informacion completa de cada programa, registra tu matricula,
                adjunta tu comprobante y sigue el estado de tu solicitud en un solo recorrido,
                sin depender de varios canales.
            </p>
            <div class="portada-acciones">
                <a class="boton boton-primario" href="<?= e(url('cursos')) ?>">Consultar cursos</a>
                <a class="boton boton-contorno" href="<?= e(url('matricula')) ?>">Iniciar matricula</a>
                <a class="boton boton-texto" href="<?= e(url('seguimiento')) ?>">Ya me matricule: ver mi estado</a>
            </div>
        </div>
        <ul class="portada-datos">
            <li><strong><?= (int) $totalCursos ?></strong><span>programas disponibles</span></li>
            <li><strong>24 h</strong><span>plazo maximo de validacion</span></li>
            <li><strong>5</strong><span>estados visibles del proceso</span></li>
        </ul>
    </div>
    <div class="portada-indicadores" aria-label="Indicadores de portada">
        <button type="button" class="indicador activo" data-slide="0" aria-label="Imagen 1"></button>
        <button type="button" class="indicador" data-slide="1" aria-label="Imagen 2"></button>
        <button type="button" class="indicador" data-slide="2" aria-label="Imagen 3"></button>
    </div>
</section>

<section class="contenedor seccion">
    <h2>Como funciona</h2>
    <p class="texto-apoyo">Cuatro pasos claros, desde que eliges el programa hasta que recibes tus accesos.</p>
    <div class="rejilla rejilla-4">
        <article class="tarjeta tarjeta-paso">
            <span class="circulo">1</span>
            <h3>Elige tu programa</h3>
            <p>Precio final, docente, modalidad, duracion y certificacion en una sola ficha.</p>
        </article>
        <article class="tarjeta tarjeta-paso">
            <span class="circulo">2</span>
            <h3>Registra tus datos</h3>
            <p>Un formulario corto con validacion de DNI y confirmacion de correo electronico.</p>
        </article>
        <article class="tarjeta tarjeta-paso">
            <span class="circulo">3</span>
            <h3>Adjunta tu pago</h3>
            <p>Elige el medio de pago, registra la operacion y sube tu comprobante.</p>
        </article>
        <article class="tarjeta tarjeta-paso">
            <span class="circulo">4</span>
            <h3>Sigue tu matricula</h3>
            <p>Con tu codigo veras el estado, la observacion del area y el proximo paso.</p>
        </article>
    </div>
</section>

<section class="seccion seccion-clara">
    <div class="contenedor">
        <div class="seccion-titulo">
            <h2>Cursos destacados</h2>
            <a class="enlace-fuerte" href="<?= e(url('cursos')) ?>">Ver todo el catalogo</a>
        </div>

        <?php if ($destacados === []): ?>
            <p class="texto-apoyo">Aun no hay cursos destacados publicados.</p>
        <?php else: ?>
            <div class="rejilla rejilla-3">
                <?php foreach ($destacados as $curso): ?>
                    <?php require dirname(__DIR__) . '/cursos/tarjeta.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="contenedor seccion">
    <div class="rejilla rejilla-2">
        <div>
            <h2>Sobre la Escuela Juridica</h2>
            <p>
                Desde 2015 la Escuela de Especializacion Juridica y Comunicacion Estrategica capacita a profesionales
                de los sectores publico y privado en Derecho Registral, Notarial, Inmobiliario, Urbanistico y
                Administrativo, ademas de habilidades profesionales.
            </p>
            <p>
                Los programas son virtuales, con docentes especializados, materiales descargables, certificacion y
                acceso al aula virtual. Matricula EJ Asistida reune ese recorrido en una sola plataforma.
            </p>
        </div>
        <div class="tarjeta tarjeta-aviso">
            <h3>Antes de matricularte</h3>
            <ul class="lista-chequeo">
                <li>Ten a la mano tu DNI y un correo electronico vigente.</li>
                <li>Realiza el pago por el medio que prefieras (Yape, transferencia o deposito).</li>
                <li>Guarda la captura o el PDF del comprobante (JPG, PNG o PDF, hasta 3 MB).</li>
                <li>Anota tu codigo de matricula: con el consultas el estado cuando quieras.</li>
            </ul>
        </div>
    </div>
</section>
