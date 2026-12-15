<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var string $selectedValue */
/** @var array<int, array<int, mixed>> $results */
/** @var float[] $totals */
/** @var int[] $years */

use yii\helpers\Html;

$this->title = 'Matriculados por departamentos de Bolivia (A-6)';
$formRoute = ['matriculados-por-departamentos'];
if (Yii::$app->request->get('section') === 'mercosur') {
    $formRoute['section'] = 'mercosur';
}
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>

    <?= Html::beginForm($formRoute, 'post', ['class' => 'portal-filter']) ?>
        <label for="career-select">Carrera:</label>
        <?= Html::dropDownList('carrera', $selectedValue, $careerOptions, [
            'id' => 'career-select',
            'prompt' => 'Elija una carrera',
            'class' => 'portal-select',
        ]) ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedValue === ''): ?>
        <p class="portal-message">Seleccione una carrera para consultar el informe.</p>
    <?php elseif ($results === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Departamento</th>
                        <th scope="col" colspan="5">Gestión</th>
                    </tr>
                    <tr>
                        <?php foreach ($years as $year): ?>
                            <th scope="col"><?= (int) $year ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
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
