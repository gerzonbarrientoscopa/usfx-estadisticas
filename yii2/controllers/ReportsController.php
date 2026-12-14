<?php

declare(strict_types=1);

namespace app\controllers;

use app\components\ReportTableBuilder;
use Throwable;
use Yii;
use yii\web\HttpException;

final class ReportsController extends PortalController
{
    public function actionTituladosCarreras(): string
    {
        try {
            $updatedAt = Yii::$app->dbStats
                ->createCommand('SELECT TOP 1 FechaActualizacion FROM Titulos')
                ->queryScalar();
            $rows = Yii::$app->dbStats
                ->createCommand('EXEC TituladosCarrera')
                ->queryAll();
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de títulos.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $shownIndexes = [];
        foreach (array_keys($columns) as $index) {
            if ($index === 0 || ($index >= 4 && ($index - 4) % 3 === 0)) {
                $shownIndexes[] = $index;
            }
        }

        $tableRows = [];
        $totals = array_fill_keys($shownIndexes, 0.0);
        foreach ($rows as $row) {
            $values = array_values($row);
            $displayValues = [];
            foreach ($shownIndexes as $index) {
                $value = $values[$index] ?? '';
                $displayValues[] = $value;
                if ($index !== 0 && is_numeric($value)) {
                    $totals[$index] += (float) $value;
                }
            }
            $tableRows[] = $displayValues;
        }

        $headers = array_map(
            static fn (int $index): string => (string) ($columns[$index] ?? ''),
            $shownIndexes,
        );
        $shownTotals = array_values(array_intersect_key($totals, array_flip($shownIndexes)));

        return $this->render('titulados-carreras', [
            'headers' => $headers,
            'rows' => $tableRows,
            'totals' => $shownTotals,
            'updatedAt' => $updatedAt,
        ]);
    }

    public function actionMatriculadosPorDepartamentos(): string
    {
        try {
            $careerRows = Yii::$app->db->createCommand(
                "SELECT c.CodigoCarrera, "
                . "c.NombreCortoCarrera + '(' + s.NombreSede + ')' AS Etiqueta, "
                . 's.CodigoSede '
                . 'FROM Carreras c '
                . 'INNER JOIN CarrerasSedes cs ON c.CodigoCarrera = cs.CodigoCarrera '
                . 'INNER JOIN Sedes s ON cs.CodigoSede = s.CodigoSede '
                . 'ORDER BY Etiqueta',
            )->queryAll();
        } catch (Throwable $exception) {
            Yii::error('No se pudieron consultar las carreras del informe.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $careerOptions = [];
        foreach ($careerRows as $careerRow) {
            $value = (string) $careerRow['CodigoCarrera'] . '-' . (string) $careerRow['CodigoSede'];
            $careerOptions[$value] = (string) $careerRow['Etiqueta'];
        }

        $selectedValue = Yii::$app->request->post('carrera');
        $results = [];
        $totals = [0.0, 0.0, 0.0, 0.0, 0.0];
        $years = range((int) date('Y') - 4, (int) date('Y'));

        if (is_string($selectedValue) && array_key_exists($selectedValue, $careerOptions)) {
            [$careerCode, $siteCode] = array_map('intval', explode('-', $selectedValue, 2));

            try {
                $results = Yii::$app->db->createCommand(
                    'EXEC EST_MatriculadosPorDepatamentro :gestion, :carrera, :sede',
                    [
                        ':gestion' => $years[0],
                        ':carrera' => $careerCode,
                        ':sede' => $siteCode,
                    ],
                )->queryAll(\PDO::FETCH_NUM);
            } catch (Throwable $exception) {
                Yii::error('No se pudo consultar el informe de matrícula por departamento.', __METHOD__);
                throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
            }

            foreach ($results as $row) {
                for ($index = 1; $index <= 5; $index++) {
                    $totals[$index - 1] += is_numeric($row[$index] ?? null)
                        ? (float) $row[$index]
                        : 0.0;
                }
            }
        } else {
            $selectedValue = '';
        }

        return $this->render('matriculados-por-departamentos', [
            'careerOptions' => $careerOptions,
            'selectedValue' => $selectedValue,
            'results' => $results,
            'totals' => $totals,
            'years' => $years,
        ]);
    }

    public function actionNuevosFacultad(): string
    {
        $gestion = (int) date('Y') - 4;

        try {
            $tables = [];
            foreach ([1 => 'Anualizadas y primer semestre', 0 => 'Segundo semestre'] as $semester => $label) {
                $rows = Yii::$app->db->createCommand(
                    'EXEC EST_NuevosFacultad :gestion, :semestre',
                    [':gestion' => $gestion, ':semestre' => $semester],
                )->queryAll();
                $tables[] = [
                    'label' => $label,
                    'table' => ReportTableBuilder::build($rows, false),
                ];
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de nuevos estudiantes por facultad.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('nuevos-facultad', [
            'gestion' => $gestion,
            'tables' => $tables,
        ]);
    }

    public function actionNuevosPorCarrera(): string
    {
        try {
            $updatedAt = Yii::$app->dbStats
                ->createCommand('SELECT TOP 1 FechaActualizacion FROM RegularesGestion')
                ->queryScalar();
            $rows = Yii::$app->dbStats
                ->createCommand('EXEC MatriculaNuevosCarrera')
                ->queryAll();
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de nuevos estudiantes por carrera.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $table = ReportTableBuilder::build($rows, true);
        $updatedAtTimestamp = is_string($updatedAt) ? strtotime($updatedAt) : false;
        $lastYear = $updatedAtTimestamp === false
            ? (int) date('Y')
            : (int) date('Y', $updatedAtTimestamp);

        return $this->render('nuevos-por-carrera', [
            'lastYear' => $lastYear,
            'table' => $table,
            'updatedAt' => $updatedAt,
        ]);
    }
}
