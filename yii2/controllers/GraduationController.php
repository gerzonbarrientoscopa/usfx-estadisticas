<?php

declare(strict_types=1);

namespace app\controllers;

use app\components\ReportTableBuilder;
use Throwable;
use Yii;
use yii\web\HttpException;

final class GraduationController extends PortalController
{
    public function actionTituladosPorModalidad(): string
    {
        $selectedYear = Yii::$app->request->post('gestion', '');

        try {
            $yearValues = Yii::$app->db->createCommand(
                'SELECT DISTINCT YEAR(FechaEmision) AS Gestion '
                . 'FROM PersonasTitulos '
                . 'WHERE YEAR(FechaEmision) >= 2020 AND YEAR(FechaEmision) <= YEAR(GETDATE()) '
                . 'ORDER BY Gestion DESC',
            )->queryColumn();
            $yearOptions = array_combine(
                array_map('strval', $yearValues),
                array_map('strval', $yearValues),
            ) ?: [];
            if (!is_string($selectedYear) || !array_key_exists($selectedYear, $yearOptions)) {
                $selectedYear = '';
            }

            $rows = [];
            if ($selectedYear !== '') {
                $rows = Yii::$app->db->createCommand(
                    'EXEC sp_EstadisticaTituladosPorCarrera :gestion',
                    [':gestion' => (int) $selectedYear],
                )->queryAll();
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de titulados por modalidad.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $table = ReportTableBuilder::build($rows, false);
        $modalities = [];
        $modalityCodes = array_slice($table['headers'], 1);
        if ($modalityCodes !== []) {
            $placeholders = [];
            $params = [];
            foreach ($modalityCodes as $index => $code) {
                if (!preg_match('/\A[A-Za-z0-9_-]{1,30}\z/', $code)) {
                    continue;
                }
                $placeholder = ':modalidad' . $index;
                $placeholders[] = $placeholder;
                $params[$placeholder] = $code;
            }

            if ($placeholders !== []) {
                try {
                    $modalityRows = Yii::$app->db->createCommand(
                        'SELECT CodigoModalidadCurso, NombreModalidadCurso FROM ModalidadesCursos '
                        . 'WHERE CodigoModalidadCurso IN (' . implode(', ', $placeholders) . ')',
                        $params,
                    )->queryAll();
                    foreach ($modalityRows as $row) {
                        $modalities[(string) $row['CodigoModalidadCurso']] =
                            (string) $row['NombreModalidadCurso'];
                    }
                } catch (Throwable $exception) {
                    Yii::error('No se pudieron consultar los nombres de modalidades.', __METHOD__);
                    throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
                }
            }
        }

        return $this->render('@app/views/reports/titulados-por-modalidad', [
            'yearOptions' => $yearOptions,
            'selectedYear' => $selectedYear,
            'table' => $table,
            'modalities' => $modalities,
        ]);
    }

    public function actionEgresadosTitulados(): string
    {
        $years = range((int) date('Y') - 5, (int) date('Y'));
        $egresadosParts = [];
        $tituladosParts = [];
        $params = [];
        $egresadosFilter = [];
        $tituladosFilter = [];

        foreach ($years as $index => $year) {
            $egFilter = ':eg_filter_' . $index;
            $egSum = ':eg_sum_' . $index;
            $titleFilter = ':title_filter_' . $index;
            $titleSum = ':title_sum_' . $index;
            $egresadosFilter[] = $egFilter;
            $tituladosFilter[] = $titleFilter;
            $egresadosParts[] = "SUM(CASE WHEN anio.Gestion = {$egSum} THEN 1 ELSE 0 END) AS [Egresados_{$year}]";
            $tituladosParts[] = "SUM(CASE WHEN YEAR(e.FechaEmision) = {$titleSum} THEN 1 ELSE 0 END) AS [Titulados_{$year}]";
            $params[$egFilter] = (string) $year;
            $params[$egSum] = (string) $year;
            $params[$titleFilter] = $year;
            $params[$titleSum] = $year;
        }

        $egresadosYear = "CASE WHEN LEN(e.GestionAcademica) = 4 "
            . 'THEN e.GestionAcademica ELSE SUBSTRING(e.GestionAcademica, 3, 4) END';
        $tituladosCareer = "CASE WHEN CHARINDEX('-', e.CUPersonaTitulo) > 0 "
            . "THEN SUBSTRING(e.CUPersonaTitulo, 1, CHARINDEX('-', e.CUPersonaTitulo) - 1) ELSE NULL END";
        $sql = 'SELECT COALESCE(eg.NombreCarrera, ti.NombreCarrera) AS NombreCarrera, '
            . implode(', ', array_map(
                static fn (int $year): string =>
                    "COALESCE(eg.[Egresados_{$year}], 0) AS [Egresados_{$year}], "
                    . "COALESCE(ti.[Titulados_{$year}], 0) AS [Titulados_{$year}]",
                $years,
            ))
            . ' FROM ('
            . 'SELECT e.CodigoCarrera, u.CodigoSede, '
            . "c.NombreCarrera + '(' + s.NombreSede + ')' AS NombreCarrera, "
            . implode(', ', $egresadosParts) . ' '
            . 'FROM Egresados e '
            . 'INNER JOIN Carreras c ON e.CodigoCarrera = c.CodigoCarrera '
            . 'INNER JOIN Universitarios u ON e.CU = u.CU '
            . 'INNER JOIN Sedes s ON u.CodigoSede = s.CodigoSede '
            . "CROSS APPLY (SELECT {$egresadosYear} AS Gestion) anio "
            . 'WHERE anio.Gestion IN (' . implode(', ', $egresadosFilter) . ') '
            . 'GROUP BY e.CodigoCarrera, u.CodigoSede, c.NombreCarrera, s.NombreSede'
            . ') eg FULL OUTER JOIN ('
            . 'SELECT c.CodigoCarrera, u.CodigoSede, '
            . "c.NombreCarrera + '(' + s.NombreSede + ')' AS NombreCarrera, "
            . implode(', ', $tituladosParts) . ' '
            . 'FROM PersonasTitulos e '
            . 'INNER JOIN Titulos t ON e.IdTitulo = t.IdTitulo '
            . 'INNER JOIN Universitarios u ON u.CU = e.CUPersonaTitulo '
            . 'INNER JOIN Carreras c ON ' . $tituladosCareer . ' = c.CodigoCarrera '
            . 'INNER JOIN Sedes s ON s.CodigoSede = u.CodigoSede '
            . 'INNER JOIN Pr_Resolucion re ON re.CodigoCarrera = c.CodigoCarrera '
            . 'AND re.IdPersona = e.IdPersona AND re.IdTitulo = e.IdTitulo '
            . "WHERE t.TipoTitulo = 'DiplomaAcademico' "
            . 'AND YEAR(e.FechaEmision) IN (' . implode(', ', $tituladosFilter) . ') '
            . 'GROUP BY c.CodigoCarrera, u.CodigoSede, c.NombreCarrera, s.NombreSede'
            . ') ti ON eg.CodigoCarrera = ti.CodigoCarrera AND eg.CodigoSede = ti.CodigoSede '
            . 'ORDER BY NombreCarrera';

        try {
            $rows = Yii::$app->db->createCommand($sql, $params)->queryAll();
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de egresados y titulados.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $totals = array_fill_keys(array_map(
            static fn (int $year): string => (string) $year,
            $years,
        ), ['egresados' => 0.0, 'titulados' => 0.0]);
        foreach ($rows as $row) {
            foreach ($years as $year) {
                $totals[(string) $year]['egresados'] += (float) ($row['Egresados_' . $year] ?? 0);
                $totals[(string) $year]['titulados'] += (float) ($row['Titulados_' . $year] ?? 0);
            }
        }

        return $this->render('@app/views/reports/egresados-titulados', [
            'rows' => $rows,
            'years' => $years,
            'totals' => $totals,
        ]);
    }

    public function actionSeguimientoTitulados(): string
    {
        $selectedYear = Yii::$app->request->post('gestion', '');

        try {
            $yearValues = Yii::$app->db->createCommand(
                'SELECT DISTINCT YEAR(FechaEmision) AS Gestion '
                . 'FROM PersonasTitulos '
                . 'WHERE YEAR(FechaEmision) >= 2017 AND YEAR(FechaEmision) <= YEAR(GETDATE()) '
                . 'ORDER BY Gestion',
            )->queryColumn();
            $yearOptions = array_combine(
                array_map('strval', $yearValues),
                array_map('strval', $yearValues),
            ) ?: [];
            if (!is_string($selectedYear) || !array_key_exists($selectedYear, $yearOptions)) {
                $selectedYear = '';
            }

            $rows = [];
            if ($selectedYear !== '') {
                $pattern = '%' . $selectedYear;
                $params = [
                    ':ingreso_egresos' => $pattern,
                    ':gestion_academica' => $pattern,
                    ':ingreso_programacion' => $pattern,
                    ':ingreso_titulos' => $pattern,
                    ':titulo_desde' => (int) $selectedYear,
                ];
                $rows = Yii::$app->db->createCommand($this->seguimientoTituladosSql(), $params)
                    ->queryAll();
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el seguimiento de titulados.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('@app/views/reports/seguimiento-titulados', [
            'yearOptions' => $yearOptions,
            'selectedYear' => $selectedYear,
            'rows' => $rows,
        ]);
    }

    private function seguimientoTituladosSql(): string
    {
        return <<<'SQL'
SELECT egresados.NombreCarrera,
       egresados.TotalIngresos,
       egresados.[1], egresados.[2], egresados.[3], egresados.[4], egresados.[5],
       egresados.[6], egresados.[7], egresados.[8], egresados.[9], egresados.[10],
       titulados.[1TITULADOS], titulados.[2TITULADOS], titulados.[3TITULADOS],
       titulados.[4TITULADOS], titulados.[5TITULADOS], titulados.[6TITULADOS],
       titulados.[7TITULADOS], titulados.[8TITULADOS], titulados.[9TITULADOS],
       titulados.[10TITULADOS]
FROM (
    SELECT t.CodigoCarrera, t.CodigoSede, t.NombreCarrera, i.TotalIngresos,
           ISNULL(t.[1], 0) AS [1], ISNULL(t.[2], 0) AS [2],
           ISNULL(t.[3], 0) AS [3], ISNULL(t.[4], 0) AS [4],
           ISNULL(t.[5], 0) AS [5], ISNULL(t.[6], 0) AS [6],
           ISNULL(t.[7], 0) AS [7], ISNULL(t.[8], 0) AS [8],
           ISNULL(t.[9], 0) AS [9], ISNULL(t.[10], 0) AS [10]
    FROM (
         SELECT c.NombreCarrera + '(' + s.NombreSede + ')' AS NombreCarrera,
               u.CodigoCarrera, u.CodigoSede,
               ISNULL(CAST(CASE WHEN LEN(e.GestionAcademica) = 4
                    THEN e.GestionAcademica ELSE SUBSTRING(e.GestionAcademica, 3, 4) END AS INT), 0)
               - CAST(CASE WHEN LEN(u.GestionIngreso) = 4
                    THEN u.GestionIngreso ELSE SUBSTRING(u.GestionIngreso, 3, 4) END AS INT) AS CantidadAnios,
               COUNT(*) AS Egresados
        FROM Universitarios u
         INNER JOIN Carreras c ON c.CodigoCarrera = u.CodigoCarrera
         INNER JOIN Sedes s ON s.CodigoSede = u.CodigoSede
        LEFT JOIN Egresados e ON u.CU = e.CU
        WHERE u.GestionIngreso LIKE :ingreso_egresos
          AND ISNULL(CAST(CASE WHEN LEN(e.GestionAcademica) = 4
                    THEN e.GestionAcademica ELSE SUBSTRING(e.GestionAcademica, 3, 4) END AS INT), 0)
              - CAST(CASE WHEN LEN(u.GestionIngreso) = 4
                    THEN u.GestionIngreso ELSE SUBSTRING(u.GestionIngreso, 3, 4) END AS INT) > 0
         GROUP BY c.NombreCarrera, s.NombreSede, u.CodigoCarrera, u.CodigoSede,
                 ISNULL(CAST(CASE WHEN LEN(e.GestionAcademica) = 4
                    THEN e.GestionAcademica ELSE SUBSTRING(e.GestionAcademica, 3, 4) END AS INT), 0)
                 - CAST(CASE WHEN LEN(u.GestionIngreso) = 4
                    THEN u.GestionIngreso ELSE SUBSTRING(u.GestionIngreso, 3, 4) END AS INT)
    ) sourceEgresados
    PIVOT (MAX(Egresados) FOR CantidadAnios IN
        ([1], [2], [3], [4], [5], [6], [7], [8], [9], [10])) t
    INNER JOIN (
        SELECT u.CodigoCarrera, u.CodigoSede, COUNT(*) AS TotalIngresos
        FROM Universitarios u
        INNER JOIN Programaciones m ON u.CU = m.CU
        WHERE m.GestionAcademica LIKE :gestion_academica
          AND u.GestionIngreso LIKE :ingreso_programacion
          AND m.CodigoModalidadCurso IN ('NA', 'NS')
          AND m.CursoActual = 1
        GROUP BY u.CodigoCarrera, u.CodigoSede
    ) i ON t.CodigoCarrera = i.CodigoCarrera AND t.CodigoSede = i.CodigoSede
) egresados
INNER JOIN (
    SELECT t.CodigoCarrera, t.CodigoSede, t.NombreCarrera,
           ISNULL(t.[1], 0) AS [1TITULADOS], ISNULL(t.[2], 0) AS [2TITULADOS],
           ISNULL(t.[3], 0) AS [3TITULADOS], ISNULL(t.[4], 0) AS [4TITULADOS],
           ISNULL(t.[5], 0) AS [5TITULADOS], ISNULL(t.[6], 0) AS [6TITULADOS],
           ISNULL(t.[7], 0) AS [7TITULADOS], ISNULL(t.[8], 0) AS [8TITULADOS],
           ISNULL(t.[9], 0) AS [9TITULADOS], ISNULL(t.[10], 0) AS [10TITULADOS]
    FROM (
         SELECT c.NombreCarrera + '(' + s.NombreSede + ')' AS NombreCarrera,
               u.CodigoCarrera, u.CodigoSede,
               YEAR(b.FechaEmision)
               - CAST(CASE WHEN LEN(u.GestionIngreso) = 4
                    THEN u.GestionIngreso ELSE SUBSTRING(u.GestionIngreso, 3, 4) END AS INT) AS CantidadAnios,
               COUNT(*) AS Titulados
        FROM Universitarios u
         INNER JOIN Carreras c ON c.CodigoCarrera = u.CodigoCarrera
         INNER JOIN Sedes s ON s.CodigoSede = u.CodigoSede
        LEFT JOIN (
            SELECT e.CUPersonaTitulo AS CU, e.IdPersona, e.IdTitulo, e.FechaEmision
            FROM PersonasTitulos e
            INNER JOIN Titulos t ON e.IdTitulo = t.IdTitulo
            INNER JOIN Pr_Resolucion re ON re.CodigoCarrera =
                CASE WHEN CHARINDEX('-', e.CUPersonaTitulo) > 0
                     THEN SUBSTRING(e.CUPersonaTitulo, 1, CHARINDEX('-', e.CUPersonaTitulo) - 1)
                     ELSE NULL END
                AND re.IdPersona = e.IdPersona AND re.IdTitulo = e.IdTitulo
            WHERE t.TipoTitulo = 'DiplomaAcademico'
              AND YEAR(e.FechaEmision) >= :titulo_desde
              AND YEAR(e.FechaEmision) <= YEAR(GETDATE())
        ) b ON u.CU = b.CU
        WHERE u.GestionIngreso LIKE :ingreso_titulos
          AND YEAR(b.FechaEmision)
              - CAST(CASE WHEN LEN(u.GestionIngreso) = 4
                    THEN u.GestionIngreso ELSE SUBSTRING(u.GestionIngreso, 3, 4) END AS INT) > 0
         GROUP BY c.NombreCarrera, s.NombreSede, u.CodigoCarrera, u.CodigoSede,
                 YEAR(b.FechaEmision)
                 - CAST(CASE WHEN LEN(u.GestionIngreso) = 4
                    THEN u.GestionIngreso ELSE SUBSTRING(u.GestionIngreso, 3, 4) END AS INT)
    ) sourceTitulados
    PIVOT (MAX(Titulados) FOR CantidadAnios IN
        ([1], [2], [3], [4], [5], [6], [7], [8], [9], [10])) t
) titulados ON egresados.CodigoCarrera = titulados.CodigoCarrera
           AND egresados.CodigoSede = titulados.CodigoSede
ORDER BY egresados.NombreCarrera
SQL;
    }
}
