<?php /** @var array $matricula @var array $pagos @var string $titulo */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/estilos.css')) ?>">
</head>
<body class="cuerpo-constancia">

<div class="constancia-acciones no-imprimir">
    <a class="boton boton-texto" href="<?= e(url('seguimiento', ['codigo' => $matricula['codigo']])) ?>">Volver al seguimiento</a>
    <button class="boton boton-primario" type="button" onclick="window.print()">Imprimir o guardar en PDF</button>
</div>

<article class="constancia">
    <header class="constancia-cabecera">
        <div class="constancia-marca">
            <span class="marca-sigla">EJ</span>
            <div>
                <strong>Escuela de Especializacion Juridica</strong>
                <span>y Comunicacion Estrategica</span>
            </div>
        </div>
        <div class="constancia-codigo">
            <span>Codigo de matricula</span>
            <strong><?= e($matricula['codigo']) ?></strong>
        </div>
    </header>

    <h1>Constancia de matricula</h1>

    <p class="constancia-parrafo">
        La Escuela de Especializacion Juridica y Comunicacion Estrategica deja constancia de que
        <strong><?= e(mb_strtoupper($matricula['nombres'] . ' ' . $matricula['apellidos'])) ?></strong>,
        identificado(a) con DNI <strong><?= e($matricula['dni']) ?></strong>, se encuentra
        <strong>matriculado(a)</strong> en el programa que se detalla a continuacion.
    </p>

    <table class="constancia-tabla">
        <tbody>
            <tr><th>Programa</th><td><?= e($matricula['curso_nombre']) ?> (<?= e($matricula['curso_codigo']) ?>)</td></tr>
            <tr><th>Docente</th><td><?= e($matricula['docente']) ?></td></tr>
            <tr><th>Modalidad</th><td><?= e($matricula['modalidad']) ?></td></tr>
            <tr><th>Duracion</th><td><?= e($matricula['duracion_texto']) ?> &middot; <?= (int) $matricula['duracion_horas'] ?> horas academicas</td></tr>
            <tr><th>Horario</th><td><?= e($matricula['horario']) ?></td></tr>
            <tr><th>Certificacion</th><td><?= e($matricula['certificacion']) ?></td></tr>
            <tr><th>Inversion</th><td><?= e(soles($matricula['monto_total'])) ?></td></tr>
            <tr><th>Correo registrado</th><td><?= e($matricula['email']) ?></td></tr>
            <tr><th>Fecha de registro</th><td><?= e(fecha_larga($matricula['creado_en'])) ?></td></tr>
            <tr><th>Estado</th><td><?= e(estado_nombre((string) $matricula['estado'])) ?></td></tr>
            <?php if ($pagos !== []): ?>
                <tr><th>Operacion de pago</th><td>
                    N.&deg; <?= e($pagos[0]['numero_operacion']) ?> &middot;
                    <?= e($pagos[0]['metodo_nombre'] ?? 'Medio no registrado') ?> &middot;
                    <?= e(soles($pagos[0]['monto'])) ?>
                </td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="constancia-parrafo">
        Las credenciales de acceso al aula virtual se entregan al correo electronico registrado.
        Cuando el estado de la matricula indique <strong>Acceso enviado</strong>, el participante podra
        ingresar a la plataforma educativa con los datos recibidos.
    </p>

    <footer class="constancia-pie">
        <div class="constancia-firma">
            <span></span>
            <p>Coordinacion Academica<br>Escuela de Especializacion Juridica</p>
        </div>
        <p class="constancia-nota">
            Documento generado electronicamente el <?= e(fecha_larga(date('Y-m-d H:i:s'))) ?>.
            Verificable con el codigo <?= e($matricula['codigo']) ?> en el modulo de seguimiento del sistema.
        </p>
    </footer>
</article>

</body>
</html>
