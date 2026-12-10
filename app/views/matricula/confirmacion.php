<?php /** @var array $matricula @var array $pagos @var int $paso */ ?>
<section class="encabezado-pagina encabezado-exito">
    <div class="contenedor">
        <p class="etiqueta">Paso 3 de 3</p>
        <h1>Tu matricula fue registrada</h1>
        <p>Recibimos tus datos y tu comprobante. A continuacion puedes revisar el detalle y seguir tu estado.</p>
    </div>
</section>

<section class="contenedor seccion">
    <?php require dirname(__DIR__) . '/layouts/pasos.php'; ?>

    <div class="tarjeta tarjeta-codigo">
        <p>Tu codigo de matricula</p>
        <p class="codigo-grande"><?= e($matricula['codigo']) ?></p>
        <p class="texto-apoyo">Registrado el <?= e(fecha_larga($matricula['creado_en'])) ?></p>
    </div>

    <?php require dirname(__DIR__) . '/layouts/linea_estados.php'; ?>

    <div class="dos-columnas">
        <div class="tarjeta">
            <h2>Detalle de la solicitud</h2>
            <dl class="ficha-datos">
                <div><dt>Participante</dt><dd><?= e($matricula['nombres'] . ' ' . $matricula['apellidos']) ?></dd></div>
                <div><dt>DNI</dt><dd><?= e($matricula['dni']) ?></dd></div>
                <div><dt>Correo</dt><dd><?= e($matricula['email']) ?></dd></div>
                <div><dt>Celular</dt><dd><?= e($matricula['celular']) ?></dd></div>
                <div><dt>Programa</dt><dd><?= e($matricula['curso_nombre']) ?></dd></div>
                <div><dt>Modalidad</dt><dd><?= e($matricula['modalidad']) ?></dd></div>
                <div><dt>Total</dt><dd class="precio"><?= e(soles($matricula['monto_total'])) ?></dd></div>
                <div><dt>Estado actual</dt><dd><span class="pastilla <?= e(estado_clase((string) $matricula['estado'])) ?>"><?= e(estado_nombre((string) $matricula['estado'])) ?></span></dd></div>
            </dl>
        </div>

        <div class="tarjeta">
            <h2>Pago registrado</h2>
            <?php if ($pagos === []): ?>
                <p class="texto-apoyo">Todavia no registraste un pago para esta matricula.</p>
            <?php else: ?>
                <?php $pago = $pagos[0]; ?>
                <dl class="ficha-datos">
                    <div><dt>Medio de pago</dt><dd><?= e($pago['metodo_nombre'] ?? '-') ?></dd></div>
                    <div><dt>Monto</dt><dd><?= e(soles($pago['monto'])) ?></dd></div>
                    <div><dt>Operacion</dt><dd><?= e($pago['numero_operacion']) ?></dd></div>
                    <div><dt>Fecha del pago</dt><dd><?= e(date('d/m/Y', strtotime((string) $pago['fecha_pago']))) ?></dd></div>
                    <div><dt>Comprobante</dt><dd>Recibido correctamente</dd></div>
                </dl>
            <?php endif; ?>

            <div class="aviso-seguro">
                <strong>Proximo paso</strong>
                <p><?= e(proximo_paso((string) $matricula['estado'])) ?></p>
            </div>

            <a class="boton boton-primario boton-ancho" href="<?= e(url('seguimiento', ['codigo' => $matricula['codigo']])) ?>">
                Ver el seguimiento de mi matricula
            </a>
        </div>
    </div>
</section>
