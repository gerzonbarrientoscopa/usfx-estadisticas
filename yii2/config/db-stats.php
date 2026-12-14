<?php

$host = getenv('SQLSERVER_ESTADISTICAS_HOST');
$username = getenv('SQLSERVER_ESTADISTICAS_USER');
$password = getenv('SQLSERVER_ESTADISTICAS_PASSWORD');

if (is_string($host) && preg_match('/[;\r\n]/', $host)) {
    throw new \yii\base\InvalidConfigException('SQLSERVER_ESTADISTICAS_HOST contains invalid characters.');
}

return [
    'class' => \yii\db\Connection::class,
    'dsn' => is_string($host) && $host !== ''
        ? 'sqlsrv:Server=' . $host . ';Database=Estadisticas;Encrypt=yes;TrustServerCertificate=no;LoginTimeout=5'
        : null,
    'username' => is_string($username) ? $username : null,
    'password' => is_string($password) ? $password : null,
    'enableSchemaCache' => YII_ENV_PROD,
    'enableQueryLogging' => false,
    'enableParamLogging' => false,
];
