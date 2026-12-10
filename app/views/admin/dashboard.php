<?php /** @var array $stats @var array $ultimas @var array $movimientos */ ?>
<div class="contenedor">
    <header class="admin-titulo">
        <div>
            <h1>Dashboard</h1>
            <p class="texto-apoyo">Resumen del proceso de matricula al <?= e(date('d/m/Y H:i')) ?>.</p>
        </div>
        <a class="boton boton-primario" href="<?= e(url('admin.matriculas')) ?>">Ver todas las matriculas</a>
    </header>

    <div class="rejilla rejilla-4 rejilla-indicadores">
        <article class="tarjeta indicador">
            <span class="indicador-etiqueta">Matriculas totales</span>
            <strong class="indicador-valor"><?= (int) $stats['total'] ?></strong>
            <span class="texto-apoyo"><?= (int) $stats['hoy'] ?> registradas hoy</span>
        </article>
        <article class="tarjeta indicador indicador-alerta">
            <span class="indicador-etiqueta">Pendientes de gestion</span>
            <strong class="indicador-valor"><?= (int) $stats['pendientes'] ?></strong>
            <span class="texto-apoyo">Recibido, en revision u observado</span>
        </article>
        <article class="tarjeta indicador indicador-exito">
            <span class="indicador-etiqueta">Confirmadas</span>
            <strong class="indicador-valor"><?= (int) $stats['confirmadas'] ?></strong>
            <span class="texto-apoyo">Incluye accesos enviados</span>
        </article>
        <article class="tarjeta indicador">
            <span class="indicador-etiqueta">Pagos validados</span>
            <strong class="indicador-valor"><?= e(soles($stats['recaudado'])) ?></strong>
            <span class="texto-apoyo"><?= (int) $stats['estudiantes'] ?> estudiantes registrados</span>
        </article>
    </div>

    <div class="dos-columnas">
        <section class="tarjeta">
            <h2>Matriculas por estado</h2>
            <?php $maximo = max(1, max($stats['por_estado'])); ?>
            <ul class="barras">
                <?php foreach (ESTADOS_MATRICULA as $clave => $nombre): ?>
                    <?php $valor = (int) ($stats['por_estado'][$clave] ?? 0); ?>
                    <li>
                        <div class="barra-encabezado">
                            <span><?= e($nombre) ?></span>
                            <strong><?= $valor ?></strong>
                        </div>
                        <div class="barra" role="img" aria-label="<?= e($nombre) ?>: <?= $valor ?> matriculas">
                            <span class="barra-relleno <?= e(estado_clase($clave)) ?>"
                                  style="width: <?= (int) round($valor / $maximo * 100) ?>%"></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="tarjeta">
            <h2>Matriculas por curso</h2>
            <?php if ($stats['por_curso'] === []): ?>
                <p class="texto-apoyo">Todavia no hay cursos registrados.</p>
            <?php else: ?>
                <?php $maxCurso = max(1, max(array_map(static fn($f) => (int) $f['total'], $stats['por_curso']))); ?>
                <ul class="barras">
                    <?php foreach ($stats['por_curso'] as $fila): ?>
                        <li>
                            <div class="barra-encabezado">
                                <span><?= e(mb_strimwidth((string) $fila['nombre'], 0, 42, '...')) ?></span>
                                <strong><?= (int) $fila['total'] ?></strong>
                            </div>
                            <div class="barra">
                                <span class="barra-relleno barra-azul"
                                      style="width: <?= (int) round((int) $fila['total'] / $maxCurso * 100) ?>%"></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <section class="tarjeta">
        <h2>Ultimas solicitudes</h2>
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                <tr>
                    <th>Codigo</th><th>Estudiante</th><th>Curso</th><th>Fecha</th><th>Estado</th><th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($ultimas as $m): ?>
                    <tr>
                        <td data-titulo="Codigo"><strong><?= e($m['codigo']) ?></strong></td>
                        <td data-titulo="Estudiante"><?= e($m['nombres'] . ' ' . $m['apellidos']) ?></td>
                        <td data-titulo="Curso"><?= e(mb_strimwidth((string) $m['curso_nombre'], 0, 40, '...')) ?></td>
                        <td data-titulo="Fecha"><?= e(fecha_corta($m['creado_en'])) ?></td>
                        <td data-titulo="Estado"><span class="pastilla <?= e(estado_clase((string) $m['estado'])) ?>"><?= e(estado_nombre((string) $m['estado'])) ?></span></td>
                        <td data-titulo="Accion"><a class="enlace-fuerte" href="<?= e(url('admin.matricula', ['id' => (int) $m['id']])) ?>">Revisar</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($ultimas === []): ?>
                    <tr><td colspan="6" class="tabla-vacia">Aun no hay matriculas registradas.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="tarjeta">
        <h2>Movimientos recientes</h2>
        <ol class="historial">
            <?php foreach ($movimientos as $h): ?>
                <li>
                    <span class="historial-fecha"><?= e(fecha_corta($h['creado_en'])) ?></span>
                    <strong><?= e($h['codigo']) ?> &middot; <?= e(estado_nombre((string) $h['estado_nuevo'])) ?></strong>
                    <p><?= e($h['estudiante']) ?> &middot; <?= e($h['observacion']) ?>
                        <?= $h['usuario'] ? '(' . e($h['usuario']) . ')' : '(estudiante)' ?></p>
                </li>
            <?php endforeach; ?>
            <?php if ($movimientos === []): ?>
                <li><p class="texto-apoyo">Sin movimientos registrados.</p></li>
            <?php endif; ?>
        </ol>
    </section>
</div>
