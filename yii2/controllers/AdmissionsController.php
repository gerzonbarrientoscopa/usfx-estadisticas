<?php

declare(strict_types=1);

namespace app\controllers;

use Throwable;
use Yii;
use yii\web\HttpException;

final class AdmissionsController extends PortalController
{
    public function actionNuevos(): string
    {
        $selectedCareer = Yii::$app->request->post('carrera', '');
        $selectedYear = Yii::$app->request->post('gestion', '');
        $selectedCareer = is_string($selectedCareer) ? trim($selectedCareer) : '';
        $selectedYear = is_string($selectedYear) ? trim($selectedYear) : '';

        try {
            $careerRows = Yii::$app->db->createCommand(
                'SELECT CodigoCarrera, NombreCortoCarrera FROM Carreras ORDER BY NombreCortoCarrera',
            )->queryAll();
            $careerOptions = [];
            foreach ($careerRows as $row) {
                $careerOptions[trim((string) $row['CodigoCarrera'])] =
                    trim((string) $row['NombreCortoCarrera']);
            }
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $yearOptions = [];
            if ($selectedCareer !== '') {
                $yearRows = Yii::$app->db->createCommand(
                    'SELECT DISTINCT RTRIM(GestionAcademica) AS GestionAcademica, '
                    . 'CASE WHEN LEN(RTRIM(GestionAcademica)) > 4 '
                    . 'THEN SUBSTRING(RTRIM(GestionAcademica), 3, 15) '
                    . 'ELSE RTRIM(GestionAcademica) END AS Ordenar '
                    . "FROM Matriculas WHERE CodigoCarrera = :carrera "
                    . "AND CodigoModalidadCurso IN ('NA', 'NS') ORDER BY Ordenar DESC",
                    [':carrera' => $selectedCareer],
                )->queryAll();
                foreach ($yearRows as $row) {
                    $yearOptions[(string) $row['GestionAcademica']] = (string) $row['GestionAcademica'];
                }
            }
            if (!is_string($selectedYear) || !array_key_exists($selectedYear, $yearOptions)) {
                $selectedYear = '';
            }

            $rows = [];
            if ($selectedCareer !== '' && $selectedYear !== '') {
                $rows = Yii::$app->db->createCommand(
                    "SELECT ma.NombreModalidadAdmision, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio = 'FI' AND p.Sexo = 'M' THEN ma.NombreModalidadAdmision END) FIMas, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio = 'FI' AND p.Sexo = 'F' THEN ma.NombreModalidadAdmision END) FIFem, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio = 'FI' THEN ma.NombreModalidadAdmision END) FITotal, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio = 'PA' AND p.Sexo = 'M' THEN ma.NombreModalidadAdmision END) PAMas, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio = 'PA' AND p.Sexo = 'F' THEN ma.NombreModalidadAdmision END) PAFem, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio = 'PA' THEN ma.NombreModalidadAdmision END) PATotal, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio IS NULL AND p.Sexo = 'M' THEN ma.NombreModalidadAdmision END) OtrosMas, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio IS NULL AND p.Sexo = 'F' THEN ma.NombreModalidadAdmision END) OtrosFem, "
                    . "COUNT(CASE WHEN c.CodigoTipoColegio IS NULL THEN ma.NombreModalidadAdmision END) OtrosTotal, "
                    . 'COUNT(*) Total '
                    . 'FROM Universitarios u '
                    . 'INNER JOIN Matriculas m ON u.CU = m.CU AND u.GestionIngreso = m.GestionAcademica '
                    . 'INNER JOIN ModalidadesAdmision ma ON u.CodigoModalidadAdmision = ma.CodigoModalidadAdmision '
                    . 'INNER JOIN Personas p ON u.IdPersona = p.IdPersona '
                    . 'LEFT JOIN PersonasColegios pc ON p.IdPersona = pc.IdPersona '
                    . 'LEFT JOIN Colegios c ON pc.CodigoRUEColegio = c.CodigoRUEColegio '
                    . "WHERE u.CodigoCarrera = :carrera AND u.GestionIngreso = :gestion "
                    . "AND m.CodigoModalidadCurso IN ('NA', 'NS') "
                    . 'GROUP BY ma.NombreModalidadAdmision ORDER BY ma.NombreModalidadAdmision',
                    [':carrera' => $selectedCareer, ':gestion' => $selectedYear],
                )->queryAll(\PDO::FETCH_NUM);
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de nuevos estudiantes por carrera.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $totals = array_fill(0, 10, 0.0);
        foreach ($rows as $row) {
            for ($index = 1; $index <= 10; $index++) {
                $totals[$index - 1] += is_numeric($row[$index] ?? null)
                    ? (float) $row[$index]
                    : 0.0;
            }
        }

        return $this->render('@app/views/reports/nuevos.php', [
            'careerOptions' => $careerOptions,
            'yearOptions' => $yearOptions,
            'selectedCareer' => $selectedCareer,
            'selectedYear' => $selectedYear,
            'rows' => $rows,
            'totals' => $totals,
        ]);
    }

    public function actionPostulantes(): string
    {
        $request = Yii::$app->request;
        $selectedYear = $request->post('gestion', '');
        $selectedType = $request->post('tipoCurso', '');
        $selectedGroup = $request->post('agrupadoPor', '');
        $selectedDepartment = $request->post('dpto', '');
        $selectedYear = is_string($selectedYear) ? trim($selectedYear) : '';
        $selectedType = is_string($selectedType) ? trim($selectedType) : '';
        $selectedGroup = is_string($selectedGroup) ? trim($selectedGroup) : '';
        $selectedDepartment = is_string($selectedDepartment) ? trim($selectedDepartment) : '';

        try {
            $yearRows = Yii::$app->db->createCommand(
                'SELECT DISTINCT RTRIM(Gestion) AS Gestion, '
                . 'CASE WHEN LEN(RTRIM(Gestion)) > 4 '
                . 'THEN SUBSTRING(RTRIM(Gestion), 3, 15) ELSE RTRIM(Gestion) END AS Ordenar '
                . 'FROM CronogramaCursos ORDER BY Ordenar DESC',
            )->queryAll();
            $yearOptions = [];
            foreach ($yearRows as $row) {
                $yearOptions[(string) $row['Gestion']] = (string) $row['Gestion'];
            }
            if (!is_string($selectedYear) || !array_key_exists($selectedYear, $yearOptions)) {
                $selectedYear = '';
            }

            $typeOptions = [];
            if ($selectedYear !== '') {
                $typeRows = Yii::$app->db->createCommand(
                    'SELECT DISTINCT ma.CodigoModalidadAdmision, ma.NombreModalidadAdmision '
                    . 'FROM CronogramaCursos cc '
                    . 'INNER JOIN ModalidadesAdmision ma ON cc.CodigoTipoCurso = ma.CodigoModalidadAdmision '
                    . 'WHERE cc.Gestion = :gestion ORDER BY ma.NombreModalidadAdmision',
                    [':gestion' => $selectedYear],
                )->queryAll();
                foreach ($typeRows as $row) {
                    $typeOptions[trim((string) $row['CodigoModalidadAdmision'])] =
                        trim((string) $row['NombreModalidadAdmision']);
                }
            }
            if (!is_string($selectedType) || !array_key_exists($selectedType, $typeOptions)) {
                $selectedType = '';
            }

            $groupOptions = [
                'Ca' => 'Carrera',
                'De' => 'Departamento',
                'Pr' => 'Provincia',
                'Ur' => 'Área urbana o rural',
            ];
            if (!is_string($selectedGroup) || !array_key_exists($selectedGroup, $groupOptions)) {
                $selectedGroup = '';
            }

            $departmentOptions = [];
            if ($selectedGroup === 'Pr') {
                $departmentRows = Yii::$app->db->createCommand(
                    "SELECT CodigoDepartamento, NombreDepartamento FROM Departamentos "
                    . "WHERE CodigoPais = 'BO' ORDER BY NombreDepartamento",
                )->queryAll();
                foreach ($departmentRows as $row) {
                    $departmentOptions[trim((string) $row['CodigoDepartamento'])] =
                        trim((string) $row['NombreDepartamento']);
                }
            }
            if (!is_string($selectedDepartment)
                || !array_key_exists($selectedDepartment, $departmentOptions)
            ) {
                $selectedDepartment = '';
            }

            $results = [];
            if ($selectedYear !== '' && $selectedType !== '' && $selectedGroup !== '') {
                if ($selectedGroup !== 'Pr' || $selectedDepartment !== '') {
                    $results = $this->queryPostulantes(
                        $selectedYear,
                        $selectedType,
                        $selectedGroup,
                        $selectedDepartment,
                    );
                }
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de postulantes.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $totals = array_fill(0, 10, 0.0);
        foreach ($results as $row) {
            for ($index = 1; $index <= 10; $index++) {
                $totals[$index - 1] += is_numeric($row[$index] ?? null)
                    ? (float) $row[$index]
                    : 0.0;
            }
        }

        return $this->render('@app/views/reports/postulantes.php', [
            'yearOptions' => $yearOptions,
            'typeOptions' => $typeOptions,
            'groupOptions' => $groupOptions,
            'departmentOptions' => $departmentOptions,
            'selectedYear' => $selectedYear,
            'selectedType' => $selectedType,
            'selectedGroup' => $selectedGroup,
            'selectedDepartment' => $selectedDepartment,
            'results' => $results,
            'totals' => $totals,
        ]);
    }

    /**
     * Runs one of four fixed aggregation queries; request values never become SQL identifiers.
     *
     * @return array<int, array<int|string, mixed>>
     */
    private function queryPostulantes(
        string $year,
        string $type,
        string $group,
        string $department,
    ): array {
        $groups = [
            'Ca' => [
                'field' => 'ca.NombreCortoCarrera',
                'joins' => 'INNER JOIN Carreras ca ON mc.CodigoCarrera = ca.CodigoCarrera',
                'where' => '',
            ],
            'De' => [
                'field' => 'de.NombreDepartamento',
                'joins' => 'INNER JOIN Lugares l ON pe.IdLugarNacimiento = l.IdLugar '
                    . 'INNER JOIN Departamentos de ON l.CodigoPais = de.CodigoPais '
                    . 'AND l.CodigoDepartamento = de.CodigoDepartamento',
                'where' => " AND l.CodigoPais = 'BO'",
            ],
            'Pr' => [
                'field' => 'pr.NombreProvincia',
                'joins' => 'INNER JOIN Lugares l ON pe.IdLugarNacimiento = l.IdLugar '
                    . 'INNER JOIN Provincias pr ON l.CodigoPais = pr.CodigoPais '
                    . 'AND l.CodigoDepartamento = pr.CodigoDepartamento '
                    . 'AND l.CodigoProvincia = pr.CodigoProvincia',
                'where' => " AND l.CodigoPais = 'BO' AND l.CodigoDepartamento = :departamento",
            ],
            'Ur' => [
                'field' => "CASE WHEN lu.Urbano = 1 THEN 'Urbano' ELSE 'Rural' END",
                'joins' => 'INNER JOIN Lugares lu ON pe.IdLugarNacimiento = lu.IdLugar',
                'where' => " AND lu.CodigoPais = 'BO'",
            ],
        ];
        $selectedGroup = $groups[$group];
        $groupField = $selectedGroup['field'];
        $sql = "SELECT {$groupField} AS Grupo, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio = 'FI' AND pe.Sexo = 'M' THEN mc.IdPersona END) FiscalMas, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio = 'FI' AND pe.Sexo = 'F' THEN mc.IdPersona END) FiscalFem, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio = 'FI' THEN mc.IdPersona END) TotalFiscal, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio = 'PA' AND pe.Sexo = 'M' THEN mc.IdPersona END) ParticularMas, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio = 'PA' AND pe.Sexo = 'F' THEN mc.IdPersona END) ParticularFem, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio = 'PA' THEN mc.IdPersona END) TotalParticular, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio IS NULL AND pe.Sexo = 'M' THEN mc.IdPersona END) OtroMas, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio IS NULL AND pe.Sexo = 'F' THEN mc.IdPersona END) OtroFem, "
            . "COUNT(CASE WHEN c.CodigoTipoColegio IS NULL THEN mc.IdPersona END) TotalOtro, "
            . 'COUNT(*) Total '
            . 'FROM MatriculasCursos mc '
            . 'INNER JOIN Personas pe ON mc.IdPersona = pe.IdPersona '
            . $selectedGroup['joins'] . ' '
            . 'LEFT JOIN PersonasColegios pc ON mc.IdPersona = pc.IdPersona '
            . 'LEFT JOIN Colegios c ON pc.CodigoRUEColegio = c.CodigoRUEColegio '
            . "WHERE mc.Gestion = :gestion AND mc.CodigoTipoCurso = :tipo "
            . "AND mc.CodigoEstadoMatricula IN ('V', 'P') "
            . $selectedGroup['where'] . ' '
            . "GROUP BY {$groupField} ORDER BY Total DESC";
        $params = [':gestion' => $year, ':tipo' => $type];
        if ($group === 'Pr') {
            $params[':departamento'] = $department;
        }

        return Yii::$app->db->createCommand($sql, $params)->queryAll(\PDO::FETCH_NUM);
    }
}
