<?php $mensajes = flash_obtener(); ?>
<?php if ($mensajes !== []): ?>
    <div class="contenedor zona-alertas">
        <?php foreach ($mensajes as $m): ?>
            <?php
            $clase = match ($m['tipo']) {
                'exito' => 'alerta-exito',
                'error' => 'alerta-error',
                default => 'alerta-info',
            };
            $icono = match ($m['tipo']) {
                'exito' => 'Listo:',
                'error' => 'Atencion:',
                default => 'Informacion:',
            };
            ?>
            <div class="alerta <?= $clase ?>" role="alert">
                <strong><?= $icono ?></strong> <?= e($m['mensaje']) ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
