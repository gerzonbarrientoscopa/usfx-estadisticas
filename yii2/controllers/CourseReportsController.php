<?php

declare(strict_types=1);

namespace app\controllers;

use app\components\ReportCsvExporter;
use app\components\CourseReportFileExporter;
use Throwable;
use Yii;
use yii\web\HttpException;
use yii\web\Response;

final class CourseReportsController extends PortalController
{
    private const TABLES = [
        'approved' => 'Apr_Rep_aba_DocentesMateriaGrupo',
        'repeaters' => 'RepetidasPorMateria',
    ];

    public function actionAprobadosReprobados(): string|Response
    {
        return $this->renderCourseReport('approved');
    }

    public function actionRepitentes(): string|Response
    {
        return $this->renderCourseReport('repeaters');
    }

    public function actionPromedios(): string
    {
        $year = (int) date('Y');
        try {
            $yearRows = Yii::$app->dbStats->createCommand(
                'SELECT DISTINCT c.CodigoCarrera, c.NombreCortoCarrera '
                . 'FROM Academica.dbo.Carreras c '
                . 'INNER JOIN Academica.dbo.CronogramaAcademico ca ON ca.CodigoCarrera = c.CodigoCarrera '
                . "WHERE ca.GestionAcademica IN (:gestion1, :gestion2, :gestion3) "
                . "AND ca.CodigoModalidadCurso IN ('NA', 'NS') ORDER BY c.NombreCortoCarrera",
                [
                    ':gestion1' => '1/' . $year,
                    ':gestion2' => '2/' . $year,
                    ':gestion3' => (string) $year,
                ],
            )->queryAll();
            $careerOptions = [];
            foreach ($yearRows as $row) {
                $careerOptions[(string) $row['CodigoCarrera']] = (string) $row['NombreCortoCarrera'];
            }

            $selectedCareer = Yii::$app->request->post('carrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $rows = [];
            if ($selectedCareer !== '') {
                $params = [
                    ':gestion1' => '1/' . $year,
                    ':gestion2' => '2/' . $year,
                    ':gestion3' => (string) $year,
                    ':carrera' => $selectedCareer,
                ];
                $sql = <<<'SQL'
SELECT Rango, Cantidad
FROM (
    SELECT COUNT(CASE WHEN Promedio BETWEEN 90 AND 100 THEN CU END) AS [90-100],
           COUNT(CASE WHEN Promedio BETWEEN 80 AND 89.9 THEN CU END) AS [80-89],
           COUNT(CASE WHEN Promedio BETWEEN 70 AND 79.9 THEN CU END) AS [70-79],
           COUNT(CASE WHEN Promedio BETWEEN 60 AND 69.9 THEN CU END) AS [60-69],
           COUNT(CASE WHEN Promedio BETWEEN 51 AND 59.9 THEN CU END) AS [51-59],
           COUNT(CASE WHEN Promedio < 51 THEN CU END) AS [<51],
           COUNT(*) AS [Total]
    FROM (
        SELECT CodigoCarrera,
               CU,
               CAST(ROUND((Fin + Segunda + 0.0) / (TotalFinal + TotalSegunda + 0.0), 0, 1) AS TINYINT) AS Promedio
        FROM (
            SELECT c.CU,
                   c.CodigoCarrera,
                   SUM(ISNULL(c.NotaFinal, 0)) AS Fin,
                   SUM(ISNULL(c.NotaFinalSegunda, 0)) AS Segunda,
                   COUNT(*) AS TotalFinal,
                   COUNT(CASE WHEN c.NotaFinalSegunda IS NOT NULL THEN c.CU END) AS TotalSegunda
            FROM Academica.dbo.Calificaciones c
            INNER JOIN (
                SELECT DISTINCT CU
                FROM Academica.dbo.Programaciones
                WHERE GestionAcademica IN (:gestion1, :gestion2, :gestion3)
            ) p ON p.CU = c.CU
            WHERE c.CodigoEstadoCalificacion NOT IN ('C', 'E')
              AND c.CodigoCarrera = :carrera
            GROUP BY c.CU, c.CodigoCarrera
        ) calculos
    ) promedios
) resumen
UNPIVOT (Cantidad FOR Rango IN
    ([90-100], [80-89], [70-79], [60-69], [51-59], [<51], [Total])) AS resultado
SQL;
                $rows = Yii::$app->dbStats->createCommand($sql, $params)->queryAll();
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de promedios.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('promedios', [
            'year' => $year,
            'careerOptions' => $careerOptions,
            'selectedCareer' => $selectedCareer,
            'rows' => $rows,
        ]);
    }

    private function renderCourseReport(string $kind): string|Response
    {
        if (!isset(self::TABLES[$kind])) {
            throw new HttpException(404);
        }
        $table = self::TABLES[$kind];

        try {
            $careerOptions = $this->careerOptions();
            $selectedCareer = Yii::$app->request->post('codigocarrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $yearOptions = [];
            $modalityOptions = [];
            if ($selectedCareer !== '') {
                $yearRows = Yii::$app->dbStats->createCommand(
                    'SELECT DISTINCT RTRIM(GestionAcademica) AS GestionAcademica, '
                    . 'CASE WHEN LEN(GestionAcademica) = 4 THEN 0 ELSE SUBSTRING(GestionAcademica, 1, 1) END AS Semestre, '
                    . 'CASE WHEN LEN(GestionAcademica) = 4 THEN GestionAcademica '
                    . 'ELSE SUBSTRING(GestionAcademica, 3, 4) END AS Gestion '
                    . "FROM {$table} WHERE CodigoCarrera = :carrera "
                    . 'ORDER BY Gestion DESC, Semestre DESC',
                    [':carrera' => $selectedCareer],
                )->queryAll();
                foreach ($yearRows as $row) {
                    $yearOptions[(string) $row['GestionAcademica']] = (string) $row['GestionAcademica'];
                }
            }

            $selectedYear = Yii::$app->request->post('gestionacademica', '');
            if (!is_string($selectedYear) || !array_key_exists($selectedYear, $yearOptions)) {
                $selectedYear = '';
            }

            if ($selectedCareer !== '' && $selectedYear !== '') {
                $modalityRows = Yii::$app->dbStats->createCommand(
                    'SELECT DISTINCT RTRIM(r.CodigoModalidadCurso) AS CodigoModalidadCurso, '
                    . 'm.NombreModalidadCurso '
                    . "FROM {$table} r "
                    . 'INNER JOIN ModalidadesCursos m ON r.CodigoModalidadCurso = m.CodigoModalidadCurso '
                    . 'WHERE r.CodigoCarrera = :carrera AND r.GestionAcademica = :gestion '
                    . 'AND m.ModalidadTitulacion = 0 ORDER BY m.NombreModalidadCurso',
                    [':carrera' => $selectedCareer, ':gestion' => $selectedYear],
                )->queryAll();
                foreach ($modalityRows as $row) {
                    $modalityOptions[(string) $row['CodigoModalidadCurso']] =
                        (string) $row['NombreModalidadCurso'];
                }
            }

            $selectedModality = Yii::$app->request->post('codigomodalidadcurso', '');
            if (!is_string($selectedModality)
                || !array_key_exists($selectedModality, $modalityOptions)
            ) {
                $selectedModality = '';
            }

            $rows = [];
            if ($selectedCareer !== '' && $selectedYear !== '' && $selectedModality !== '') {
                if ($kind === 'approved') {
                    $rows = Yii::$app->dbStats->createCommand(
                        "SELECT a.*, CASE d.CodigoCondicionLaboral "
                        . "WHEN 'DCS' THEN 'SUPLENTE' WHEN 'TIT' THEN 'TITULAR' "
                        . "WHEN 'DCF' THEN 'CONTRATO FIJO' WHEN 'DCC' THEN 'CONTRATO CONTINUO' "
                        . "WHEN 'inV' THEN 'INVITADO' ELSE 'AD-HONOREN O NO DECLARADO' "
                        . 'END AS NombreCategoriaDocente, d.CodigoCondicionLaboral '
                        . 'FROM Apr_Rep_aba_DocentesMateriaGrupo a '
                        . 'LEFT JOIN [172.17.1.30].rrhh.dbo.vcargashorarias d '
                        . 'ON a.CodigoCarrera = d.CodigoCarrera '
                        . 'AND a.IdPersona COLLATE modern_spanish_ci_as = d.IdPersona '
                        . 'AND a.SiglaMateria COLLATE modern_spanish_ci_as = d.SiglaMateria '
                        . 'AND a.Grupo COLLATE modern_spanish_ci_as = d.Grupo AND d.TipoGrupo = \'T\' '
                        . 'WHERE a.CodigoCarrera = :carrera AND a.GestionAcademica = :gestion '
                        . 'AND a.CodigoModalidadCurso = :modalidad '
                        . 'ORDER BY a.Curso, a.SiglaMateria, a.Grupo',
                        [
                            ':carrera' => $selectedCareer,
                            ':gestion' => $selectedYear,
                            ':modalidad' => $selectedModality,
                        ],
                    )->queryAll();
                } else {
                    $rows = Yii::$app->dbStats->createCommand(
                        'SELECT * FROM RepetidasPorMateria '
                        . 'WHERE CodigoCarrera = :carrera AND GestionAcademica = :gestion '
                        . 'AND CodigoModalidadCurso = :modalidad ORDER BY Curso, NombreMateria',
                        [
                            ':carrera' => $selectedCareer,
                            ':gestion' => $selectedYear,
                            ':modalidad' => $selectedModality,
                        ],
                    )->queryAll();
                }
            }

            $exportType = Yii::$app->request->post('exportar', '');
            if (is_string($exportType)
                && in_array($exportType, ['csv', 'pdf', 'xlsx'], true)
                && $selectedCareer !== ''
                && $selectedYear !== ''
                && $selectedModality !== ''
            ) {
                return $this->courseReportExport($kind, $exportType, $rows, [
                    'Carrera' => $careerOptions[$selectedCareer],
                    'Gestión académica' => $selectedYear,
                    'Modalidad' => $modalityOptions[$selectedModality],
                ]);
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de resultados por asignatura.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render($kind === 'approved' ? 'aprobados-reprobados' : 'repitentes', [
            'careerOptions' => $careerOptions,
            'yearOptions' => $yearOptions,
            'modalityOptions' => $modalityOptions,
            'selectedCareer' => $selectedCareer,
            'selectedYear' => $selectedYear,
            'selectedModality' => $selectedModality,
            'rows' => $rows,
        ]);
    }

    /**
     * Exports only the columns already shown in the report, excluding internal IDs.
     *
     * @param array<int, array<string, mixed>> $rows
     */
    private function courseReportExport(
        string $kind,
        string $format,
        array $rows,
        array $metadata,
    ): Response
    {
        $columns = $kind === 'approved'
            ? [
                ['Asignatura', 'NombreMateria'],
                ['Curso', 'Curso'],
                ['Grupo', 'Grupo'],
                ['Docente', 'NombreDocente'],
                ['Categoría', 'NombreCategoriaDocente'],
                ['Programados masculino', 'ProgramadosMas'],
                ['Programados femenino', 'ProgramadosFem'],
                ['Programados total', 'Programados'],
                ['Aprobados masculino', 'AprobadosMas'],
                ['Aprobados femenino', 'AprobadosFem'],
                ['Aprobados total', 'Aprobados'],
                ['Reprobados masculino', 'ReprobadosMas'],
                ['Reprobados femenino', 'ReprobadosFem'],
                ['Reprobados total', 'Reprobados'],
                ['Abandonos masculino', 'AbandonosMas'],
                ['Abandonos femenino', 'AbandonosFem'],
                ['Abandonos total', 'Abandonos'],
            ]
            : [
                ['Sigla de materia', 'SiglaMateria'],
                ['Asignatura', 'NombreMateria'],
                ['Plan de estudios', 'NumeroPlanEstudios'],
                ['Curso', 'Curso'],
                ['Alumnos que repiten', 'Repetidas'],
                ['Frecuencia promedio', 'Frecuencia'],
            ];
        $title = $kind === 'approved'
            ? 'Aprobados, reprobados y abandonos por gestión y modalidad'
            : 'Repitentes por asignatura, gestión y modalidad';
        $fileBase = $kind === 'approved' ? 'aprobados-reprobados' : 'repitentes';

        $file = match ($format) {
            'pdf' => [
                CourseReportFileExporter::buildPdf($title, $metadata, $columns, $rows),
                'application/pdf',
                $fileBase . '.pdf',
            ],
            'xlsx' => [
                CourseReportFileExporter::buildXlsx($title, $metadata, $columns, $rows),
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                $fileBase . '.xlsx',
            ],
            default => [
                ReportCsvExporter::build($rows, $columns),
                'text/csv; charset=UTF-8',
                $fileBase . '.csv',
            ],
        };

        $response = Yii::$app->response;
        $response->format = Response::FORMAT_RAW;
        $response->content = $file[0];
        $response->headers->set('Content-Type', $file[1]);
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $file[2] . '"');
        $response->headers->set('Cache-Control', 'no-store, private');
        return $response;
    }

    /**
     * Applies the account's assigned career scope when the user has one.
     *
     * @return array<string, string>
     */
    private function careerOptions(): array
    {
        $userCode = Yii::$app->user->identity->getUserCode();
        if ($userCode === '') {
            return [];
        }
        $rows = Yii::$app->db->createCommand(
            'SELECT DISTINCT c.CodigoCarrera, c.NombreCortoCarrera '
            . 'FROM Carreras c '
            . 'INNER JOIN ConfiguracionesUsuariosCarreras cu ON c.CodigoCarrera = cu.CodigoCarrera '
            . 'WHERE cu.CodigoUsuario = :usuario ORDER BY c.NombreCortoCarrera',
            [':usuario' => $userCode],
        )->queryAll();

        $options = [];
        foreach ($rows as $row) {
            $options[(string) $row['CodigoCarrera']] = (string) $row['NombreCortoCarrera'];
        }
        return $options;
    }
}
