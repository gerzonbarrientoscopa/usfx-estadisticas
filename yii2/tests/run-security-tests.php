<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';
require __DIR__ . '/../components/LegacySsoRequest.php';

use app\components\LegacySsoRequest;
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
