<?php

/** @var yii\web\View $this */
/** @var int $lastYear */
/** @var array{headers: array<int, string>, rows: array<int, array<int, mixed>>, totals: array<int, mixed>} $table */
/** @var mixed $updatedAt */

use yii\helpers\Html;

$this->title = 'Evolución de la matrícula de nuevos estudiantes por carrera';
?>
<section class="portal-content">
    <h2>
        <?= Html::encode($this->title) ?>,
        gestiones 1995–<?= (int) $lastYear ?>
    </h2>
    <?php if ($updatedAt !== false && $updatedAt !== null): ?>
        <p><strong>Fecha y hora de actualización:</strong> <?= Html::encode((string) $updatedAt) ?></p>
    <?php endif; ?>

    <?php if ($table['rows'] === []): ?>
        <p class="portal-message">No hay datos disponibles para este informe.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <?php foreach ($table['headers'] as $header): ?>
                            <th scope="col"><?= Html::encode($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($table['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $index => $value): ?>
                                <td class="<?= $index === 0 ? '' : 'numeric' ?>">
                                    <?= Html::encode((string) $value) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <?php foreach ($table['totals'] as $index => $total): ?>
                            <td class="<?= $index === 0 ? '' : 'numeric' ?>">
                                <?= $index === 0 ? 'Total' : Html::encode(number_format((float) $total, 0, ',', '.')) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
