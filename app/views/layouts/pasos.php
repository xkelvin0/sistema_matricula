<?php
/** Indicador de progreso del flujo de matricula. @var int $paso */
$etapas = [1 => 'Datos del participante', 2 => 'Registro del pago', 3 => 'Confirmacion'];
?>
<ol class="pasos" aria-label="Progreso de la matricula">
    <?php foreach ($etapas as $numero => $nombre): ?>
        <?php
        $clase = $numero < $paso ? 'paso-completo' : ($numero === $paso ? 'paso-actual' : 'paso-pendiente');
        ?>
        <li class="paso <?= $clase ?>">
            <span class="paso-numero"><?= $numero ?></span>
            <span class="paso-nombre"><?= e($nombre) ?></span>
            <span class="sr-solo">
                <?= $numero < $paso ? '(completado)' : ($numero === $paso ? '(paso actual)' : '(pendiente)') ?>
            </span>
        </li>
    <?php endforeach; ?>
</ol>
