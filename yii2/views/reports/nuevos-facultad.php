<?php

/** @var yii\web\View $this */
/** @var int $gestion */
/** @var array<int, array{label: string, table: array{headers: array<int, string>, rows: array<int, array<int, mixed>>, totals: array<int, mixed>}}> $tables */

use yii\helpers\Html;

$this->title = 'Evolución de la matrícula de nuevos estudiantes por facultad';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <p><strong>Últimas cinco gestiones, desde <?= (int) $gestion ?></strong></p>

    <?php foreach ($tables as $section): ?>
        <h3 class="portal-subtitle"><?= Html::encode($section['label']) ?></h3>
        <?php if ($section['table']['rows'] === []): ?>
            <p class="portal-message">No hay datos disponibles para este informe.</p>
            <?php continue; ?>
        <?php endif; ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <?php foreach ($section['table']['headers'] as $header): ?>
                            <th scope="col"><?= Html::encode($header) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($section['table']['rows'] as $row): ?>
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
                        <?php foreach ($section['table']['totals'] as $index => $total): ?>
                            <td class="<?= $index === 0 ? '' : 'numeric' ?>">
                                <?= $index === 0 ? 'Total' : Html::encode(number_format((float) $total, 0, ',', '.')) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endforeach; ?>
</section>
