<?php

/** @var yii\web\View $this */
/** @var array<int, array{label: string, url: string}> $links */

use yii\helpers\Html;

$this->title = 'Enlaces de interés';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <ul class="portal-links">
        <?php foreach ($links as $link): ?>
            <li>
                <a href="<?= Html::encode($link['url']) ?>" target="_blank" rel="noopener noreferrer">
                    <?= Html::encode($link['label']) ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li>Departamento de Planificación Académica — enlace antiguo por HTTP deshabilitado.</li>
        <li>Departamento de Títulos — enlace antiguo por HTTP deshabilitado.</li>
    </ul>
    <p class="portal-note">
        Solo se conservan aquí los enlaces con HTTPS. Los antiguos destinos por HTTP no se abren desde el portal seguro.
    </p>
</section>
