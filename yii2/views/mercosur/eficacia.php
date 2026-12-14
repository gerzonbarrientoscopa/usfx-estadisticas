<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var string $selectedCareer */
/** @var int $baseYear */
/** @var string|null $system */
/** @var array<int, array<string, mixed>> $rows */

use yii\helpers\Html;

$this->title = 'Eficacia — Formulario A-3';
$courseCount = $system === 'S' ? 10 : 5;
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= $this->render('_career-filter', [
        'action' => ['eficacia'],
        'careerOptions' => $careerOptions,
        'selectedCareer' => $selectedCareer,
    ]) ?>

    <?php if ($selectedCareer === ''): ?>
        <p class="portal-message">Seleccione una carrera para consultar el informe.</p>
    <?php elseif (!in_array($system, ['A', 'S'], true)): ?>
        <p class="portal-message">No se encontró un plan de estudios vigente para esta carrera.</p>
    <?php elseif ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para la carrera seleccionada.</p>
    <?php else: ?>
        <p><strong>Se consideran cinco gestiones anteriores desde <?= (int) $baseYear ?>.</strong></p>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Año de ingreso</th>
                        <th scope="colgroup" colspan="<?= Html::encode((string) $courseCount) ?>">
                            Estudiantes por curso o semestre de la misma generación
                        </th>
                        <th scope="colgroup" colspan="7">Graduados en años</th>
                    </tr>
                    <tr>
                        <?php for ($index = 1; $index <= $courseCount; $index++): ?>
                            <th scope="col"><?= $index ?><?= $index === 1 ? 'ro.' : 'do.' ?></th>
                        <?php endfor; ?>
                        <?php for ($index = 4; $index <= 10; $index++): ?>
                            <th scope="col"><?= $index ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= Html::encode((string) ($row['Gestion'] ?? '')) ?></td>
                            <?php for ($index = 1; $index <= $courseCount; $index++): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row['A' . $index] ?? 0), 0, ',', '.')) ?>
                                </td>
                            <?php endfor; ?>
                            <?php for ($index = 4; $index <= 10; $index++): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) ($row['Tit' . $index] ?? 0), 0, ',', '.')) ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
