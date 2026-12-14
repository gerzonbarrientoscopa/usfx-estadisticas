<?php

/** @var yii\web\View $this */
/** @var array<string, string> $yearOptions */
/** @var string $selectedYear */
/** @var array<int, array<string, mixed>> $rows */

use yii\helpers\Html;

$this->title = 'Seguimiento de titulados';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['seguimiento-titulados'], 'post', ['class' => 'portal-filter']) ?>
        <label for="year-select">Gestión de ingreso:</label>
        <?= Html::dropDownList('gestion', $selectedYear, $yearOptions, [
            'id' => 'year-select',
            'prompt' => 'Elija una gestión',
            'class' => 'portal-select',
        ]) ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedYear === ''): ?>
        <p class="portal-message">Seleccione una gestión para consultar el seguimiento.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para la gestión seleccionada.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Carrera</th>
                        <th scope="col" rowspan="2">Nuevos <?= (int) $selectedYear ?></th>
                        <th scope="colgroup" colspan="20">Años desde el ingreso</th>
                    </tr>
                    <tr>
                        <?php for ($year = 1; $year <= 10; $year++): ?>
                            <th scope="colgroup" colspan="2"><?= Html::encode((string) $year) ?></th>
                        <?php endfor; ?>
                    </tr>
                    <tr>
                        <th scope="col"> </th>
                        <th scope="col"> </th>
                        <?php for ($year = 1; $year <= 10; $year++): ?>
                            <th scope="col">Egr.</th>
                            <th scope="col">Tit.</th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= Html::encode((string) $row['NombreCarrera']) ?></td>
                            <td class="numeric">
                                <?= Html::encode(number_format((float) $row['TotalIngresos'], 0, ',', '.')) ?>
                            </td>
                            <?php for ($year = 1; $year <= 10; $year++): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row[(string) $year] ?? 0), 0, ',', '.')) ?>
                                </td>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row[$year . 'TITULADOS'] ?? 0), 0, ',', '.')) ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
