<?php /** @var array|null $curso @var array $cursos @var int $paso */ ?>
<section class="encabezado-pagina">
    <div class="contenedor">
        <p class="etiqueta">Paso 1 de 3</p>
        <h1>Registro de matricula</h1>
        <p>Completa tus datos. Revisaremos la informacion antes de generar tu codigo de matricula.</p>
    </div>
</section>

<section class="contenedor seccion">
    <?php require dirname(__DIR__) . '/layouts/pasos.php'; ?>

    <div class="dos-columnas">
        <form class="tarjeta formulario" method="post" action="<?= e(url('matricula.guardar')) ?>" novalidate data-validar>
            <?= csrf_campo() ?>

            <h2>Datos del participante</h2>

            <div class="campo">
                <label for="curso_id">Curso seleccionado <span class="obligatorio">*</span></label>
                <select id="curso_id" name="curso_id" required data-precio-selector>
                    <option value="">Selecciona un programa</option>
                    <?php foreach ($cursos as $c): ?>
                        <?php
                        $seleccionado = (string) ($curso['id'] ?? viejo('curso_id')) === (string) $c['id'];
                        ?>
                        <option value="<?= (int) $c['id'] ?>"
                                data-precio="<?= e(number_format((float) $c['precio'], 2, '.', '')) ?>"
                                data-modalidad="<?= e($c['modalidad']) ?>"
                                data-docente="<?= e($c['docente']) ?>"
                                data-duracion="<?= e($c['duracion_texto']) ?>"
                                <?= $seleccionado ? 'selected' : '' ?>>
                            <?= e($c['nombre']) ?> - <?= e(soles($c['precio'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($m = error_de('curso_id')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>

            <div class="campo-doble">
                <div class="campo">
                    <label for="nombres">Nombres <span class="obligatorio">*</span></label>
                    <input type="text" id="nombres" name="nombres" maxlength="80" required
                           value="<?= e(viejo('nombres')) ?>" autocomplete="given-name">
                    <?php if ($m = error_de('nombres')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
                <div class="campo">
                    <label for="apellidos">Apellidos <span class="obligatorio">*</span></label>
                    <input type="text" id="apellidos" name="apellidos" maxlength="80" required
                           value="<?= e(viejo('apellidos')) ?>" autocomplete="family-name">
                    <?php if ($m = error_de('apellidos')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
            </div>

            <div class="campo-doble">
                <div class="campo">
                    <label for="dni">DNI <span class="obligatorio">*</span></label>
                    <input type="text" id="dni" name="dni" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" required
                           value="<?= e(viejo('dni')) ?>" data-solo-numeros>
                    <p class="ayuda">8 digitos, sin puntos ni espacios.</p>
                    <?php if ($m = error_de('dni')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
                <div class="campo">
                    <label for="celular">Numero de celular <span class="obligatorio">*</span></label>
                    <input type="tel" id="celular" name="celular" inputmode="numeric" pattern="9[0-9]{8}" maxlength="9" required
                           value="<?= e(viejo('celular')) ?>" data-solo-numeros autocomplete="tel">
                    <p class="ayuda">9 digitos, empieza con 9.</p>
                    <?php if ($m = error_de('celular')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
            </div>

            <div class="campo-doble">
                <div class="campo">
                    <label for="email">Correo electronico <span class="obligatorio">*</span></label>
                    <input type="email" id="email" name="email" maxlength="120" required
                           value="<?= e(viejo('email')) ?>" autocomplete="email">
                    <?php if ($m = error_de('email')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
                <div class="campo">
                    <label for="email2">Confirmar correo electronico <span class="obligatorio">*</span></label>
                    <input type="email" id="email2" name="email2" maxlength="120" required
                           value="<?= e(viejo('email2')) ?>" data-confirmar="email">
                    <p class="ayuda">Aqui enviaremos tu constancia y tus credenciales del aula virtual.</p>
                    <?php if ($m = error_de('email2')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
                </div>
            </div>

            <div class="campo campo-acuerdo">
                <label class="casilla">
                    <input type="checkbox" required>
                    <span>Autorizo el tratamiento de mis datos personales para gestionar mi matricula y recibir la confirmacion por correo o WhatsApp.</span>
                </label>
            </div>

            <div class="acciones-formulario">
                <a class="boton boton-texto" href="<?= e(url('cursos')) ?>">Volver al catalogo</a>
                <button class="boton boton-primario" type="submit">Continuar al pago</button>
            </div>
        </form>

        <aside class="tarjeta resumen" aria-live="polite">
            <h2>Resumen</h2>
            <p class="texto-apoyo">Verifica el programa antes de continuar.</p>
            <dl class="ficha-datos">
                <div><dt>Programa</dt><dd data-resumen="nombre"><?= e($curso['nombre'] ?? 'Sin seleccionar') ?></dd></div>
                <div><dt>Docente</dt><dd data-resumen="docente"><?= e($curso['docente'] ?? '-') ?></dd></div>
                <div><dt>Modalidad</dt><dd data-resumen="modalidad"><?= e($curso['modalidad'] ?? '-') ?></dd></div>
                <div><dt>Duracion</dt><dd data-resumen="duracion"><?= e($curso['duracion_texto'] ?? '-') ?></dd></div>
                <div><dt>Total a pagar</dt><dd class="precio" data-resumen="precio"><?= e(isset($curso['precio']) ? soles($curso['precio']) : 'S/ 0.00') ?></dd></div>
            </dl>
            <div class="aviso-seguro">
                <strong>Proceso seguro</strong>
                <p>No solicitamos datos de tarjetas. El pago se registra con tu comprobante y lo valida el area administrativa.</p>
            </div>
        </aside>
    </div>
</section>
