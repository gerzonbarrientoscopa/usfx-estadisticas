<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var string $selectedCareer */
/** @var string $mode */
/** @var int[] $years */
/** @var array<int, array<int, mixed>> $rows */

use yii\helpers\Html;

$this->title = 'Relación de nuevos y titulados — Formulario A-4';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['relacion-nuevos-titulados'], 'post', ['class' => 'portal-filter']) ?>
        <label for="mode-select">Datos por:</label>
        <?= Html::dropDownList('porCarrera', $mode, [
            '0' => 'General',
            '1' => 'Por carrera',
        ], ['id' => 'mode-select', 'class' => 'portal-select']) ?>
        <?php if ($mode === '1'): ?>
            <label for="career-select">Carrera:</label>
            <?= Html::dropDownList('carrera', $selectedCareer, $careerOptions, [
                'id' => 'career-select',
                'prompt' => 'Elija una carrera',
                'class' => 'portal-select',
            ]) ?>
        <?php endif; ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($mode === '1' && $selectedCareer === ''): ?>
        <p class="portal-message">Seleccione una carrera para consultar el informe.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Carrera</th>
                        <th scope="col" rowspan="2">Tipo</th>
                        <th scope="colgroup" colspan="<?= count($years) ?>">Gestión</th>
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
                            <?php for ($index = 0; $index <= 1; $index++): ?>
                                <td><?= Html::encode((string) ($row[$index] ?? '')) ?></td>
                            <?php endfor; ?>
                            <?php foreach ($years as $index => $_year): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row[$index + 2] ?? 0), 0, ',', '.')) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
