<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var string $selectedCareer */
/** @var int[] $years */
/** @var array<string, float[]> $counts */
/** @var array<int, float|null> $ratios */

use yii\helpers\Html;

$this->title = 'Relación docentes–estudiantes — Formulario A-4';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= $this->render('_career-filter', [
        'action' => ['relacion-docente-estudiante'],
        'careerOptions' => $careerOptions,
        'selectedCareer' => $selectedCareer,
    ]) ?>

    <?php if ($selectedCareer === ''): ?>
        <p class="portal-message">Seleccione una carrera para consultar el informe.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Docente / Estudiante</th>
                        <th scope="colgroup" colspan="<?= count($years) ?>">Gestión</th>
                    </tr>
                    <tr>
                        <?php foreach ($years as $year): ?>
                            <th scope="col"><?= (int) $year ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (['DOCENTE' => 'Docentes', 'UNIVERSITARIO' => 'Estudiantes'] as $key => $label): ?>
                        <tr>
                            <th scope="row"><?= Html::encode($label) ?></th>
                            <?php foreach ($counts[$key] as $value): ?>
                                <td class="numeric"><?= Html::encode(number_format($value, 0, ',', '.')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th scope="row">Estudiantes por docente</th>
                        <?php foreach ($ratios as $ratio): ?>
                            <td class="numeric">
                                <?= $ratio === null ? '—' : Html::encode(number_format($ratio, 2, ',', '.')) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="portal-report-note">Nota: Se toma las 5 gestiones Anteriores</p>
    <?php endif; ?>
</section>
