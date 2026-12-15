<?php

/** @var yii\web\View $this */
/** @var array<string, string> $yearOptions */
/** @var string $selectedYear */
/** @var array{headers: array<int, string>, rows: array<int, array<int, mixed>>, totals: array<int, mixed>} $table */
/** @var array<string, string> $modalities */

use yii\helpers\Html;

$this->title = 'Titulados por modalidad de egreso';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['titulados-por-modalidad'], 'post', ['class' => 'portal-filter']) ?>
        <label for="year-select">Gestión:</label>
        <?= Html::dropDownList('gestion', $selectedYear, $yearOptions, [
            'id' => 'year-select',
            'prompt' => 'Elija una gestión',
            'class' => 'portal-select',
        ]) ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedYear === ''): ?>
        <p class="portal-message">Seleccione una gestión para consultar el informe.</p>
    <?php elseif ($table['rows'] === []): ?>
        <p class="portal-message">No hay datos disponibles para la gestión seleccionada.</p>
    <?php else: ?>
        <?php if ($modalities !== []): ?>
            <fieldset class="portal-legend">
                <legend>Descripción Modalidad</legend>
                <?php foreach ($modalities as $code => $name): ?>
                    <span class="portal-legend-entry">
                        <strong class="portal-legend-code"><?= Html::encode($code) ?></strong>:
                        <span class="portal-legend-name"><?= Html::encode($name) ?></span>
                    </span>
                <?php endforeach; ?>
            </fieldset>
        <?php endif; ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <?php foreach ($table['headers'] as $header): ?>
                            <th scope="col"><?= Html::encode($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($table['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $index => $value): ?>
                                <td class="<?= $index === 0 ? '' : 'numeric' ?>">
                                    <?= Html::encode((string) $value) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <?php foreach ($table['totals'] as $index => $total): ?>
                            <td class="<?= $index === 0 ? '' : 'numeric' ?>">
                                <?= $index === 0 ? 'Total' : Html::encode(number_format((float) $total, 0, ',', '.')) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
