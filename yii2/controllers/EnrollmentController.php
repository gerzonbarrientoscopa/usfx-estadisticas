<?php

declare(strict_types=1);

namespace app\controllers;

use Throwable;
use Yii;
use yii\web\HttpException;

final class EnrollmentController extends PortalController
{
    public function actionFiscalParticular(): string
    {
        $baseYear = (int) date('Y') - 4;

        try {
            $careerOptions = $this->careerOptions();
            $selectedCareer = Yii::$app->request->post('carrera', '0-0');
            if (!is_string($selectedCareer)
                || ($selectedCareer !== '0-0' && !array_key_exists($selectedCareer, $careerOptions))
            ) {
                $selectedCareer = '0-0';
            }
            [$careerCode, $siteCode] = explode('-', $selectedCareer, 2);
            $rows = Yii::$app->db->createCommand(
                'EXEC EST_MatriculadosPorTipoColegio :gestion, :carrera, :sede',
                [
                    ':gestion' => $baseYear,
                    ':carrera' => $careerCode,
                    ':sede' => $siteCode,
                ],
            )->queryAll(\PDO::FETCH_NUM);
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar matrícula por tipo de colegio.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('fiscal-particular', [
            'careerOptions' => ['0-0' => 'Todas las carreras'] + $careerOptions,
            'selectedCareer' => $selectedCareer,
            'years' => range($baseYear, $baseYear + 4),
            'rows' => $rows,
            'totals' => $this->sumColumns($rows, 1, 5),
        ]);
    }

    public function actionPorProvincias(): string
    {
        $baseYear = (int) date('Y') - 4;

        try {
            $careerRows = Yii::$app->db->createCommand(
                "SELECT CodigoCarrera, NombreCortoCarrera FROM Carreras "
                . "WHERE CodigoEstadoCarrera = 'V' ORDER BY NombreCortoCarrera",
            )->queryAll();
            $careerOptions = [];
            foreach ($careerRows as $row) {
                $careerOptions[(string) $row['CodigoCarrera']] = (string) $row['NombreCortoCarrera'];
            }
            $selectedCareer = Yii::$app->request->post('carrera', '0');
            if (!is_string($selectedCareer)
                || ($selectedCareer !== '0' && !array_key_exists($selectedCareer, $careerOptions))
            ) {
                $selectedCareer = '0';
            }
            $rows = Yii::$app->db->createCommand(
                'EXEC dbo.EST_MatriculadosPorProvincias :gestion, :carrera, @codigoSede = :codigoSede',
                [
                    ':gestion' => $baseYear,
                    ':carrera' => $selectedCareer,
                    ':codigoSede' => '0',
                ],
            )->queryAll(\PDO::FETCH_NUM);
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar matrícula por provincias.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('por-provincias', [
            'careerOptions' => ['0' => 'Todas las carreras'] + $careerOptions,
            'selectedCareer' => $selectedCareer,
            'years' => range($baseYear, $baseYear + 4),
            'rows' => $rows,
            'totals' => $this->sumColumns($rows, 1, 5),
        ]);
    }

    public function actionMatriculadosTitulados(): string
    {
        $baseYear = (int) date('Y') - 4;
        try {
            $rows = Yii::$app->db->createCommand(
                'EXEC EST_MatriculadosTitulados :gestion',
                [':gestion' => $baseYear],
            )->queryAll(\PDO::FETCH_NUM);
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar matrícula y titulados.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('matriculados-titulados', [
            'rows' => $rows,
            'baseYear' => $baseYear,
        ]);
    }

    public function actionRegularesCarreraSexo(): string
    {
        try {
            $updatedAt = Yii::$app->dbStats
                ->createCommand('SELECT TOP 1 FechaActualizacion FROM RegularesGestion')
                ->queryScalar();
            $rows = Yii::$app->dbStats
                ->createCommand('EXEC MatriculaRegularesCarrera')
                ->queryAll();
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar matrícula regular por carrera y sexo.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $headers = $rows === [] ? [] : array_keys($rows[0]);
        $visibleIndexes = array_values(array_filter(
            array_keys($headers),
            static fn (int $index): bool => $index !== 1,
        ));
        $resultRows = [];
        $totals = array_fill_keys($visibleIndexes, 0.0);
        foreach ($rows as $row) {
            $values = array_values($row);
            $visibleRow = [];
            foreach ($visibleIndexes as $index) {
                $visibleRow[] = $values[$index] ?? '';
                if ($index > 1 && is_numeric($values[$index] ?? null)) {
                    $totals[$index] += (float) $values[$index];
                }
            }
            $resultRows[] = $visibleRow;
        }

        $tableHeaders = array_map(
            static fn (int $index): string => (string) $headers[$index],
            $visibleIndexes,
        );
        $tableTotals = [];
        foreach ($visibleIndexes as $index) {
            $tableTotals[] = $index === 0 ? 'Total' : ($index === 1 ? '' : $totals[$index]);
        }

        return $this->render('regulares-carrera-sexo', [
            'headers' => $tableHeaders,
            'rows' => $resultRows,
            'totals' => $tableTotals,
            'updatedAt' => $updatedAt,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function careerOptions(): array
    {
        $rows = Yii::$app->db->createCommand(
            'SELECT c.CodigoCarrera, s.CodigoSede, '
            . "c.NombreCortoCarrera + '(' + s.NombreSede + ')' AS Etiqueta "
            . 'FROM Carreras c '
            . 'INNER JOIN CarrerasSedes cs ON c.CodigoCarrera = cs.CodigoCarrera '
            . 'INNER JOIN Sedes s ON cs.CodigoSede = s.CodigoSede '
            . 'ORDER BY Etiqueta',
        )->queryAll();
        $options = [];
        foreach ($rows as $row) {
            $options[(string) $row['CodigoCarrera'] . '-' . (string) $row['CodigoSede']] =
                (string) $row['Etiqueta'];
        }
        return $options;
    }

    /**
     * @param array<int, array<int, mixed>> $rows
     * @return float[]
     */
    private function sumColumns(array $rows, int $start, int $end): array
    {
        $totals = array_fill(0, $end - $start + 1, 0.0);
        foreach ($rows as $row) {
            for ($column = $start; $column <= $end; $column++) {
                $totals[$column - $start] += is_numeric($row[$column] ?? null)
                    ? (float) $row[$column]
                    : 0.0;
            }
        }
        return $totals;
    }
}
