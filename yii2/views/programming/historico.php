<?php

/** @var yii\web\View $this */
/** @var array<string, string> $careerOptions */
/** @var string $selectedCareer */
/** @var array<int, array<string, mixed>> $annualized */
/** @var array<int, array<string, mixed>> $semesterized */

use yii\helpers\Html;

$this->title = 'Historial de programaciones';
$renderTable = static function (array $rows): string {
    if ($rows === []) {
        return '<p class="portal-message">No hay datos disponibles para esta modalidad.</p>';
    }

    $columns = array_values(array_filter(
        array_keys($rows[0]),
        static fn (string|int $column): bool => strcasecmp((string) $column, 'CodigoCarrera') !== 0,
    ));
    $html = '<div class="portal-table-wrap"><table class="portal-table"><thead><tr>';
    foreach ($columns as $column) {
        $label = match (strtolower((string) $column)) {
            'curso' => 'Curso',
            'siglamateria' => 'Sigla',
            'nombremateria' => 'Nombre de materia',
            'numeroplanestudios' => 'N.º de plan',
            default => (string) $column,
        };
        $html .= '<th scope="col">' . Html::encode($label) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($columns as $column) {
            $html .= '<td>' . Html::encode((string) ($row[$column] ?? '')) . '</td>';
        }
        $html .= '</tr>';
    }
    return $html . '</tbody></table></div>';
};
?>
<section class="portal-content">
    <h2><?= Html::encode($this->title) ?></h2>
    <?= Html::beginForm(['historico'], 'post', ['class' => 'portal-filter']) ?>
        <label for="career-select">Carrera:</label>
        <?= Html::dropDownList('codigocarrera', $selectedCareer, $careerOptions, [
            'id' => 'career-select',
            'prompt' => 'Elija una carrera',
            'class' => 'portal-select',
        ]) ?>
        <?= Html::submitButton('Consultar', ['class' => 'portal-submit']) ?>
    <?= Html::endForm() ?>

    <?php if ($selectedCareer === ''): ?>
        <p class="portal-message">Seleccione una carrera para consultar el historial.</p>
    <?php else: ?>
        <h3 class="portal-subtitle">Programación anualizada</h3>
        <?= $renderTable($annualized) ?>
        <h3 class="portal-subtitle">Programación semestralizada</h3>
        <?= $renderTable($semesterized) ?>
    <?php endif; ?>
</section>
