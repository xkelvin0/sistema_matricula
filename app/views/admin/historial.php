<?php /** @var array $movimientos */ ?>
<div class="contenedor">
    <header class="admin-titulo">
        <div>
            <h1>Historial de cambios</h1>
            <p class="texto-apoyo">Ultimos <?= count($movimientos) ?> movimientos registrados en el sistema.</p>
        </div>
    </header>

    <div class="tarjeta">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                <tr><th>Fecha</th><th>Matricula</th><th>Estudiante</th><th>Cambio</th><th>Observacion</th><th>Responsable</th></tr>
                </thead>
                <tbody>
                <?php foreach ($movimientos as $h): ?>
                    <tr>
                        <td data-titulo="Fecha"><?= e(fecha_corta($h['creado_en'])) ?></td>
                        <td data-titulo="Matricula"><strong><?= e($h['codigo']) ?></strong></td>
                        <td data-titulo="Estudiante"><?= e($h['estudiante']) ?></td>
                        <td data-titulo="Cambio">
                            <?= $h['estado_anterior'] ? e(estado_nombre((string) $h['estado_anterior'])) . ' &rarr; ' : '' ?>
                            <span class="pastilla pastilla-chica <?= e(estado_clase((string) $h['estado_nuevo'])) ?>"><?= e(estado_nombre((string) $h['estado_nuevo'])) ?></span>
                        </td>
                        <td data-titulo="Observacion"><?= e($h['observacion']) ?></td>
                        <td data-titulo="Responsable"><?= $h['usuario'] ? e($h['usuario']) : 'Estudiante' ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($movimientos === []): ?>
                    <tr><td colspan="6" class="tabla-vacia">Sin movimientos registrados.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
