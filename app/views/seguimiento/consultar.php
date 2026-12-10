<?php /** @var string $codigo @var array|null $matricula @var array $historial @var array $pagos */ ?>
<section class="encabezado-pagina">
    <div class="contenedor">
        <p class="etiqueta">Seguimiento</p>
        <h1>Consulta el estado de tu matricula</h1>
        <p>Ingresa el codigo que recibiste al completar tu registro (por ejemplo, EJ-<?= date('Y') ?>-0001).</p>
    </div>
</section>

<section class="contenedor seccion">
    <form class="tarjeta formulario formulario-corto" method="post" action="<?= e(url('seguimiento')) ?>">
        <?= csrf_campo() ?>
        <div class="campo">
            <label for="codigo">Codigo de matricula</label>
            <input type="text" id="codigo" name="codigo" value="<?= e($codigo) ?>" maxlength="20"
                   placeholder="EJ-<?= date('Y') ?>-0001" required autocomplete="off">
        </div>
        <button class="boton boton-primario" type="submit">Consultar estado</button>
    </form>

    <?php if ($matricula !== null): ?>
        <div class="seguimiento-resultado">
            <div class="tarjeta tarjeta-estado">
                <div class="tarjeta-estado-cabecera">
                    <div>
                        <p class="texto-apoyo">Matricula <?= e($matricula['codigo']) ?></p>
                        <h2>Tu matricula esta <?= e(mb_strtolower(estado_nombre((string) $matricula['estado']))) ?></h2>
                    </div>
                    <span class="pastilla pastilla-grande <?= e(estado_clase((string) $matricula['estado'])) ?>">
                        <?= e(estado_nombre((string) $matricula['estado'])) ?>
                    </span>
                </div>

                <?php require dirname(__DIR__) . '/layouts/linea_estados.php'; ?>

                <div class="aviso-seguro">
                    <strong>Proximo paso</strong>
                    <p><?= e(proximo_paso((string) $matricula['estado'])) ?></p>
                </div>

                <?php if (!empty($matricula['observaciones'])): ?>
                    <div class="alerta <?= $matricula['estado'] === 'pago_observado' ? 'alerta-error' : 'alerta-info' ?>">
                        <strong>Observacion del area administrativa:</strong> <?= e($matricula['observaciones']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($matricula['estado'] === 'pago_observado'): ?>
                    <form class="formulario-linea" method="post" action="<?= e(url('matricula.reintentar')) ?>">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="codigo" value="<?= e($matricula['codigo']) ?>">
                        <div class="campo">
                            <label for="dni_verificacion">Confirma tu DNI para corregir el pago</label>
                            <input type="text" id="dni_verificacion" name="dni" maxlength="8" pattern="[0-9]{8}" required data-solo-numeros>
                        </div>
                        <button class="boton boton-primario" type="submit">Registrar nuevamente mi pago</button>
                    </form>
                <?php endif; ?>

                <?php if (in_array($matricula['estado'], ['confirmado', 'acceso_enviado'], true)): ?>
                    <a class="boton boton-primario" target="_blank" rel="noopener"
                       href="<?= e(url('constancia', ['codigo' => $matricula['codigo']])) ?>">
                        Ver constancia de matricula
                    </a>
                <?php endif; ?>
            </div>

            <div class="dos-columnas">
                <div class="tarjeta">
                    <h2>Datos de la matricula</h2>
                    <dl class="ficha-datos">
                        <div><dt>Codigo</dt><dd><?= e($matricula['codigo']) ?></dd></div>
                        <div><dt>Estudiante</dt><dd><?= e($matricula['nombres'] . ' ' . $matricula['apellidos']) ?></dd></div>
                        <div><dt>Curso</dt><dd><?= e($matricula['curso_nombre']) ?></dd></div>
                        <div><dt>Modalidad</dt><dd><?= e($matricula['modalidad']) ?></dd></div>
                        <div><dt>Fecha de registro</dt><dd><?= e(fecha_larga($matricula['creado_en'])) ?></dd></div>
                        <div><dt>Ultima actualizacion</dt><dd><?= e(fecha_larga($matricula['actualizado_en'] ?: $matricula['creado_en'])) ?></dd></div>
                        <div><dt>Total</dt><dd class="precio"><?= e(soles($matricula['monto_total'])) ?></dd></div>
                    </dl>

                    <h3>Pagos registrados</h3>
                    <?php if ($pagos === []): ?>
                        <p class="texto-apoyo">Aun no registras un comprobante de pago.</p>
                    <?php else: ?>
                        <ul class="lista-simple">
                            <?php foreach ($pagos as $p): ?>
                                <li>
                                    <?= e(soles($p['monto'])) ?> &middot; <?= e($p['metodo_nombre'] ?? 'Medio no registrado') ?>
                                    &middot; Operacion <?= e($p['numero_operacion']) ?>
                                    &middot; <?= e(date('d/m/Y', strtotime((string) $p['fecha_pago']))) ?>
                                    <span class="pastilla pastilla-chica"><?= e(ucfirst((string) $p['estado'])) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="tarjeta">
                    <h2>Historial del proceso</h2>
                    <ol class="historial">
                        <?php foreach ($historial as $h): ?>
                            <li>
                                <span class="historial-fecha"><?= e(fecha_corta($h['creado_en'])) ?></span>
                                <strong><?= e(estado_nombre((string) $h['estado_nuevo'])) ?></strong>
                                <p><?= e($h['observacion']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <p class="nota">Si necesitas ayuda escribe a informes@escuelajuridica.edu.pe indicando tu codigo de matricula.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
