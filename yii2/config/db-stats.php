<?php

$host = getenv('SQLSERVER_ESTADISTICAS_HOST');
$username = getenv('SQLSERVER_ESTADISTICAS_USER');
$password = getenv('SQLSERVER_ESTADISTICAS_PASSWORD');
$trustServerCertificate = filter_var(
    getenv('SQLSERVER_TRUST_SERVER_CERTIFICATE') ?: 'no',
    FILTER_VALIDATE_BOOLEAN,
) ? 'yes' : 'no';

if (is_string($host) && preg_match('/[;\r\n]/', $host)) {
    throw new \yii\base\InvalidConfigException('SQLSERVER_ESTADISTICAS_HOST contains invalid characters.');
}

return [
    'class' => \yii\db\Connection::class,
    'dsn' => is_string($host) && $host !== ''
        ? 'sqlsrv:Server=' . $host . ';Database=Estadisticas;Encrypt=yes;TrustServerCertificate=' . $trustServerCertificate . ';LoginTimeout=5'
        : null,
    'username' => is_string($username) ? $username : null,
    'password' => is_string($password) ? $password : null,
    'enableSchemaCache' => YII_ENV_PROD,
    'enableQueryLogging' => false,
    'enableParamLogging' => false,
];
