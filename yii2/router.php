<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$webRoot = realpath(__DIR__ . '/web');
$candidate = is_string($path) && $webRoot !== false
    ? realpath($webRoot . DIRECTORY_SEPARATOR . ltrim($path, '/'))
    : false;
$staticExtensions = ['css', 'gif', 'ico', 'jpeg', 'jpg', 'js', 'png', 'svg', 'webp', 'woff2'];

if (
    is_string($path)
    && $path !== '/'
    && $candidate !== false
    && $webRoot !== false
    && str_starts_with($candidate, $webRoot . DIRECTORY_SEPARATOR)
    && in_array(strtolower(pathinfo($candidate, PATHINFO_EXTENSION)), $staticExtensions, true)
) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $webRoot . '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require $webRoot . '/index.php';
