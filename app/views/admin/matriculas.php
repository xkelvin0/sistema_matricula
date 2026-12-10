<?php /** @var array $matriculas @var string $busqueda @var string $estado */ ?>
<div class="contenedor">
    <header class="admin-titulo">
        <div>
            <h1>Matriculas registradas</h1>
            <p class="texto-apoyo">Busca por codigo, DNI, nombre o correo y filtra por estado.</p>
        </div>
    </header>

    <form class="filtros" method="get" action="<?= e(base_url() . '/index.php') ?>">
        <input type="hidden" name="r" value="admin.matriculas">
        <div class="campo">
            <label for="q">Buscar</label>
            <input type="search" id="q" name="q" value="<?= e($busqueda) ?>" placeholder="EJ-<?= date('Y') ?>-0001, 71234567, Andrea...">
        </div>
        <div class="campo">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos</option>
                <?php foreach (ESTADOS_MATRICULA as $clave => $nombre): ?>
                    <option value="<?= e($clave) ?>" <?= $estado === $clave ? 'selected' : '' ?>><?= e($nombre) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo campo-acciones">
            <button class="boton boton-primario" type="submit">Aplicar</button>
            <a class="boton boton-texto" href="<?= e(url('admin.matriculas')) ?>">Limpiar</a>
        </div>
    </form>

    <p class="texto-apoyo" role="status"><?= count($matriculas) ?> resultado(s).</p>

    <div class="tarjeta">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                <tr>
                    <th>Codigo</th><th>Estudiante</th><th>DNI</th><th>Curso</th>
                    <th>Monto</th><th>Registro</th><th>Estado</th><th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($matriculas as $m): ?>
                    <tr>
                        <td data-titulo="Codigo"><strong><?= e($m['codigo']) ?></strong></td>
                        <td data-titulo="Estudiante"><?= e($m['nombres'] . ' ' . $m['apellidos']) ?><br><small><?= e($m['email']) ?></small></td>
                        <td data-titulo="DNI"><?= e($m['dni']) ?></td>
                        <td data-titulo="Curso"><?= e(mb_strimwidth((string) $m['curso_nombre'], 0, 38, '...')) ?></td>
                        <td data-titulo="Monto"><?= e(soles($m['monto_total'])) ?></td>
                        <td data-titulo="Registro"><?= e(fecha_corta($m['creado_en'])) ?></td>
                        <td data-titulo="Estado"><span class="pastilla <?= e(estado_clase((string) $m['estado'])) ?>"><?= e(estado_nombre((string) $m['estado'])) ?></span></td>
                        <td data-titulo="Accion"><a class="boton boton-secundario boton-chico" href="<?= e(url('admin.matricula', ['id' => (int) $m['id']])) ?>">Revisar</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($matriculas === []): ?>
                    <tr><td colspan="8" class="tabla-vacia">No hay matriculas que coincidan con el filtro.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
