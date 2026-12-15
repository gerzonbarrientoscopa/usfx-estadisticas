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

$this->title = 'Aprobados, reprobados y abandonos por gestión y modalidad';
$formRoute = ['/course-reports/aprobados-reprobados'];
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
                        <th scope="col" rowspan="2">N.º</th>
                        <th scope="col" rowspan="2">Asignatura</th>
                        <th scope="col" rowspan="2">Curso</th>
                        <th scope="col" rowspan="2">Grupo</th>
                        <th scope="col" rowspan="2">Docente</th>
                        <th scope="col" rowspan="2">Categoría</th>
                        <th scope="colgroup" colspan="3">Programados</th>
                        <th scope="colgroup" colspan="3">Aprobados</th>
                        <th scope="colgroup" colspan="3">Reprobados</th>
                        <th scope="colgroup" colspan="3">Abandonos</th>
                    </tr>
                    <tr>
                        <?php foreach (['Programados', 'Aprobados', 'Reprobados', 'Abandonos'] as $_type): ?>
                            <?php foreach (['Masculino', 'Femenino', 'Total'] as $_group): ?>
                                <th scope="col"><?= Html::encode($_type . ' ' . $_group) ?></th>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <?php foreach ([
                                'NombreMateria',
                                'Curso',
                                'Grupo',
                                'NombreDocente',
                                'NombreCategoriaDocente',
                                'ProgramadosMas',
                                'ProgramadosFem',
                                'Programados',
                                'AprobadosMas',
                                'AprobadosFem',
                                'Aprobados',
                                'ReprobadosMas',
                                'ReprobadosFem',
                                'Reprobados',
                                'AbandonosMas',
                                'AbandonosFem',
                                'Abandonos',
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
