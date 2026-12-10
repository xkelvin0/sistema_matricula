<?php /** @var array $matricula @var array $pagos @var array $historial @var array $anteriores */ ?>
<div class="contenedor">
    <header class="admin-titulo">
        <div>
            <nav class="migas"><a href="<?= e(url('admin.matriculas')) ?>">Matriculas</a> &rsaquo; <span><?= e($matricula['codigo']) ?></span></nav>
            <h1>Matricula <?= e($matricula['codigo']) ?></h1>
            <p class="texto-apoyo">Registrada el <?= e(fecha_larga($matricula['creado_en'])) ?></p>
        </div>
        <span class="pastilla pastilla-grande <?= e(estado_clase((string) $matricula['estado'])) ?>">
            <?= e(estado_nombre((string) $matricula['estado'])) ?>
        </span>
    </header>

    <div class="dos-columnas">
        <section class="tarjeta">
            <h2>Datos del estudiante</h2>
            <dl class="ficha-datos">
                <div><dt>Nombres y apellidos</dt><dd><?= e($matricula['nombres'] . ' ' . $matricula['apellidos']) ?></dd></div>
                <div><dt>DNI</dt><dd><?= e($matricula['dni']) ?></dd></div>
                <div><dt>Correo</dt><dd><?= e($matricula['email']) ?></dd></div>
                <div><dt>Celular</dt><dd><?= e($matricula['celular']) ?></dd></div>
            </dl>

            <h2>Programa</h2>
            <dl class="ficha-datos">
                <div><dt>Curso</dt><dd><?= e($matricula['curso_nombre']) ?> (<?= e($matricula['curso_codigo']) ?>)</dd></div>
                <div><dt>Docente</dt><dd><?= e($matricula['docente']) ?></dd></div>
                <div><dt>Modalidad</dt><dd><?= e($matricula['modalidad']) ?></dd></div>
                <div><dt>Duracion</dt><dd><?= e($matricula['duracion_texto']) ?></dd></div>
                <div><dt>Monto de la matricula</dt><dd class="precio"><?= e(soles($matricula['monto_total'])) ?></dd></div>
            </dl>

            <?php if (count($anteriores) > 1): ?>
                <h3>Otras matriculas del mismo DNI</h3>
                <ul class="lista-simple">
                    <?php foreach ($anteriores as $a): ?>
                        <?php if ((int) $a['id'] === (int) $matricula['id']) { continue; } ?>
                        <li>
                            <a href="<?= e(url('admin.matricula', ['id' => (int) $a['id']])) ?>"><?= e($a['codigo']) ?></a>
                            &middot; <?= e(mb_strimwidth((string) $a['curso_nombre'], 0, 34, '...')) ?>
                            <span class="pastilla pastilla-chica <?= e(estado_clase((string) $a['estado'])) ?>"><?= e(estado_nombre((string) $a['estado'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="tarjeta">
            <h2>Comprobantes de pago</h2>
            <?php if ($pagos === []): ?>
                <div class="alerta alerta-info">El estudiante todavia no registro un pago para esta matricula.</div>
            <?php else: ?>
                <?php foreach ($pagos as $p): ?>
                    <article class="pago-item">
                        <dl class="ficha-datos">
                            <div><dt>Medio</dt><dd><?= e($p['metodo_nombre'] ?? 'No registrado') ?></dd></div>
                            <div><dt>Monto declarado</dt><dd class="precio"><?= e(soles($p['monto'])) ?></dd></div>
                            <div><dt>Operacion</dt><dd><?= e($p['numero_operacion']) ?></dd></div>
                            <div><dt>Fecha del pago</dt><dd><?= e(date('d/m/Y', strtotime((string) $p['fecha_pago']))) ?></dd></div>
                            <div><dt>Registrado</dt><dd><?= e(fecha_corta($p['creado_en'])) ?></dd></div>
                            <div><dt>Estado del pago</dt><dd><span class="pastilla pastilla-chica"><?= e(ucfirst((string) $p['estado'])) ?></span></dd></div>
                            <div><dt>Archivo</dt><dd><?= e($p['comprobante_original']) ?> (<?= e(number_format(((int) $p['comprobante_peso']) / 1024, 0)) ?> KB)</dd></div>
                        </dl>

                        <?php if ((float) $p['monto'] < (float) $matricula['monto_total']): ?>
                            <div class="alerta alerta-error">
                                El monto declarado es menor que el total del programa (<?= e(soles($matricula['monto_total'])) ?>).
                            </div>
                        <?php endif; ?>

                        <?php $existeArchivo = is_file(Archivo::ruta((string) $p['comprobante_archivo'])); ?>

                        <?php if (!$existeArchivo): ?>
                            <div class="alerta alerta-info">
                                Registro de demostracion: el archivo de ejemplo no se encuentra en el servidor.
                                Los comprobantes que cargan los estudiantes se visualizan en este mismo bloque.
                            </div>
                        <?php else: ?>
                            <a class="boton boton-secundario" target="_blank" rel="noopener"
                               href="<?= e(url('admin.comprobante', ['id' => (int) $p['id']])) ?>">Ver comprobante</a>

                            <?php if (($p['comprobante_mime'] ?? '') !== 'application/pdf'): ?>
                                <div class="comprobante-vista">
                                    <img src="<?= e(url('admin.comprobante', ['id' => (int) $p['id']])) ?>"
                                         alt="Comprobante de pago de la matricula <?= e($matricula['codigo']) ?>">
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>

    <div class="dos-columnas">
        <section class="tarjeta">
            <h2>Actualizar estado</h2>
            <p class="texto-apoyo">El cambio queda registrado en el historial junto con tu usuario.</p>

            <form class="formulario" method="post" action="<?= e(url('admin.matricula.estado')) ?>">
                <?= csrf_campo() ?>
                <input type="hidden" name="id" value="<?= (int) $matricula['id'] ?>">

                <div class="campo">
                    <label for="estado">Nuevo estado</label>
                    <select id="estado" name="estado" required>
                        <?php foreach (ESTADOS_MATRICULA as $clave => $nombre): ?>
                            <option value="<?= e($clave) ?>" <?= $matricula['estado'] === $clave ? 'selected' : '' ?>>
                                <?= e($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="observacion">Observacion para el estudiante</label>
                    <textarea id="observacion" name="observacion" rows="4" maxlength="500"
                              placeholder="Ej.: El comprobante no muestra el numero de operacion. Vuelve a adjuntarlo."><?= e($matricula['observaciones']) ?></textarea>
                    <p class="ayuda">Obligatoria cuando observas un pago. El estudiante la vera en su seguimiento.</p>
                </div>

                <button class="boton boton-primario" type="submit">Guardar cambio de estado</button>
            </form>

            <?php if (in_array($matricula['estado'], ['confirmado', 'acceso_enviado'], true)): ?>
                <a class="boton boton-secundario" target="_blank" rel="noopener"
                   href="<?= e(url('constancia', ['codigo' => $matricula['codigo']])) ?>">Ver constancia del estudiante</a>
            <?php endif; ?>
        </section>

        <section class="tarjeta">
            <h2>Historial de la matricula</h2>
            <ol class="historial">
                <?php foreach ($historial as $h): ?>
                    <li>
                        <span class="historial-fecha"><?= e(fecha_corta($h['creado_en'])) ?></span>
                        <strong>
                            <?= $h['estado_anterior'] ? e(estado_nombre((string) $h['estado_anterior'])) . ' -> ' : '' ?>
                            <?= e(estado_nombre((string) $h['estado_nuevo'])) ?>
                        </strong>
                        <p><?= e($h['observacion']) ?></p>
                        <small><?= $h['usuario'] ? 'Registrado por ' . e($h['usuario']) : 'Accion del estudiante' ?></small>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </div>
</div>
