<?php

$writableDirectories = [
    __DIR__.'/storage/app/private/job-seeker-cv',
    __DIR__.'/storage/app/public',
    __DIR__.'/storage/certs',
    __DIR__.'/storage/framework/cache/data',
    __DIR__.'/storage/framework/cache/laravel-excel',
    __DIR__.'/storage/framework/sessions',
    __DIR__.'/storage/framework/views',
    __DIR__.'/storage/logs',
    __DIR__.'/bootstrap/cache',
];

foreach ($writableDirectories as $directory) {
    if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
        throw new RuntimeException("Unable to create writable directory: {$directory}");
    }
}

$publicPath = __DIR__.'/public';
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$staticFile = realpath($publicPath.$uri);

if ($uri !== '/' && $staticFile !== false && str_starts_with($staticFile, $publicPath.DIRECTORY_SEPARATOR)) {
    return false;
}

require $publicPath.'/index.php';
