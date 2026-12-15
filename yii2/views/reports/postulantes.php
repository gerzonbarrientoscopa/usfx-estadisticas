<?php

/** @var yii\web\View $this */
/** @var array<string, string> $yearOptions */
/** @var array<string, string> $typeOptions */
/** @var array<string, string> $groupOptions */
/** @var array<string, string> $departmentOptions */
/** @var string $selectedYear */
/** @var string $selectedType */
/** @var string $selectedGroup */
/** @var string $selectedDepartment */
/** @var array<int, array<int, mixed>> $results */
/** @var float[] $totals */

use app\assets\AppAsset;
use yii\helpers\Html;

$this->title = 'Postulantes al examen de admisión';
$groupTitle = $groupOptions[$selectedGroup] ?? '';
$this->registerJsFile('@web/js/admissions-filters.js', [
    'depends' => [AppAsset::class],
]);
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>

    <?= Html::beginForm(['/admissions/postulantes'], 'post', [
        'class' => 'portal-filter',
        'data-admissions-filters' => 'true',
    ]) ?>
        <div class="portal-filter-field">
            <label for="year-select">Gestión:</label>
            <?= Html::dropDownList('gestion', $selectedYear, $yearOptions, [
                'id' => 'year-select',
                'prompt' => 'Elija una gestión',
                'class' => 'portal-select',
                'data-admissions-filter' => 'year',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="type-select">Tipo de curso:</label>
            <?= Html::dropDownList('tipoCurso', $selectedType, $typeOptions, [
                'id' => 'type-select',
                'prompt' => 'Elija un tipo de curso',
                'class' => 'portal-select',
                'data-admissions-filter' => 'type',
            ]) ?>
        </div>
        <fieldset class="portal-radio-group">
            <legend>Agrupar por:</legend>
            <?php foreach ($groupOptions as $value => $label): ?>
                <label>
                    <?= Html::radio('agrupadoPor', $selectedGroup === $value, [
                        'value' => $value,
                        'id' => 'group-' . $value,
                        'data-admissions-filter' => 'group',
                    ]) ?>
                    <?= Html::encode($label) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>
        <?php if ($selectedGroup === 'Pr'): ?>
            <div class="portal-filter-field">
                <label for="department-select">Departamento:</label>
                <?= Html::dropDownList('dpto', $selectedDepartment, $departmentOptions, [
                    'id' => 'department-select',
                    'prompt' => 'Elija un departamento',
                    'class' => 'portal-select',
                    'data-admissions-filter' => 'department',
                ]) ?>
            </div>
        <?php endif; ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedYear === ''): ?>
        <p class="portal-message">Seleccione una gestión para cargar los tipos de curso.</p>
    <?php elseif ($typeOptions === []): ?>
        <p class="portal-message">No hay tipos de curso disponibles para la gestión seleccionada.</p>
    <?php elseif ($selectedType === ''): ?>
        <p class="portal-message">Seleccione un tipo de curso para continuar.</p>
    <?php elseif ($selectedGroup === ''): ?>
        <p class="portal-message">Seleccione cómo desea agrupar los resultados.</p>
    <?php elseif ($selectedGroup === 'Pr' && $selectedDepartment === ''): ?>
        <p class="portal-message">Seleccione un departamento para consultar por provincia.</p>
    <?php elseif ($results === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <h3 class="portal-subtitle"><?= Html::encode('Resultados por ' . $groupTitle) ?></h3>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2"><?= Html::encode($groupTitle) ?></th>
                        <th scope="colgroup" colspan="3">Fiscal</th>
                        <th scope="colgroup" colspan="3">Particular</th>
                        <th scope="colgroup" colspan="3">Otro</th>
                        <th scope="col" rowspan="2">Total general</th>
                    </tr>
                    <tr>
                        <?php foreach (['Masculino', 'Femenino', 'Total'] as $label): ?>
                            <th scope="col"><?= Html::encode($label) ?></th>
                        <?php endforeach; ?>
                        <?php foreach (['Masculino', 'Femenino', 'Total'] as $label): ?>
                            <th scope="col"><?= Html::encode($label) ?></th>
                        <?php endforeach; ?>
                        <?php foreach (['Masculino', 'Femenino', 'Total'] as $label): ?>
                            <th scope="col"><?= Html::encode($label) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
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
            Los conteos agrupan a postulantes por carrera o lugar de nacimiento, según el filtro seleccionado.
        </p>
    <?php endif; ?>
</section>
