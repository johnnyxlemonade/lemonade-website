<?php

declare(strict_types=1);

$public = dirname(__DIR__) . '/public';
$path = rawurldecode(explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
$file = realpath($public . $path);
if ($file && str_starts_with($file, $public . '/') && is_file($file)
    && !str_contains($path, '/.') && !str_ends_with($file, '.php')) {
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $public . '/index.php';
