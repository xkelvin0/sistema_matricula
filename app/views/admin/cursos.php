<?php /** @var array $cursos */ ?>
<div class="contenedor">
    <header class="admin-titulo">
        <div>
            <h1>Gestion de cursos</h1>
            <p class="texto-apoyo">Los cursos activos son los que ven los estudiantes en el catalogo.</p>
        </div>
        <a class="boton boton-primario" href="<?= e(url('admin.curso')) ?>">Nuevo curso</a>
    </header>

    <div class="tarjeta">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                <tr><th>Codigo</th><th>Nombre</th><th>Docente</th><th>Modalidad</th><th>Precio</th><th>Matriculas</th><th>Estado</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($cursos as $c): ?>
                    <tr>
                        <td data-titulo="Codigo"><strong><?= e($c['codigo']) ?></strong></td>
                        <td data-titulo="Nombre"><?= e($c['nombre']) ?>
                            <?php if ((int) $c['destacado'] === 1): ?><span class="pastilla pastilla-dorada pastilla-chica">Destacado</span><?php endif; ?>
                        </td>
                        <td data-titulo="Docente"><?= e($c['docente']) ?></td>
                        <td data-titulo="Modalidad"><?= e($c['modalidad']) ?></td>
                        <td data-titulo="Precio"><?= e(soles($c['precio'])) ?></td>
                        <td data-titulo="Matriculas"><?= Curso::matriculasDelCurso((int) $c['id']) ?></td>
                        <td data-titulo="Estado">
                            <span class="pastilla pastilla-chica <?= (int) $c['activo'] === 1 ? 'estado-confirmado' : 'estado-pago-observado' ?>">
                                <?= (int) $c['activo'] === 1 ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td data-titulo="Accion"><a class="boton boton-secundario boton-chico" href="<?= e(url('admin.curso', ['id' => (int) $c['id']])) ?>">Editar</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($cursos === []): ?>
                    <tr><td colspan="8" class="tabla-vacia">Aun no hay cursos registrados.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
