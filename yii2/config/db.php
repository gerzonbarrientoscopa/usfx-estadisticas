<?php

require_once dirname(__DIR__) . '/components/Environment.php';
\app\components\Environment::load();

$host = \app\components\Environment::get('SQLSERVER_ACADEMICA_HOST');
$username = \app\components\Environment::get('SQLSERVER_ACADEMICA_USER');
$password = \app\components\Environment::get('SQLSERVER_ACADEMICA_PASSWORD');
$trustServerCertificate = filter_var(
    \app\components\Environment::get('SQLSERVER_TRUST_SERVER_CERTIFICATE') ?: 'no',
    FILTER_VALIDATE_BOOLEAN,
) ? 'yes' : 'no';

if (is_string($host) && preg_match('/[;\r\n]/', $host)) {
    throw new \yii\base\InvalidConfigException('SQLSERVER_ACADEMICA_HOST contains invalid characters.');
}

return [
    'class' => \yii\db\Connection::class,
    'dsn' => is_string($host) && $host !== ''
        ? 'sqlsrv:Server=' . $host . ';Database=Academica;Encrypt=yes;TrustServerCertificate=' . $trustServerCertificate . ';LoginTimeout=5'
        : null,
    'username' => is_string($username) ? $username : null,
    'password' => is_string($password) ? $password : null,
    'enableSchemaCache' => YII_ENV_PROD,
    'enableLogging' => false,
    'enableProfiling' => false,
];
