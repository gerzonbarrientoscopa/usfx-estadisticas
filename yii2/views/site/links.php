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
    </ul>
</section>
