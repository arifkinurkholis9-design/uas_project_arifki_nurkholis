<?php

$appRoot = dirname(__DIR__);
$storagePath = getenv('LARAVEL_STORAGE_PATH') ?: $appRoot.'/storage';

foreach ([
    'app/private',
    'framework/cache/data',
    'framework/sessions',
    'framework/views',
    'logs',
] as $directory) {
    $path = $storagePath.DIRECTORY_SEPARATOR.$directory;

    if (! is_dir($path) && ! mkdir($path, 0755, true) && ! is_dir($path)) {
        throw new RuntimeException("Unable to create Laravel storage directory: {$path}");
    }
}

$publicPath = $appRoot.'/public';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestedFile = is_string($requestPath)
    ? realpath($publicPath.'/'.ltrim(rawurldecode($requestPath), '/'))
    : false;
$publicRoot = realpath($publicPath);

if (
    $publicRoot !== false
    && $requestedFile !== false
    && str_starts_with($requestedFile, $publicRoot.DIRECTORY_SEPARATOR)
    && is_file($requestedFile)
) {
    return false;
}

require $publicPath.'/index.php';
