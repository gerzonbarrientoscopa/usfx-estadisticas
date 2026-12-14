<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var array<string, string> $yearOptions */
/** @var string $selectedCareer */
/** @var string $selectedYear */
/** @var array<int, array<int, mixed>> $rows */
/** @var float[] $totals */

use yii\helpers\Html;

$this->title = 'Nuevos estudiantes';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['nuevos'], 'post', ['class' => 'portal-filter']) ?>
        <div class="portal-filter-field">
            <label for="career-select">Carrera:</label>
            <?= Html::dropDownList('carrera', $selectedCareer, $careerOptions, [
                'id' => 'career-select',
                'prompt' => 'Elija una carrera',
                'class' => 'portal-select',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="year-select">Gestión de ingreso:</label>
            <?= Html::dropDownList('gestion', $selectedYear, $yearOptions, [
                'id' => 'year-select',
                'prompt' => 'Elija una gestión',
                'class' => 'portal-select',
            ]) ?>
        </div>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedCareer === '' || $selectedYear === ''): ?>
        <p class="portal-message">Seleccione una carrera y una gestión para consultar.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Modalidad de ingreso</th>
                        <th scope="colgroup" colspan="3">Fiscal</th>
                        <th scope="colgroup" colspan="3">Particular</th>
                        <th scope="colgroup" colspan="3">Otros</th>
                        <th scope="col" rowspan="2">Total</th>
                    </tr>
                    <tr>
                        <?php for ($group = 0; $group < 3; $group++): ?>
                            <th scope="col">Masculino</th>
                            <th scope="col">Femenino</th>
                            <th scope="col">Total</th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= Html::encode((string) ($row[0] ?? '')) ?></td>
                            <?php for ($index = 1; $index <= 10; $index++): ?>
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
        <p class="portal-note">
            Se considera nuevo al estudiante que obtuvo su CU y se matriculó en un curso regular.
        </p>
    <?php endif; ?>
</section>
