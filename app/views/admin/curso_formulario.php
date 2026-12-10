<?php /** @var array|null $curso @var array $modalidades */ ?>
<div class="contenedor contenedor-estrecho">
    <header class="admin-titulo">
        <div>
            <nav class="migas"><a href="<?= e(url('admin.cursos')) ?>">Cursos</a> &rsaquo; <span><?= $curso ? 'Editar' : 'Nuevo' ?></span></nav>
            <h1><?= $curso ? 'Editar curso' : 'Registrar nuevo curso' ?></h1>
        </div>
    </header>

    <form class="tarjeta formulario" method="post" action="<?= e(url('admin.curso.guardar')) ?>">
        <?= csrf_campo() ?>
        <?php if ($curso): ?><input type="hidden" name="id" value="<?= (int) $curso['id'] ?>"><?php endif; ?>

        <div class="campo-doble">
            <div class="campo">
                <label for="codigo">Codigo <span class="obligatorio">*</span></label>
                <input type="text" id="codigo" name="codigo" maxlength="20" required
                       value="<?= e(viejo('codigo', (string) ($curso['codigo'] ?? ''))) ?>" placeholder="EJ-DRN-01">
                <?php if ($m = error_de('codigo')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
            <div class="campo">
                <label for="modalidad">Modalidad <span class="obligatorio">*</span></label>
                <select id="modalidad" name="modalidad" required>
                    <?php foreach ($modalidades as $m2): ?>
                        <option value="<?= e($m2) ?>" <?= viejo('modalidad', (string) ($curso['modalidad'] ?? '')) === $m2 ? 'selected' : '' ?>><?= e($m2) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($m = error_de('modalidad')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
        </div>

        <div class="campo">
            <label for="nombre">Nombre del programa <span class="obligatorio">*</span></label>
            <input type="text" id="nombre" name="nombre" maxlength="150" required
                   value="<?= e(viejo('nombre', (string) ($curso['nombre'] ?? ''))) ?>">
            <?php if ($m = error_de('nombre')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
        </div>

        <div class="campo">
            <label for="descripcion">Descripcion <span class="obligatorio">*</span></label>
            <textarea id="descripcion" name="descripcion" rows="5" maxlength="1000" required><?= e(viejo('descripcion', (string) ($curso['descripcion'] ?? ''))) ?></textarea>
            <?php if ($m = error_de('descripcion')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
        </div>

        <div class="campo-doble">
            <div class="campo">
                <label for="docente">Docente <span class="obligatorio">*</span></label>
                <input type="text" id="docente" name="docente" maxlength="120" required
                       value="<?= e(viejo('docente', (string) ($curso['docente'] ?? ''))) ?>">
                <?php if ($m = error_de('docente')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
            <div class="campo">
                <label for="horario">Horario <span class="obligatorio">*</span></label>
                <input type="text" id="horario" name="horario" maxlength="120" required
                       value="<?= e(viejo('horario', (string) ($curso['horario'] ?? ''))) ?>" placeholder="Mar. y jue. 19:00 a 21:00">
            </div>
        </div>

        <div class="campo-doble">
            <div class="campo">
                <label for="duracion_texto">Duracion <span class="obligatorio">*</span></label>
                <input type="text" id="duracion_texto" name="duracion_texto" maxlength="60" required
                       value="<?= e(viejo('duracion_texto', (string) ($curso['duracion_texto'] ?? ''))) ?>" placeholder="3 meses">
                <?php if ($m = error_de('duracion_texto')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
            <div class="campo">
                <label for="duracion_horas">Horas academicas <span class="obligatorio">*</span></label>
                <input type="number" id="duracion_horas" name="duracion_horas" min="1" max="2000" required
                       value="<?= e(viejo('duracion_horas', (string) ($curso['duracion_horas'] ?? '100'))) ?>">
                <?php if ($m = error_de('duracion_horas')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
        </div>

        <div class="campo-doble">
            <div class="campo">
                <label for="precio">Precio (S/) <span class="obligatorio">*</span></label>
                <input type="number" id="precio" name="precio" step="0.01" min="1" required
                       value="<?= e(viejo('precio', (string) ($curso['precio'] ?? ''))) ?>">
                <?php if ($m = error_de('precio')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
            <div class="campo">
                <label for="certificacion">Certificacion <span class="obligatorio">*</span></label>
                <input type="text" id="certificacion" name="certificacion" maxlength="150" required
                       value="<?= e(viejo('certificacion', (string) ($curso['certificacion'] ?? ''))) ?>"
                       placeholder="Certificado digital a nombre de la Escuela Juridica">
                <?php if ($m = error_de('certificacion')): ?><p class="error-campo"><?= e($m) ?></p><?php endif; ?>
            </div>
        </div>

        <div class="campo">
            <label class="casilla">
                <input type="checkbox" name="destacado" value="1" <?= (int) ($curso['destacado'] ?? 0) === 1 ? 'checked' : '' ?>>
                <span>Mostrar como curso destacado en la pagina principal</span>
            </label>
            <label class="casilla">
                <input type="checkbox" name="activo" value="1" <?= (int) ($curso['activo'] ?? 1) === 1 ? 'checked' : '' ?>>
                <span>Curso activo y visible en el catalogo</span>
            </label>
        </div>

        <div class="acciones-formulario">
            <a class="boton boton-texto" href="<?= e(url('admin.cursos')) ?>">Cancelar</a>
            <button class="boton boton-primario" type="submit"><?= $curso ? 'Guardar cambios' : 'Registrar curso' ?></button>
        </div>
    </form>
</div>
