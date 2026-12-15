<?php

declare(strict_types=1);

namespace app\controllers;

use Throwable;
use Yii;
use yii\web\HttpException;

final class MercosurController extends PortalController
{
    public function actionEficacia(): string
    {
        try {
            $careerOptions = $this->careerOptions();
            $selectedCareer = Yii::$app->request->post('carrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $baseYear = (int) Yii::$app->db->createCommand('SELECT YEAR(GETDATE()) - 5')->queryScalar();
            $system = null;
            $rows = [];
            if ($selectedCareer !== '') {
                [$careerCode, $siteCode] = explode('-', $selectedCareer, 2);
                $system = Yii::$app->db->createCommand(
                    "SELECT TOP 1 CodigoSistema FROM PlanesEstudios "
                    . "WHERE CodigoCarrera = :carrera AND CodigoEstadoPlanEstudios = 'V' "
                    . 'ORDER BY NumeroPlanEstudios ASC',
                    [':carrera' => $careerCode],
                )->queryScalar();
                if (is_string($system) && in_array($system, ['A', 'S'], true)) {
                    $rows = Yii::$app->db->createCommand(
                        'EXEC EST_Eficacia :gestion, :carrera, :sede',
                        [
                            ':gestion' => $baseYear,
                            ':carrera' => $careerCode,
                            ':sede' => $siteCode,
                        ],
                    )->queryAll();
                }
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de eficacia.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('eficacia', [
            'careerOptions' => $careerOptions,
            'selectedCareer' => $selectedCareer,
            'baseYear' => $baseYear,
            'system' => $system,
            'rows' => $rows,
        ]);
    }

    public function actionRelacionDocenteEstudiante(): string
    {
        try {
            $careerOptions = $this->careerOptions();
            $selectedCareer = Yii::$app->request->post('carrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $baseYear = (int) Yii::$app->db->createCommand('SELECT YEAR(GETDATE()) - 5')->queryScalar();
            $rows = [];
            if ($selectedCareer !== '') {
                [$careerCode, $siteCode] = explode('-', $selectedCareer, 2);
                $rows = Yii::$app->db->createCommand(
                    'EXEC EST_RelacionDocenteEstudiante :gestion, :carrera, :sede',
                    [
                        ':gestion' => $baseYear,
                        ':carrera' => $careerCode,
                        ':sede' => $siteCode,
                    ],
                )->queryAll(\PDO::FETCH_NUM);
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar la relación docente-estudiante.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $counts = ['DOCENTE' => array_fill(0, 6, 0.0), 'UNIVERSITARIO' => array_fill(0, 6, 0.0)];
        foreach ($rows as $row) {
            $label = strtoupper((string) ($row[0] ?? ''));
            if (!array_key_exists($label, $counts)) {
                continue;
            }
            for ($index = 0; $index < 6; $index++) {
                $counts[$label][$index] = is_numeric($row[$index + 1] ?? null)
                    ? (float) $row[$index + 1]
                    : 0.0;
            }
        }
        $years = range($baseYear, $baseYear + 5);
        $ratios = [];
        foreach ($years as $index => $year) {
            $teachers = $counts['DOCENTE'][$index];
            $students = $counts['UNIVERSITARIO'][$index];
            $ratios[] = $teachers > 0 ? $students / $teachers : null;
        }

        return $this->render('relacion-docente-estudiante', [
            'careerOptions' => $careerOptions,
            'selectedCareer' => $selectedCareer,
            'years' => $years,
            'counts' => $counts,
            'ratios' => $ratios,
        ]);
    }

    public function actionRelacionNuevosTitulados(): string
    {
        try {
            $careerOptions = $this->careerOptions();
            $mode = Yii::$app->request->post('porCarrera', '0');
            $mode = is_string($mode) && in_array($mode, ['0', '1'], true) ? $mode : '0';
            $selectedCareer = Yii::$app->request->post('carrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }
            if ($mode !== '1') {
                $selectedCareer = '';
            }

            $baseYear = (int) Yii::$app->db->createCommand('SELECT YEAR(GETDATE()) - 4')->queryScalar();
            $rows = [];
            if ($mode === '0' || $selectedCareer !== '') {
                [$careerCode, $siteCode] = $selectedCareer === ''
                    ? ['0', '0']
                    : explode('-', $selectedCareer, 2);
                $rows = Yii::$app->db->createCommand(
                    'EXEC EST_NuevosTitulados :gestion, :carrera, :sede',
                    [
                        ':gestion' => $baseYear,
                        ':carrera' => $careerCode,
                        ':sede' => $siteCode,
                    ],
                )->queryAll(\PDO::FETCH_NUM);
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar la relación de nuevos y titulados.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('relacion-nuevos-titulados', [
            'careerOptions' => $careerOptions,
            'selectedCareer' => $selectedCareer,
            'mode' => $mode,
            'years' => range($baseYear, $baseYear + 4),
            'rows' => $rows,
        ]);
    }

    public function actionDocentesTiempoCompleto(): string
    {
        try {
            $careerOptions = $this->careerOptions();
            $mode = Yii::$app->request->post('porCarrera', '0');
            $mode = is_string($mode) && in_array($mode, ['0', '1'], true) ? $mode : '0';
            $selectedCareer = Yii::$app->request->post('carrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }
            if ($mode !== '1') {
                $selectedCareer = '';
            }

            $baseYear = (int) Yii::$app->db->createCommand('SELECT YEAR(GETDATE()) - 5')->queryScalar();
            $rows = [];
            if ($mode === '0' || $selectedCareer !== '') {
                [$careerCode, $siteCode] = $selectedCareer === ''
                    ? ['0', '0']
                    : explode('-', $selectedCareer, 2);
                $rows = Yii::$app->db->createCommand(
                    'EXEC EST_DocentesEquivalentes :gestion, :carrera, :sede',
                    [
                        ':gestion' => $baseYear,
                        ':carrera' => $careerCode,
                        ':sede' => $siteCode,
                    ],
                )->queryAll(\PDO::FETCH_NUM);
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el informe de docentes equivalentes.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('docentes-tiempo-completo', [
            'careerOptions' => $careerOptions,
            'selectedCareer' => $selectedCareer,
            'mode' => $mode,
            'years' => range($baseYear, $baseYear + 5),
            'rows' => $rows,
        ]);
    }

    public function actionAprobadosMaterias(): string
    {
        $selectedCareer = Yii::$app->request->post('codigoCarrera', '');
        $selectedModality = Yii::$app->request->post('codigoModalidadCurso', '');
        $selectedYear = Yii::$app->request->post('gestionAcademica', '');
        $shouldQuery = Yii::$app->request->post('accion') === 'Procesar Datos';

        try {
            $careerOptions = $this->careerOptions();
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $modalityOptions = [];
            $yearOptions = [];
            $rows = [];
            if ($selectedCareer !== '') {
                [$careerCode, $siteCode] = explode('-', $selectedCareer, 2);
                $modalityRows = Yii::$app->db->createCommand(
                    'SELECT DISTINCT p.CodigoModalidadCurso, mc.NombreModalidadCurso '
                    . 'FROM Programaciones p '
                    . 'INNER JOIN ModalidadesCursos mc ON p.CodigoModalidadCurso = mc.CodigoModalidadCurso '
                    . 'INNER JOIN Universitarios u ON p.CU = u.CU '
                    . 'WHERE p.CodigoCarrera = :carrera AND p.CodigoSede = :sede '
                    . 'AND mc.ModalidadTitulacion = 0 ORDER BY mc.NombreModalidadCurso',
                    [':carrera' => $careerCode, ':sede' => $siteCode],
                )->queryAll();
                foreach ($modalityRows as $row) {
                    $modalityOptions[(string) $row['CodigoModalidadCurso']] =
                        (string) $row['NombreModalidadCurso'];
                }
            }
            if (!is_string($selectedModality) || !array_key_exists($selectedModality, $modalityOptions)) {
                $selectedModality = '';
            }

            if ($selectedCareer !== '' && $selectedModality !== '') {
                [$careerCode, $siteCode] = explode('-', $selectedCareer, 2);
                $yearRows = Yii::$app->db->createCommand(
                    'SELECT DISTINCT RTRIM(p.GestionAcademica) AS GestionAcademica, '
                    . 'CASE WHEN LEN(p.GestionAcademica) = 4 THEN 0 ELSE SUBSTRING(p.GestionAcademica, 1, 1) END AS Semestre, '
                    . 'CASE WHEN LEN(p.GestionAcademica) = 4 THEN p.GestionAcademica '
                    . 'ELSE SUBSTRING(p.GestionAcademica, 3, 4) END AS Gestion '
                    . 'FROM Programaciones p '
                    . 'INNER JOIN Universitarios u ON p.CU = u.CU '
                    . 'WHERE p.CodigoCarrera = :carrera '
                    . 'AND p.CodigoModalidadCurso = :modalidad AND p.CodigoSede = :sede '
                    . 'ORDER BY Gestion DESC, Semestre DESC',
                    [
                        ':carrera' => $careerCode,
                        ':modalidad' => $selectedModality,
                        ':sede' => $siteCode,
                    ],
                )->queryAll();
                foreach ($yearRows as $row) {
                    $yearOptions[(string) $row['GestionAcademica']] = (string) $row['GestionAcademica'];
                }
            }
            if (!is_string($selectedYear) || !array_key_exists($selectedYear, $yearOptions)) {
                $selectedYear = '';
            }

            if ($shouldQuery && $selectedCareer !== '' && $selectedModality !== '' && $selectedYear !== '') {
                [$careerCode, $siteCode] = explode('-', $selectedCareer, 2);
                $rows = Yii::$app->db->createCommand(
                    'EXEC EST_AprobadoReprobadosAbandonosCarrera '
                    . ':carrera, :gestion, :modalidad, :sede, 1',
                    [
                        ':carrera' => $careerCode,
                        ':gestion' => $selectedYear,
                        ':modalidad' => $selectedModality,
                        ':sede' => $siteCode,
                    ],
                )->queryAll(\PDO::FETCH_NUM);
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar aprobados, reprobados y abandonos por materia.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('aprobados-materias', [
            'careerOptions' => $careerOptions,
            'modalityOptions' => $modalityOptions,
            'yearOptions' => $yearOptions,
            'selectedCareer' => $selectedCareer,
            'selectedModality' => $selectedModality,
            'selectedYear' => $selectedYear,
            'rows' => $rows,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function careerOptions(): array
    {
        $rows = Yii::$app->db->createCommand(
            "SELECT c.CodigoCarrera, s.CodigoSede, "
            . "c.NombreCortoCarrera + '(' + s.NombreSede + ')' AS Etiqueta "
            . 'FROM Carreras c '
            . 'INNER JOIN CarrerasSedes cs ON c.CodigoCarrera = cs.CodigoCarrera '
            . 'INNER JOIN Sedes s ON cs.CodigoSede = s.CodigoSede '
            . 'ORDER BY Etiqueta',
        )->queryAll();
        $options = [];
        foreach ($rows as $row) {
            $key = (string) $row['CodigoCarrera'] . '-' . (string) $row['CodigoSede'];
            $options[$key] = (string) $row['Etiqueta'];
        }
        return $options;
    }
}
