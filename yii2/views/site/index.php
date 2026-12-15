<?php

/** @var yii\web\View $this */
/** @var string|null $sectionLabel */

$this->title = $sectionLabel ?? 'San Francisco Xavier en Cifras';
?>
<section class="portal-content">
    <?php if ($sectionLabel !== null): ?>
        <h2><?= \yii\helpers\Html::encode($sectionLabel) ?></h2>
        <p>Seleccione una opción en el menú lateral.</p>
    <?php else: ?>
        <h2>Bienvenido</h2>
        <p>Bienvenido al portal de Estadísticas Universitarias.</p>
    <?php endif; ?>
    <p>
        Cualquier consulta o problema relacionado, comuníquese con la Dirección
        de Tecnologías de Información y Comunicación al teléfono 64-60220.
    </p>
</section>
