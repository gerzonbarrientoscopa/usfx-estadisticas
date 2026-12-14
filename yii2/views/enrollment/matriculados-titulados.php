<?php

/** @var yii\web\View $this */
/** @var array<int, array<int, mixed>> $rows */
/** @var int $baseYear */

use yii\helpers\Html;

$this->title = 'Matrícula regular y titulados por gestión';
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <p><strong>Últimas gestiones desde <?= (int) $baseYear ?></strong></p>
    <?php if ($rows === []): ?>
        <p class="portal-message">No hay datos disponibles para este informe.</p>
    <?php else: ?>
        <div class="portal-table-wrap">
            <table class="portal-table">
                <thead>
                    <tr>
                        <th scope="col">Gestión</th>
                        <th scope="col">Matriculados</th>
                        <th scope="col">Titulados en grado</th>
                        <th scope="col">Titulados en posgrado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach (array_slice($row, 0, 4) as $index => $value): ?>
                                <td class="<?= $index === 0 ? '' : 'numeric' ?>">
                                    <?= Html::encode((string) $value) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
