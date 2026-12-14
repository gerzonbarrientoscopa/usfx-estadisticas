<?php

/** @var yii\web\View $this */
/** @var array<int, array<string, mixed>> $rows */
/** @var int[] $years */
/** @var array<string, array{egresados: float, titulados: float}> $totals */

use yii\helpers\Html;

$this->title = 'Egresados y titulados por gestión';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?php if ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para las gestiones seleccionadas.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col" rowspan="2">Carrera</th>
                        <?php foreach ($years as $year): ?>
                            <th scope="colgroup" colspan="2"><?= (int) $year ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <?php foreach ($years as $_year): ?>
                            <th scope="col">Egresados</th>
                            <th scope="col">Titulados</th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= Html::encode((string) $row['NombreCarrera']) ?></td>
                            <?php foreach ($years as $year): ?>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) $row['Egresados_' . $year], 0, ',', '.')) ?>
                                </td>
                                <td class="numeric">
                                    <?= Html::encode(number_format((float) $row['Titulados_' . $year], 0, ',', '.')) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>Totales</td>
                        <?php foreach ($years as $year): ?>
                            <td class="numeric">
                                <?= Html::encode(number_format($totals[(string) $year]['egresados'], 0, ',', '.')) ?>
                            </td>
                            <td class="numeric">
                                <?= Html::encode(number_format($totals[(string) $year]['titulados'], 0, ',', '.')) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
