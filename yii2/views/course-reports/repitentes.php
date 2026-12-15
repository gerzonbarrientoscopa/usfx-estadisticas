<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var array<string, string> $yearOptions */
/** @var array<string, string> $modalityOptions */
/** @var string $selectedCareer */
/** @var string $selectedYear */
/** @var string $selectedModality */
/** @var array<int, array<string, mixed>> $rows */

use yii\helpers\Html;

$this->title = 'Repitentes por asignatura, gestión y modalidad';
$formRoute = ['/course-reports/repitentes'];
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= $this->render('_filters', [
        'formRoute' => $formRoute,
        'careerOptions' => $careerOptions,
        'yearOptions' => $yearOptions,
        'modalityOptions' => $modalityOptions,
        'selectedCareer' => $selectedCareer,
        'selectedYear' => $selectedYear,
        'selectedModality' => $selectedModality,
    ]) ?>

    <?php if ($selectedCareer === '' || $selectedYear === '' || $selectedModality === ''): ?>
        <p class="portal-message">Seleccione carrera, gestión y modalidad para consultar.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <?= Html::beginForm($formRoute, 'post', ['class' => 'portal-filter portal-export']) ?>
            <?= Html::hiddenInput('codigocarrera', $selectedCareer) ?>
            <?= Html::hiddenInput('gestionacademica', $selectedYear) ?>
            <?= Html::hiddenInput('codigomodalidadcurso', $selectedModality) ?>
            <?= Html::submitButton('Descargar CSV', [
                'name' => 'exportar',
                'value' => 'csv',
                'class' => 'portal-submit',
            ]) ?>
        <?= Html::endForm() ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Sigla de materia</th>
                        <th scope="col">Asignatura</th>
                        <th scope="col">Plan de estudios</th>
                        <th scope="col">Curso</th>
                        <th scope="col">Alumnos que repiten</th>
                        <th scope="col">Frecuencia promedio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <?php foreach ([
                                'SiglaMateria',
                                'NombreMateria',
                                'NumeroPlanEstudios',
                                'Curso',
                                'Repetidas',
                                'Frecuencia',
                            ] as $column): ?>
                                <td><?= Html::encode((string) ($row[$column] ?? '')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
