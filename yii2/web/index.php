<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../components/Environment.php';
\app\components\Environment::load();

$environment = \app\components\Environment::get('APP_ENV') ?: 'prod';
defined('YII_DEBUG') or define('YII_DEBUG', $environment === 'dev');
defined('YII_ENV') or define('YII_ENV', $environment);

$forceHttps = \app\components\Environment::get('FORCE_HTTPS');
$forceHttps = $forceHttps === null
    ? $environment === 'prod'
    : filter_var($forceHttps, FILTER_VALIDATE_BOOLEAN);
$forwardedProto = \app\components\Environment::get('TRUST_PROXY') === '1'
    ? strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))
    : '';
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || $forwardedProto === 'https';

if ($forceHttps && !$isHttps) {
    $host = trim((string) (\app\components\Environment::get('CANONICAL_HOST') ?: ''));
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $validHost = preg_match(
        '/\A(?:[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?|\[[0-9a-f:]+\])(?::[0-9]{1,5})?\z/i',
        $host,
    );
    if (!$validHost || $uri === '' || $uri[0] !== '/' || str_starts_with($uri, '//') || preg_match('/[\r\n]/', $uri)) {
        http_response_code(400);
        exit;
    }
    header('Location: https://' . $host . $uri, true, 308);
    exit;
}

require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';
$app = new yii\web\Application($config);
$app->response->on(yii\web\Response::EVENT_BEFORE_SEND, static function ($event): void {
    $forwardedProto = \app\components\Environment::get('TRUST_PROXY') === '1'
        ? strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))
        : '';
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || $forwardedProto === 'https';

    if (YII_ENV_PROD && $https) {
        $event->sender->headers->set('Strict-Transport-Security', 'max-age=31536000');
    }
});

$app->run();
