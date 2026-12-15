<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';
require __DIR__ . '/../components/Environment.php';
require __DIR__ . '/../components/LegacySsoRequest.php';

use app\components\LegacySsoRequest;
use app\components\Environment;
use app\components\CourseReportFileExporter;
use app\components\PortalNavigation;
use app\components\ReportCsvExporter;
use app\controllers\AdmissionsController;
use app\controllers\CourseReportsController;
use app\controllers\EnrollmentController;
use app\controllers\GraduationController;
use app\controllers\MercosurController;
use app\controllers\ProgrammingController;
use app\controllers\ReportsController;
use app\controllers\SiteController;

\Yii::setAlias('@app', dirname(__DIR__));

$checks = [
    'loads dotenv values into PHP superglobals without changing process environment' => static function (): bool {
        $directory = sys_get_temp_dir() . '/yii2-dotenv-test-' . bin2hex(random_bytes(6));
        if (!mkdir($directory, 0700)) {
            return false;
        }

        $key = 'YII2_DOTENV_TEST_VALUE_' . bin2hex(random_bytes(4));
        $previousEnv = $_ENV[$key] ?? null;
        $previousServer = $_SERVER[$key] ?? null;
        $envFile = $directory . '/.env';
        try {
            if (file_put_contents($envFile, $key . "=loaded-from-file\n") === false) {
                return false;
            }
            Environment::loadFromDirectory($directory);

            return Environment::get($key) === 'loaded-from-file'
                && getenv($key) === false;
        } finally {
            if ($previousEnv === null) {
                unset($_ENV[$key]);
            } else {
                $_ENV[$key] = $previousEnv;
            }
            if ($previousServer === null) {
                unset($_SERVER[$key]);
            } else {
                $_SERVER[$key] = $previousServer;
            }
            @unlink($envFile);
            @rmdir($directory);
        }
    },
    'matches the eight legacy navigation groups and their 24 destinations' => static function (): bool {
        $expected = [
            'inicio' => ['Enlaces'],
            'matriculas' => [
                'Carrera',
                'Por Departamentos',
                'Por Provincias',
                'Por Tipo Colegio',
                'Matriculados Titulados',
            ],
            'programacion' => ['Historico Programaciones', 'Hist. Programaciones Facultad'],
            'calificacion' => [
                'Apr. Rep. Aban. Doc. Materia',
                'Repitentes por Materia',
                'Promedios',
            ],
            'nuevos' => ['Facultad', 'Carrera'],
            'admision' => ['Matriculados'],
            'titulados' => ['Egresados - Titulados', 'Por Modalidad de Egreso', 'Seguimiento'],
            'mercosur' => [
                'Eficacia',
                'Relacion Docente/estudiante',
                'Rel. Nuevos y Titulados',
                'Rel. Docentes T.C y Titulados',
                'Apr. Rep. Aban. Materia',
                'Mat. Departamentos',
                'Mat. Fiscal Particular',
            ],
        ];
        $sections = PortalNavigation::sections();
        if (array_keys($sections) !== array_keys($expected)) {
            return false;
        }

        $controllers = [
            'site' => SiteController::class,
            'enrollment' => EnrollmentController::class,
            'reports' => ReportsController::class,
            'programming' => ProgrammingController::class,
            'course-reports' => CourseReportsController::class,
            'admissions' => AdmissionsController::class,
            'graduation' => GraduationController::class,
            'mercosur' => MercosurController::class,
        ];
        $views = [
            'site/links' => 'site/links',
            'enrollment/regulares-carrera-sexo' => 'enrollment/regulares-carrera-sexo',
            'reports/matriculados-por-departamentos' => 'reports/matriculados-por-departamentos',
            'enrollment/por-provincias' => 'enrollment/por-provincias',
            'enrollment/fiscal-particular' => 'enrollment/fiscal-particular',
            'enrollment/matriculados-titulados' => 'enrollment/matriculados-titulados',
            'programming/historico' => 'programming/historico',
            'programming/matriciales' => 'programming/matriciales',
            'course-reports/aprobados-reprobados' => 'course-reports/aprobados-reprobados',
            'course-reports/repitentes' => 'course-reports/repitentes',
            'course-reports/promedios' => 'course-reports/promedios',
            'reports/nuevos-facultad' => 'reports/nuevos-facultad',
            'admissions/nuevos' => 'reports/nuevos',
            'admissions/postulantes' => 'reports/postulantes',
            'graduation/egresados-titulados' => 'reports/egresados-titulados',
            'graduation/titulados-por-modalidad' => 'reports/titulados-por-modalidad',
            'graduation/seguimiento-titulados' => 'reports/seguimiento-titulados',
            'mercosur/eficacia' => 'mercosur/eficacia',
            'mercosur/relacion-docente-estudiante' => 'mercosur/relacion-docente-estudiante',
            'mercosur/relacion-nuevos-titulados' => 'mercosur/relacion-nuevos-titulados',
            'mercosur/docentes-tiempo-completo' => 'mercosur/docentes-tiempo-completo',
            'mercosur/aprobados-materias' => 'mercosur/aprobados-materias',
        ];

        $destinationCount = 0;
        foreach ($expected as $sectionId => $labels) {
            $items = $sections[$sectionId]['items'] ?? [];
            if (array_column($items, 'label') !== $labels) {
                return false;
            }
            $destinationCount += count($items);
            foreach ($items as $item) {
                $route = $item['path'];
                [$controllerId, $actionId] = explode('/', $route, 2);
                $actionName = 'action' . str_replace('-', '', ucwords($actionId, '-'));
                $viewPath = dirname(__DIR__) . '/views/' . ($views[$route] ?? '') . '.php';
                if (!isset($controllers[$controllerId])
                    || !method_exists($controllers[$controllerId], $actionName)
                    || !is_file($viewPath)
                ) {
                    return false;
                }
            }
        }

        return $destinationCount === 24;
    },
    'preserves every legacy link label and destination including HTTP' => static function (): bool {
        return PortalNavigation::legacyLinks() === [
            ['label' => 'Administración Central', 'url' => 'http://usfx.info'],
            ['label' => 'Vicerrectorado', 'url' => 'http://vicerrectorado.usfx.info'],
            [
                'label' => 'Departamento de Planificación Académica',
                'url' => 'http://200.87.9.35/academica',
            ],
            ['label' => 'Departamento de Títulos', 'url' => 'http://200.87.9.35/pagtitulos'],
            ['label' => 'Departamento de Servicios Académicos', 'url' => 'http://www.usfx.info/dsa/'],
            ['label' => 'Instituto Nacional de Cancerología', 'url' => 'http://www.usfx.info/cancerologia/'],
            [
                'label' => 'Extensión Universitaria',
                'url' => 'http://www.usfx.info/extension/index.html',
            ],
            ['label' => 'Hospital Universitario', 'url' => 'http://hospitaluni.net'],
            [
                'label' => 'PSCU-Proyecto Sucre Ciudad Universitaria',
                'url' => 'http://www.pscu.edu.bo/',
            ],
        ];
    },
    'resolves shared report routes to the selected menu section' => static function (): bool {
        return PortalNavigation::resolveSection('reports/matriculados-por-departamentos') === 'matriculas'
            && PortalNavigation::resolveSection(
                'reports/matriculados-por-departamentos',
                'mercosur',
            ) === 'mercosur'
            && PortalNavigation::resolveSection('site/index', 'invalid') === 'inicio';
    },
    'accepts each supported legacy level' => static function (): bool {
        foreach ([3032, 4056, 5080, 6104] as $value) {
            if (!LegacySsoRequest::hasValidLevel((string) $value)) {
                return false;
            }
        }
        return true;
    },
    'rejects malformed or unsupported levels' => static function (): bool {
        foreach (['3033', '0', '99999999', '-3032', ['3032'], ''] as $value) {
            if (LegacySsoRequest::hasValidLevel($value)) {
                return false;
            }
        }
        return true;
    },
    'accepts timestamps up to 60 seconds old' => static function (): bool {
        return LegacySsoRequest::hasFreshTimestamp('1000', 1060);
    },
    'rejects timestamps older than 60 seconds' => static function (): bool {
        return !LegacySsoRequest::hasFreshTimestamp('1000', 1061);
    },
    'accepts a timestamp across midnight' => static function (): bool {
        return LegacySsoRequest::hasFreshTimestamp('86380', 20);
    },
    'rejects future timestamps and invalid ranges' => static function (): bool {
        return !LegacySsoRequest::hasFreshTimestamp('1061', 1000)
            && !LegacySsoRequest::hasFreshTimestamp('86400', 1)
            && !LegacySsoRequest::hasFreshTimestamp(['1000'], 1001);
    },
    'protects CSV spreadsheet formulas and omits unmapped fields' => static function (): bool {
        $csv = ReportCsvExporter::build(
            [[
                'NombreMateria' => '=HYPERLINK("https://example.invalid")',
                'Repetidas' => -4,
                'IdPersona' => 'dato-interno',
            ]],
            [
                ['Asignatura', 'NombreMateria'],
                ['Alumnos que repiten', 'Repetidas'],
            ],
        );

        return str_contains($csv, "'=HYPERLINK")
            && str_contains($csv, '-4')
            && !str_contains($csv, 'dato-interno');
    },
    'generates PDF and Excel files without treating cell text as formulas' => static function (): bool {
        $columns = [
            ['Asignatura', 'NombreMateria'],
            ['Cantidad', 'Repetidas'],
        ];
        $rows = [[
            'NombreMateria' => '=1+1',
            'Repetidas' => 5,
        ]];
        $metadata = [
            'Carrera' => 'Ingeniería',
            'Gestión académica' => '1/2026',
            'Modalidad' => 'Semestral',
        ];
        $pdf = CourseReportFileExporter::buildPdf('Reporte de prueba', $metadata, $columns, $rows);
        $xlsx = CourseReportFileExporter::buildXlsx('Reporte de prueba', $metadata, $columns, $rows);
        $temporaryFile = tempnam(sys_get_temp_dir(), 'course-report-xlsx-');
        if ($temporaryFile === false) {
            return false;
        }

        try {
            if (!str_starts_with($pdf, '%PDF-') || file_put_contents($temporaryFile, $xlsx) === false) {
                return false;
            }
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($temporaryFile);
            $cell = $spreadsheet->getActiveSheet()->getCell('B8');
            $safeText = $cell->getDataType() === \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                && $cell->getValue() === '=1+1';
            $spreadsheet->disconnectWorksheets();
            return str_starts_with($xlsx, "PK\x03\x04") && $safeText;
        } finally {
            @unlink($temporaryFile);
        }
    },
    'provides dependent course filters and visible export buttons' => static function (): bool {
        $filters = file_get_contents(__DIR__ . '/../views/course-reports/_filters.php');
        $script = file_get_contents(__DIR__ . '/../web/js/course-report-filters.js');
        if (!is_string($filters) || !is_string($script)) {
            return false;
        }

        return str_contains($filters, 'data-course-report-filter')
            && str_contains($filters, "'value' => 'pdf'")
            && str_contains($filters, "'value' => 'xlsx'")
            && str_contains($script, 'gestionacademica')
            && str_contains($script, 'codigomodalidadcurso')
            && str_contains($script, 'requestSubmit');
    },
    'submits admissions filters to their own routes and loads dependent options' => static function (): bool {
        $newStudentsView = file_get_contents(__DIR__ . '/../views/reports/nuevos.php');
        $admissionsView = file_get_contents(__DIR__ . '/../views/reports/postulantes.php');
        $script = file_get_contents(__DIR__ . '/../web/js/admissions-filters.js');
        if (!is_string($newStudentsView) || !is_string($admissionsView) || !is_string($script)) {
            return false;
        }

        return str_contains($newStudentsView, '/admissions/nuevos')
            && str_contains($newStudentsView, "'data-admissions-filter' => 'career'")
            && str_contains($newStudentsView, "'data-admissions-filter' => 'year'")
            && str_contains($admissionsView, '/admissions/postulantes')
            && str_contains($admissionsView, "'data-admissions-filter' => 'year'")
            && str_contains($admissionsView, "'data-admissions-filter' => 'type'")
            && str_contains($script, "control.dataset.admissionsFilter === 'career'")
            && str_contains($script, "control.dataset.admissionsFilter === 'year'")
            && str_contains($script, 'requestSubmit');
    },
    'renders all ten new-student counts and their totals' => static function (): bool {
        $controller = file_get_contents(__DIR__ . '/../controllers/AdmissionsController.php');
        $view = file_get_contents(__DIR__ . '/../views/reports/nuevos.php');
        if (!is_string($controller) || !is_string($view)) {
            return false;
        }

        return str_contains($controller, 'GROUP BY ma.NombreModalidadAdmision ORDER BY ma.NombreModalidadAdmision')
            && str_contains($controller, 'COUNT(*) Total')
            && str_contains($controller, 'for ($index = 1; $index <= 10; $index++)')
            && str_contains($view, 'for ($index = 1; $index <= 10; $index++)')
            && str_contains($view, 'foreach ($totals as $total)');
    },
    'resolves all graduation actions to their existing report views' => static function (): bool {
        $controller = file_get_contents(__DIR__ . '/../controllers/GraduationController.php');
        if (!is_string($controller)) {
            return false;
        }

        foreach (['titulados-por-modalidad', 'egresados-titulados', 'seguimiento-titulados'] as $view) {
            if (!is_file(__DIR__ . '/../views/reports/' . $view . '.php')
                || !str_contains($controller, "'@app/views/reports/" . $view . "'")
            ) {
                return false;
            }
        }
        return true;
    },
    'shows abbreviated modality headers and red codes in the legend' => static function (): bool {
        $view = file_get_contents(__DIR__ . '/../views/reports/titulados-por-modalidad.php');
        $styles = file_get_contents(__DIR__ . '/../web/css/portal.css');
        if (!is_string($view) || !is_string($styles)) {
            return false;
        }

        return str_contains($view, '<legend>Descripción Modalidad</legend>')
            && str_contains($view, 'class="portal-legend-code"')
            && str_contains($view, 'Html::encode($header)')
            && str_contains($styles, '.portal-legend-code')
            && str_contains($styles, 'color: red;');
    },
    'builds Seguimiento without the missing carrera-name SQL function' => static function (): bool {
        $controller = (new \ReflectionClass(GraduationController::class))
            ->newInstanceWithoutConstructor();
        $queryBuilder = new \ReflectionMethod(GraduationController::class, 'seguimientoTituladosSql');
        $queryBuilder->setAccessible(true);
        $sql = $queryBuilder->invoke($controller);

        return !str_contains($sql, 'dbo.obtenernombrecarrera')
            && substr_count($sql, 'INNER JOIN Carreras c ON c.CodigoCarrera = u.CodigoCarrera') === 2
            && substr_count($sql, 'INNER JOIN Sedes s ON s.CodigoSede = u.CodigoSede') === 2
            && substr_count($sql, "c.NombreCarrera + '(' + s.NombreSede + ')' AS NombreCarrera") === 2;
    },
    'preserves the legacy grouped headers and five-gestiones note' => static function (): bool {
        $docenteEstudiante = file_get_contents(
            __DIR__ . '/../views/mercosur/relacion-docente-estudiante.php',
        );
        $nuevosTitulados = file_get_contents(
            __DIR__ . '/../views/mercosur/relacion-nuevos-titulados.php',
        );

        return str_contains($docenteEstudiante, 'rowspan="2">Docente / Estudiante')
            && str_contains($docenteEstudiante, 'colspan="<?= count($years) ?>">Gestión')
            && str_contains($docenteEstudiante, 'Nota: Se toma las 5 gestiones Anteriores')
            && str_contains($nuevosTitulados, 'rowspan="2">Carrera')
            && str_contains($nuevosTitulados, 'rowspan="2">Tipo')
            && str_contains($nuevosTitulados, 'colspan="<?= count($years) ?>">Gestión');
    },
    'loads Mercosur course filters in sequence and submits the report action' => static function (): bool {
        $view = file_get_contents(__DIR__ . '/../views/mercosur/aprobados-materias.php');
        $script = file_get_contents(__DIR__ . '/../web/js/mercosur-course-filters.js');
        $controller = file_get_contents(__DIR__ . '/../controllers/MercosurController.php');

        return str_contains($view, 'data-mercosur-course-filters')
            && str_contains($view, 'data-mercosur-course-filter\' => \'career')
            && str_contains($view, 'data-mercosur-course-filter\' => \'modality')
            && str_contains($view, "'name' => 'accion'")
            && str_contains($view, "'value' => 'Procesar Datos'")
            && str_contains($script, 'codigoModalidadCurso')
            && str_contains($script, 'gestionAcademica')
            && str_contains($controller, 'INNER JOIN Universitarios u ON p.CU = u.CU')
            && str_contains($controller, '$shouldQuery && $selectedCareer !==')
            && str_contains($controller, 'EST_AprobadoReprobadosAbandonosCarrera');
    },
    'uses the full available width for report content' => static function (): bool {
        $styles = file_get_contents(__DIR__ . '/../web/css/portal.css');

        return str_contains($styles, '#pagewidth')
            && str_contains($styles, 'width: 100%;')
            && str_contains($styles, 'max-width: none;')
            && str_contains($styles, '.portal-content')
            && !str_contains($styles, 'max-width: 820px')
            && !str_contains($styles, 'min(980px, calc(100% - 24px))');
    },
    'protects reports with an authenticated valid session' => static function (): bool {
        foreach ([
            ReportsController::class,
            AdmissionsController::class,
            GraduationController::class,
            MercosurController::class,
            EnrollmentController::class,
            CourseReportsController::class,
            ProgrammingController::class,
        ] as $controllerClass) {
            $controller = (new \ReflectionClass($controllerClass))->newInstanceWithoutConstructor();
            $rules = $controller->behaviors()['portalAccess']['rules'];
            if (count($rules) !== 1
                || ($rules[0]['roles'] ?? null) !== ['@']
                || !is_callable($rules[0]['matchCallback'] ?? null)
            ) {
                return false;
            }
        }
        return true;
    },
    'exposes only the explicit institutional login routes' => static function (): bool {
        $controller = (new \ReflectionClass(SiteController::class))
            ->newInstanceWithoutConstructor();
        $rules = $controller->behaviors()['portalAccess']['rules'];

        return count($rules) === 2
            && ($rules[0]['actions'] ?? null) === ['login', 'auth-callback', 'error'];
    },
    'instantiates database connections with valid Yii2 properties and logging disabled' => static function (): bool {
        foreach ([__DIR__ . '/../config/db.php', __DIR__ . '/../config/db-stats.php'] as $configPath) {
            $connection = \Yii::createObject(require $configPath);
            if (!$connection instanceof \yii\db\Connection
                || $connection->enableLogging !== false
                || $connection->enableProfiling !== false
            ) {
                return false;
            }
        }
        return true;
    },
];

$failed = [];
foreach ($checks as $description => $check) {
    if (!$check()) {
        $failed[] = $description;
        fwrite(STDERR, "FALLÓ: {$description}\n");
        continue;
    }
    fwrite(STDOUT, "OK: {$description}\n");
}

if ($failed !== []) {
    exit(1);
}

fwrite(STDOUT, count($checks) . " comprobaciones de seguridad superadas.\n");
