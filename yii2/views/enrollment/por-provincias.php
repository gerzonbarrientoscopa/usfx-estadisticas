<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var string $selectedCareer */
/** @var int[] $years */
/** @var array<int, array<int, mixed>> $rows */
/** @var float[] $totals */

use yii\helpers\Html;

$this->title = 'Matriculados (regulares) por provincias - Chuquisaca - Bolivia (A-6)';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['por-provincias'], 'post', ['class' => 'portal-filter']) ?>
        <label for="career-select">Carrera:</label>
        <?= Html::dropDownList('carrera', $selectedCareer, $careerOptions, [
            'id' => 'career-select',
            'class' => 'portal-select',
        ]) ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>
    <?php if ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Provincia</th>
                        <th scope="colgroup" colspan="5">Gestión</th>
                    </tr>
                    <tr>
                        <?php foreach ($years as $year): ?>
                            <th scope="col"><?= (int) $year ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= Html::encode((string) ($row[0] ?? '')) ?></td>
                            <?php for ($index = 1; $index <= 5; $index++): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row[$index] ?? 0), 0, ',', '.')) ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>Totales</td>
                        <?php foreach ($totals as $total): ?>
                            <td class="numeric"><?= Html::encode(number_format($total, 0, ',', '.')) ?></td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
