<?php

/** @var string[] $careerOptions */
/** @var string[] $yearOptions */
/** @var string[] $modalityOptions */
/** @var array<int, string> $formRoute */
/** @var string $selectedCareer */
/** @var string $selectedYear */
/** @var string $selectedModality */

use yii\helpers\Html;
?>
<?= Html::beginForm($formRoute, 'post', ['class' => 'portal-filter']) ?>
    <div class="portal-filter-field">
        <label for="career-select">Carrera:</label>
        <?= Html::dropDownList('codigocarrera', $selectedCareer, $careerOptions, [
            'id' => 'career-select',
            'prompt' => 'Elija una carrera',
            'class' => 'portal-select',
        ]) ?>
    </div>
    <div class="portal-filter-field">
        <label for="year-select">Gestión:</label>
        <?= Html::dropDownList('gestionacademica', $selectedYear, $yearOptions, [
            'id' => 'year-select',
            'prompt' => 'Elija una gestión',
            'class' => 'portal-select',
        ]) ?>
    </div>
    <div class="portal-filter-field">
        <label for="modality-select">Modalidad:</label>
        <?= Html::dropDownList('codigomodalidadcurso', $selectedModality, $modalityOptions, [
            'id' => 'modality-select',
            'prompt' => 'Elija una modalidad',
            'class' => 'portal-select',
        ]) ?>
    </div>
    <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
<?= Html::endForm() ?>
