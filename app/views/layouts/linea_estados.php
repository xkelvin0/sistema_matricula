<?php
/** Linea de tiempo de los 5 estados. @var array $matricula */
$actual = estado_posicion((string) $matricula['estado']);
$i      = 0;
?>
<ol class="linea-estados" aria-label="Estado de la matricula">
    <?php foreach (ESTADOS_MATRICULA as $clave => $nombre): ?>
        <?php
        $i++;
        $clase = $i < $actual ? 'estado-completo' : ($i === $actual ? 'estado-actual' : 'estado-pendiente');
        ?>
        <li class="estado-item <?= $clase ?>">
            <span class="estado-punto"><?= $i ?></span>
            <span class="estado-texto"><?= e($nombre) ?></span>
            <span class="sr-solo">
                <?= $i < $actual ? '(etapa superada)' : ($i === $actual ? '(etapa actual)' : '(etapa pendiente)') ?>
            </span>
        </li>
    <?php endforeach; ?>
</ol>
