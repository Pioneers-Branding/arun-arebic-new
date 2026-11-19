<?php
// Local preview that behaves like Vercel: static files first, everything else
// through api/index.php.
//
//   php -S localhost:8000 tools/dev-router.php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = dirname(__DIR__) . $path;
if ($path !== '/' && is_file($file) && pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
    return false;
}
require dirname(__DIR__) . '/api/index.php';
