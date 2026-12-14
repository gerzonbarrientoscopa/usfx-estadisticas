<?php

declare(strict_types=1);

namespace app\controllers;

use Throwable;
use Yii;
use yii\web\HttpException;

final class ProgrammingController extends PortalController
{
    public function actionHistorico(): string
    {
        try {
            $careerOptions = $this->careerOptions();
            $selectedCareer = Yii::$app->request->post('codigocarrera', '');
            if (!is_string($selectedCareer) || !array_key_exists($selectedCareer, $careerOptions)) {
                $selectedCareer = '';
            }

            $annualized = [];
            $semesterized = [];
            if ($selectedCareer !== '') {
                $params = [':carrera' => $selectedCareer];
                $annualized = Yii::$app->dbStats->createCommand(
                    'SELECT * FROM CantidadProgramadosAnualizado '
                    . 'WHERE CodigoCarrera = :carrera ORDER BY Curso, SiglaMateria',
                    $params,
                )->queryAll();
                $semesterized = Yii::$app->dbStats->createCommand(
                    'SELECT * FROM CantidadProgramadosSemestralizado '
                    . 'WHERE CodigoCarrera = :carrera ORDER BY Curso, SiglaMateria',
                    $params,
                )->queryAll();
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el historial de programaciones.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        return $this->render('historico', [
            'careerOptions' => $careerOptions,
            'selectedCareer' => $selectedCareer,
            'annualized' => $annualized,
            'semesterized' => $semesterized,
        ]);
    }

    public function actionMatriciales(): string
    {
        $selectedFaculty = Yii::$app->request->post('codigofacultad', '');
        $selectedModality = Yii::$app->request->post('modalidad', '');
        $selectedSemester = Yii::$app->request->post('semestre', '');
        $selectedSubject = Yii::$app->request->post('siglamateria', '');

        try {
            $facultyModes = $this->facultyModes();
            $facultyOptions = [];
            foreach ($facultyModes as $facultyCode => $modes) {
                $facultyOptions[$facultyCode] = $modes['_name'];
                unset($facultyModes[$facultyCode]['_name']);
            }
            if (!is_string($selectedFaculty) || !array_key_exists($selectedFaculty, $facultyOptions)) {
                $selectedFaculty = '';
            }

            $modalityOptions = $selectedFaculty !== ''
                ? ($facultyModes[$selectedFaculty] ?? [])
                : [];
            if (!is_string($selectedModality)
                || !array_key_exists($selectedModality, $modalityOptions)
            ) {
                $selectedModality = '';
            }
            if (!is_string($selectedSemester) || !in_array($selectedSemester, ['1', '2'], true)) {
                $selectedSemester = '';
            }

            $table = match ($selectedModality) {
                'NA' => 'CantidadProgramadosAnualizado',
                'NS' => 'CantidadProgramadosSemestralizado',
                default => null,
            };
            $scope = $this->careerScope();
            $subjectOptions = [];
            if ($table !== null && $selectedFaculty !== '') {
                $subjectRows = Yii::$app->dbStats->createCommand(
                    'SELECT DISTINCT pr.SiglaMateria, pr.NombreMateria '
                    . "FROM {$table} pr "
                    . 'INNER JOIN Academica.dbo.Carreras c ON pr.CodigoCarrera = c.CodigoCarrera '
                    . $scope['join']
                    . 'WHERE c.CodigoFacultad = :facultad ' . $scope['where']
                    . 'ORDER BY pr.SiglaMateria, pr.NombreMateria',
                    [':facultad' => $selectedFaculty] + $scope['params'],
                )->queryAll();
                foreach ($subjectRows as $row) {
                    $subjectOptions[(string) $row['SiglaMateria']] =
                        (string) $row['SiglaMateria'] . ' — ' . (string) $row['NombreMateria'];
                }
            }
            if (!is_string($selectedSubject) || !array_key_exists($selectedSubject, $subjectOptions)) {
                $selectedSubject = '';
            }

            $headers = [];
            $rows = [];
            $totals = [];
            if ($table !== null && $selectedFaculty !== '' && $selectedSemester !== '' && $selectedSubject !== '') {
                $rawRows = Yii::$app->dbStats->createCommand(
                    'SELECT c.NombreCortoCarrera AS NombreCarrera, pr.* '
                    . "FROM {$table} pr "
                    . 'INNER JOIN Academica.dbo.Carreras c ON pr.CodigoCarrera = c.CodigoCarrera '
                    . $scope['join']
                    . 'WHERE c.CodigoFacultad = :facultad AND pr.SiglaMateria = :sigla '
                    . $scope['where'] . ' '
                    . 'ORDER BY pr.SiglaMateria, pr.NombreMateria',
                    [':facultad' => $selectedFaculty, ':sigla' => $selectedSubject] + $scope['params'],
                )->queryAll();
                if ($rawRows !== []) {
                    $allHeaders = array_keys($rawRows[0]);
                    $visibleHeaders = array_values(array_filter(
                        $allHeaders,
                        static function (string|int $header) use ($selectedSemester): bool {
                            $name = (string) $header;
                            $lower = strtolower($name);
                            if (in_array($lower, [
                                'nombrecarrera',
                                'nombremateria',
                                'siglamateria',
                                'numeroplanestudios',
                            ], true)) {
                                return true;
                            }
                            return strlen($name) === 4
                                || (strlen($name) === 6 && str_starts_with($name, $selectedSemester));
                        },
                    ));
                    $headers = array_map('strval', $visibleHeaders);
                    $periodIndexes = [];
                    foreach ($visibleHeaders as $index => $header) {
                        $name = (string) $header;
                        if (!in_array(strtolower($name), [
                            'nombrecarrera',
                            'nombremateria',
                            'siglamateria',
                            'numeroplanestudios',
                        ], true)) {
                            $periodIndexes[] = $index;
                            $totals[$index] = 0.0;
                        }
                    }

                    foreach ($rawRows as $rawRow) {
                        $values = [];
                        $sum = 0.0;
                        foreach ($visibleHeaders as $index => $header) {
                            $value = $rawRow[$header] ?? '';
                            $values[] = $value;
                            if (in_array($index, $periodIndexes, true) && is_numeric($value)) {
                                $sum += (float) $value;
                                $totals[$index] += (float) $value;
                            }
                        }
                        if ($sum !== 0.0) {
                            $rows[] = $values;
                        }
                    }
                }
            }
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar el historial matricial.', __METHOD__);
            throw new HttpException(503, 'El informe no está disponible temporalmente.', 0, $exception);
        }

        $totalRow = [];
        foreach ($headers as $index => $_header) {
            $totalRow[] = array_key_exists($index, $totals) ? $totals[$index] : '';
        }

        return $this->render('matriciales', [
            'facultyOptions' => $facultyOptions,
            'modalityOptions' => $modalityOptions,
            'subjectOptions' => $subjectOptions,
            'selectedFaculty' => $selectedFaculty,
            'selectedModality' => $selectedModality,
            'selectedSemester' => $selectedSemester,
            'selectedSubject' => $selectedSubject,
            'headers' => $headers,
            'rows' => $rows,
            'totalRow' => $totalRow,
        ]);
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function facultyModes(): array
    {
        $userCode = Yii::$app->user->identity->getUserCode();
        if ($userCode === '') {
            return [];
        }
        $scopeSql = 'INNER JOIN Academica.dbo.ConfiguracionesUsuariosCarreras cu '
            . 'ON c.CodigoCarrera = cu.CodigoCarrera ';
        $params = [':usuario' => $userCode];
        $rows = Yii::$app->db->createCommand(
            "SELECT DISTINCT f.CodigoFacultad, f.NombreFacultad, "
            . "CASE WHEN p.CodigoSistema = 'A' THEN 'NA' WHEN p.CodigoSistema = 'S' THEN 'NS' ELSE '' END AS CodigoModalidadCurso, "
            . "CASE WHEN p.CodigoSistema = 'A' THEN 'Carreras anualizadas' "
            . "WHEN p.CodigoSistema = 'S' THEN 'Carreras semestralizadas' ELSE '' END AS NombreSistema "
            . 'FROM Carreras c ' . $scopeSql
            . 'INNER JOIN Facultades f ON f.CodigoFacultad = c.CodigoFacultad '
            . 'INNER JOIN PlanesEstudios p ON p.CodigoCarrera = c.CodigoCarrera '
            . "WHERE p.CodigoEstadoPlanEstudios = 'V' "
            . 'AND cu.CodigoUsuario = :usuario '
            . 'ORDER BY f.NombreFacultad, CodigoModalidadCurso',
            $params,
        )->queryAll();

        $result = [];
        foreach ($rows as $row) {
            $facultyCode = (string) $row['CodigoFacultad'];
            $result[$facultyCode]['_name'] = (string) $row['NombreFacultad'];
            $mode = (string) $row['CodigoModalidadCurso'];
            if (in_array($mode, ['NA', 'NS'], true)) {
                $result[$facultyCode][$mode] = (string) $row['NombreSistema'];
            }
        }
        return $result;
    }

    /**
     * @return array{join: string, where: string, params: array<string, string>}
     */
    private function careerScope(): array
    {
        $userCode = Yii::$app->user->identity->getUserCode();
        if ($userCode === '') {
            return [
                'join' => 'INNER JOIN Academica.dbo.ConfiguracionesUsuariosCarreras cu '
                    . 'ON c.CodigoCarrera = cu.CodigoCarrera ',
                'where' => 'AND 1 = 0 ',
                'params' => [],
            ];
        }

        return [
            'join' => 'INNER JOIN Academica.dbo.ConfiguracionesUsuariosCarreras cu '
                . 'ON c.CodigoCarrera = cu.CodigoCarrera ',
            'where' => 'AND cu.CodigoUsuario = :usuario ',
            'params' => [':usuario' => $userCode],
        ];
    }

    /**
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
