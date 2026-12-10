<?php /** @var array $matricula @var array $metodos @var int $paso */ ?>
<section class="encabezado-pagina">
    <div class="contenedor">
        <p class="etiqueta">Paso 2 de 3 &middot; Codigo <?= e($matricula['codigo']) ?></p>
        <h1>Registro de pago</h1>
        <p>Realiza el pago por el medio que prefieras y adjunta tu comprobante para que podamos validarlo.</p>
    </div>
</section>

<section class="contenedor seccion">
    <?php require dirname(__DIR__) . '/layouts/pasos.php'; ?>

    <div class="tarjeta resumen-horizontal">
        <div><span>Participante</span><strong><?= e($matricula['nombres'] . ' ' . $matricula['apellidos']) ?></strong></div>
        <div><span>Programa</span><strong><?= e($matricula['curso_nombre']) ?></strong></div>
        <div><span>Codigo</span><strong><?= e($matricula['codigo']) ?></strong></div>
        <div><span>Total</span><strong class="precio"><?= e(soles($matricula['monto_total'])) ?></strong></div>
    </div>

    <div class="dos-columnas">
        <form class="tarjeta formulario" method="post" enctype="multipart/form-data"
              action="<?= e(url('matricula.pago.guardar')) ?>" novalidate data-validar>
            <?= csrf_campo() ?>
            <input type="hidden" name="codigo" value="<?= e($matricula['codigo']) ?>">

            <h2>1. Elige el medio de pago</h2>
            <?php if ($metodos === []): ?>
                <div class="alerta alerta-error">No hay medios de pago configurados. Comunicate con la Escuela Juridica.</div>
            <?php endif; ?>

            <div class="opciones-pago">
                <?php foreach ($metodos as $i => $metodo): ?>
                    <?php $elegido = (string) viejo('metodo_pago_id') === (string) $metodo['id'] || ($i === 0 && viejo('metodo_pago_id') === ''); ?>
                    <label class="opcion-pago">
                        <input type="radio" name="metodo_pago_id" value="<?= (int) $metodo['id'] ?>"
                               <?= $elegido ? 'checked' : '' ?> required data-metodo>
                        <span class="opcion-pago-cuerpo">
                            <strong><?= e($metodo['nombre']) ?></strong>
                            <span class="opcion-pago-detalle">
                                Titular: <?= e($metodo['titular']) ?><br>
                                <?= e($metodo['numero']) ?>
                            </span>
                            <span class="opcion-pago-instruccion"><?= e($metodo['instrucciones']) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if ($m = error_de('metodo_pago_id')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>

            <h2>2. Registra los datos de tu operacion</h2>
            <div class="campo-doble">
                <div class="campo">
                    <label for="monto">Monto pagado (S/) <span class="obligatorio">*</span></label>
                    <input type="number" id="monto" name="monto" step="0.01" min="1" required
                           value="<?= e(viejo('monto', number_format((float) $matricula['monto_total'], 2, '.', ''))) ?>">
                    <?php if ($m = error_de('monto')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
                <div class="campo">
                    <label for="fecha_pago">Fecha del pago <span class="obligatorio">*</span></label>
                    <input type="date" id="fecha_pago" name="fecha_pago" max="<?= date('Y-m-d') ?>" required
                           value="<?= e(viejo('fecha_pago', date('Y-m-d'))) ?>">
                    <?php if ($m = error_de('fecha_pago')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
            </div>

            <div class="campo">
                <label for="numero_operacion">Numero de operacion <span class="obligatorio">*</span></label>
                <input type="text" id="numero_operacion" name="numero_operacion" maxlength="40" required
                       value="<?= e(viejo('numero_operacion')) ?>" placeholder="Ej.: 00123456">
                <p class="ayuda">Aparece en la constancia de Yape, del banco o en tu voucher.</p>
                <?php if ($m = error_de('numero_operacion')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>

            <h2>3. Adjunta tu comprobante</h2>
            <div class="campo">
                <label for="comprobante">Comprobante de pago <span class="obligatorio">*</span></label>
                <input type="file" id="comprobante" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" required data-archivo>
                <p class="ayuda">Formatos permitidos: JPG, PNG o PDF. Peso maximo: 3 MB.</p>
                <p class="ayuda" data-archivo-info></p>
                <?php if ($m = error_de('comprobante')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>

            <div class="acciones-formulario">
                <a class="boton boton-texto" href="<?= e(url('seguimiento', ['codigo' => $matricula['codigo']])) ?>">Lo hare despues</a>
                <button class="boton boton-primario" type="submit">Enviar comprobante</button>
            </div>
        </form>

        <aside class="tarjeta resumen">
            <h2>Antes de enviar</h2>
            <ul class="lista-chequeo">
                <li>Verifica que el titular de la cuenta sea <strong>Escuela Juridica</strong>.</li>
                <li>El monto debe coincidir con la inversion del programa.</li>
                <li>El comprobante debe mostrar la fecha y el numero de operacion.</li>
                <li>Si el pago fue hecho por otra persona, igual registra tus propios datos.</li>
            </ul>
            <div class="aviso-seguro">
                <strong>Plazo de validacion</strong>
                <p>Revisamos los comprobantes en un plazo maximo de 24 horas habiles. Mientras tanto, tu matricula aparecera como <em>En revision</em>.</p>
            </div>
            <p class="nota">Guarda tu codigo <strong><?= e($matricula['codigo']) ?></strong>: con el puedes consultar tu estado en cualquier momento.</p>
        </aside>
    </div>
</section>
