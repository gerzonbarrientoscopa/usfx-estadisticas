<?php

require_once __DIR__ . '/../components/Environment.php';
\app\components\Environment::load();

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$statsDb = require __DIR__ . '/db-stats.php';
$cookieValidationKey = \app\components\Environment::get('SESSION_SECRET');

if (!is_string($cookieValidationKey) || strlen($cookieValidationKey) < 32) {
    throw new \yii\base\InvalidConfigException('SESSION_SECRET must contain at least 32 characters.');
}

$cookieSecureValue = \app\components\Environment::get('COOKIE_SECURE');
$cookieSecure = $cookieSecureValue === null
    ? YII_ENV_PROD
    : filter_var($cookieSecureValue, FILTER_VALIDATE_BOOLEAN);

return [
    'id' => 'estadisticas-portal',
    'basePath' => dirname(__DIR__),
    'language' => 'es',
    'sourceLanguage' => 'es',
    'timeZone' => \app\components\Environment::get('APP_TIMEZONE') ?: date_default_timezone_get(),
    'homeUrl' => '/',
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => $cookieValidationKey,
            'enableCsrfValidation' => true,
            'enableCookieValidation' => true,
        ],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'mutex' => [
            'class' => \yii\mutex\FileMutex::class,
        ],
        'session' => [
            'class' => \yii\web\Session::class,
            'name' => 'USFXESTADISTICAS',
            'useStrictMode' => true,
            'useCookies' => true,
            'cookieParams' => [
                'httpOnly' => true,
                'secure' => $cookieSecure,
                'sameSite' => \yii\web\Cookie::SAME_SITE_LAX,
                'path' => '/',
            ],
            'timeout' => 1800,
        ],
        'user' => [
            'identityClass' => \app\models\User::class,
            'enableAutoLogin' => false,
            'loginUrl' => ['/site/login'],
            'identityCookie' => [
                'name' => '_identity_estadisticas',
                'httpOnly' => true,
                'secure' => $cookieSecure,
                'sameSite' => \yii\web\Cookie::SAME_SITE_LAX,
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                    'logVars' => [],
                ],
            ],
        ],
        'db' => $db,
        'dbStats' => $statsDb,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'validar.php' => 'site/auth-callback',
                'validar/validar.php' => 'site/auth-callback',
                'TituladosCarreras.php' => 'reports/titulados-carreras',
                'matriculadospordepartamentos.php' => 'reports/matriculados-por-departamentos',
                'NuevosFacultad.php' => 'reports/nuevos-facultad',
                'NuevosGestionCarreras.php' => 'reports/nuevos-por-carrera',
                'Nuevos.php' => 'admissions/nuevos',
                'PostulantesProcedenciaColegio.php' => 'admissions/postulantes',
                'tituladosModalidad.php' => 'graduation/titulados-por-modalidad',
                'egresadosTituladosGestion.php' => 'graduation/egresados-titulados',
                'seguimientoTitulados.php' => 'graduation/seguimiento-titulados',
                'eficacia.php' => 'mercosur/eficacia',
                'relaciondocenteestudiante.php' => 'mercosur/relacion-docente-estudiante',
                'relacionnuevostitulados.php' => 'mercosur/relacion-nuevos-titulados',
                'relaciondocentetctitulados.php' => 'mercosur/docentes-tiempo-completo',
                'AprRepAbanMateriaCarrera.php' => 'mercosur/aprobados-materias',
                'matriculadosfiscalparticular.php' => 'enrollment/fiscal-particular',
                'matriculadosporprovincias.php' => 'enrollment/por-provincias',
                'matriculadostitulados.php' => 'enrollment/matriculados-titulados',
                'RegularesGestionCarrerasSexo.php' => 'enrollment/regulares-carrera-sexo',
                'Apr_Rep_Aban.php' => 'course-reports/aprobados-reprobados',
                'Repitentes.php' => 'course-reports/repitentes',
                'promedios.php' => 'course-reports/promedios',
                'HistoricoProg.php' => 'programming/historico',
                'matriciales.php' => 'programming/matriciales',
                'enlaces.php' => 'site/links',
                'login' => 'site/login',
                'logout' => 'site/logout',
            ],
        ],
    ],
    'params' => $params,
];
