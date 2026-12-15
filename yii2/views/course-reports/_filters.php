<?php

/** @var string[] $careerOptions */
/** @var string[] $yearOptions */
/** @var string[] $modalityOptions */
/** @var array<int, string> $formRoute */
/** @var string $selectedCareer */
/** @var string $selectedYear */
/** @var string $selectedModality */

use app\assets\AppAsset;
use yii\helpers\Html;

$canExport = $selectedCareer !== '' && $selectedYear !== '' && $selectedModality !== '';
$this->registerJsFile('@web/js/course-report-filters.js', [
    'depends' => [AppAsset::class],
]);
?>
<?= Html::beginForm($formRoute, 'post', [
    'class' => 'portal-filter',
    'data-course-report-filters' => 'true',
]) ?>
    <div class="portal-export-actions" role="group" aria-label="Exportar el reporte">
        <span class="portal-export-label">Exportar:</span>
        <?= Html::submitButton('PDF', [
            'name' => 'exportar',
            'value' => 'pdf',
            'class' => 'portal-submit',
            'disabled' => !$canExport,
        ]) ?>
        <?= Html::submitButton('Excel (.xlsx)', [
            'name' => 'exportar',
            'value' => 'xlsx',
            'class' => 'portal-submit',
            'disabled' => !$canExport,
        ]) ?>
        <?= Html::submitButton('CSV', [
            'name' => 'exportar',
            'value' => 'csv',
            'class' => 'portal-submit',
            'disabled' => !$canExport,
        ]) ?>
        <span class="portal-export-note">Se habilitan al elegir carrera, gestión y modalidad.</span>
    </div>
    <div class="portal-filter-field">
        <label for="career-select">Carrera:</label>
        <?= Html::dropDownList('codigocarrera', $selectedCareer, $careerOptions, [
            'id' => 'career-select',
            'prompt' => 'Elija una carrera',
            'class' => 'portal-select',
            'data-course-report-filter' => 'career',
        ]) ?>
    </div>
    <div class="portal-filter-field">
        <label for="year-select">Gestión:</label>
        <?= Html::dropDownList('gestionacademica', $selectedYear, $yearOptions, [
            'id' => 'year-select',
            'prompt' => 'Elija una gestión',
            'class' => 'portal-select',
            'data-course-report-filter' => 'year',
        ]) ?>
    </div>
    <div class="portal-filter-field">
        <label for="modality-select">Modalidad:</label>
        <?= Html::dropDownList('codigomodalidadcurso', $selectedModality, $modalityOptions, [
            'id' => 'modality-select',
            'prompt' => 'Elija una modalidad',
            'class' => 'portal-select',
            'data-course-report-filter' => 'modality',
        ]) ?>
    </div>
    <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
<?= Html::endForm() ?>
