<?php

/** @var yii\web\View $this */
/** @var array<string, string> $facultyOptions */
/** @var array<string, string> $modalityOptions */
/** @var array<string, string> $subjectOptions */
/** @var string $selectedFaculty */
/** @var string $selectedModality */
/** @var string $selectedSemester */
/** @var string $selectedSubject */
/** @var string[] $headers */
/** @var array<int, array<int, mixed>> $rows */
/** @var array<int, mixed> $totalRow */

use yii\helpers\Html;
use app\assets\AppAsset;

$this->title = 'Historial de programaciones por facultad';
$this->registerJsFile('@web/js/programming-faculty-filters.js', [
    'depends' => [AppAsset::class],
]);
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['matriciales'], 'post', [
        'class' => 'portal-filter',
        'data-programming-filters' => 'true',
    ]) ?>
        <div class="portal-filter-field">
            <label for="faculty-select">Facultad:</label>
            <?= Html::dropDownList('codigofacultad', $selectedFaculty, $facultyOptions, [
                'id' => 'faculty-select',
                'prompt' => 'Elija una facultad',
                'class' => 'portal-select',
                'data-submit-on-change' => 'true',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="modality-select">Tipo de carrera:</label>
            <?= Html::dropDownList('modalidad', $selectedModality, $modalityOptions, [
                'id' => 'modality-select',
                'prompt' => 'Elija una modalidad',
                'class' => 'portal-select',
                'data-submit-on-change' => 'true',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="semester-select">Semestre:</label>
            <?= Html::dropDownList('semestre', $selectedSemester, [
                '1' => 'Primero',
                '2' => 'Segundo',
            ], [
                'id' => 'semester-select',
                'prompt' => 'Elija un semestre',
                'class' => 'portal-select',
                'data-submit-on-change' => 'true',
            ]) ?>
        </div>
        <div class="portal-filter-field">
            <label for="subject-select">Materia:</label>
            <?= Html::dropDownList('siglamateria', $selectedSubject, $subjectOptions, [
                'id' => 'subject-select',
                'prompt' => 'Elija una materia',
                'class' => 'portal-select',
                'data-submit-on-change' => 'true',
            ]) ?>
        </div>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedFaculty === ''): ?>
        <p class="portal-message">Seleccione una facultad para cargar los tipos de carrera.</p>
    <?php elseif ($selectedModality === ''): ?>
        <p class="portal-message">Seleccione el tipo de carrera para cargar las materias.</p>
    <?php elseif ($selectedSemester === ''): ?>
        <p class="portal-message">Seleccione un semestre; las materias disponibles ya están cargadas.</p>
    <?php elseif ($selectedSubject === ''): ?>
        <p class="portal-message">Seleccione una materia para mostrar las programaciones.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para los filtros seleccionados.</p>
    <?php else: ?>
        <p class="portal-note">La sigla seleccionada se busca en todas las carreras de la facultad.</p>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <?php foreach ($headers as $header): ?>
                            <th scope="col"><?= Html::encode($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($row as $index => $value): ?>
                                <td class="<?= $index < 4 ? '' : 'numeric' ?>">
                                    <?= Html::encode((string) $value) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <?php foreach ($totalRow as $index => $value): ?>
                            <td class="<?= $index < 4 ? '' : 'numeric' ?>">
                                <?= $index === 0 ? 'Totales' : Html::encode((string) $value) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
