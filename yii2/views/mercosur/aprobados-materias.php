<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var array<string, string> $modalityOptions */
/** @var array<string, string> $yearOptions */
/** @var string $selectedCareer */
/** @var string $selectedModality */
/** @var string $selectedYear */
/** @var array<int, array<int, mixed>> $rows */

use yii\helpers\Html;

$this->title = 'Aprobados, reprobados y abandonos por materia — Formulario A-4';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['aprobados-materias'], 'post', ['class' => 'portal-filter']) ?>
        <div class="portal-filter-field">
            <label for="career-select">Carrera:</label>
            <?= Html::dropDownList('codigoCarrera', $selectedCareer, $careerOptions, [
                'id' => 'career-select',
                'prompt' => 'Elija una carrera',
                'class' => 'portal-select',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="modality-select">Modalidad del curso:</label>
            <?= Html::dropDownList('codigoModalidadCurso', $selectedModality, $modalityOptions, [
                'id' => 'modality-select',
                'prompt' => 'Elija una modalidad',
                'class' => 'portal-select',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="year-select">Gestión:</label>
            <?= Html::dropDownList('gestionAcademica', $selectedYear, $yearOptions, [
                'id' => 'year-select',
                'prompt' => 'Elija una gestión',
                'class' => 'portal-select',
            ]) ?>
        </div>
        <?= Html::submitButton('Procesar Datos', [
            'name' => 'accion',
            'value' => 'Procesar Datos',
            'class' => 'portal-submit',
        ]) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedCareer === '' || $selectedModality === '' || $selectedYear === ''): ?>
        <p class="portal-message">Seleccione carrera, modalidad y gestión para consultar.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Asignatura</th>
                        <th scope="col">Curso</th>
                        <th scope="col">Aprobados</th>
                        <th scope="col">Reprobados</th>
                        <th scope="col">Abandonos</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::encode((string) ($row[0] ?? '')) ?></td>
                            <td><?= Html::encode((string) ($row[1] ?? '')) ?></td>
                            <?php for ($column = 2; $column <= 5; $column++): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row[$column] ?? 0), 0, ',', '.')) ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
