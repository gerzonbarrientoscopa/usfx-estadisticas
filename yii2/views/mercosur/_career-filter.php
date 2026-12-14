<?php

/** @var string[] $careerOptions */
/** @var string $selectedCareer */
/** @var array|string $action */

use yii\helpers\Html;
?>
<?= Html::beginForm($action, 'post', ['class' => 'portal-filter']) ?>
    <label for="career-select">Carrera:</label>
    <?= Html::dropDownList('carrera', $selectedCareer, $careerOptions, [
        'id' => 'career-select',
        'prompt' => 'Elija una carrera',
        'class' => 'portal-select',
    ]) ?>
    <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
<?= Html::endForm() ?>
