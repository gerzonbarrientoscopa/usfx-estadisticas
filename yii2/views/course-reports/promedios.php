<?php

/** @var yii\web\View $this */
/** @var int $year */
/** @var array<string, string> $careerOptions */
/** @var string $selectedCareer */
/** @var array<int, array<string, mixed>> $rows */

use yii\helpers\Html;

$this->title = 'Promedios';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['promedios'], 'post', ['class' => 'portal-filter']) ?>
        <label for="career-select">Carrera:</label>
        <?= Html::dropDownList('carrera', $selectedCareer, $careerOptions, [
            'id' => 'career-select',
            'prompt' => 'Elija una carrera',
            'class' => 'portal-select',
        ]) ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedCareer === ''): ?>
        <p class="portal-message">Seleccione una carrera para consultar los promedios de <?= (int) $year ?>.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para la carrera seleccionada.</p>
    <?php else: ?>
        <h3 class="portal-subtitle">Promedios — Gestión <?= (int) $year ?></h3>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col">Rango de promedios</th>
                        <th scope="col">Cantidad de universitarios</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= Html::encode((string) $row['Rango']) ?></td>
                            <td class="numeric"><?= Html::encode(number_format((float) $row['Cantidad'], 0, ',', '.')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
