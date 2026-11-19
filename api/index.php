<?php
// Vercel entry point: every non-static request lands here (see vercel.json).
error_reporting(E_ALL);
ini_set('display_errors', '0');   // log, never print paths/stack traces to visitors
ini_set('log_errors', '1');

// Set working directory to project root so relative includes work seamlessly
chdir(dirname(__DIR__));
$root = dirname(__DIR__);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = ltrim(rawurldecode($uri), '/');

// Generated files and the Arab-patient section
if ($file === 'sitemap.xml') { require $root . '/sitemap.php'; exit; }
if ($file === 'robots.txt') { require $root . '/robots.php'; exit; }
if (preg_match('#^treatment-in-india(/|$)#i', $file)) { require $root . '/geo.php'; exit; }

// Internal folders are never served
if (preg_match('#^(includes|data|templates|tools|storage|api|docs)(/|$)#i', $file) || str_contains($file, '..')) {
    http_response_code(404);
    require $root . '/templates/geo-404.php';
    exit;
}

if ($file === '') {
    $file = 'index.php';
} elseif (!str_ends_with($file, '.php') && is_file($root . '/' . $file . '.php')) {
    // Extensionless URLs (/brain-tumor-surgery) — the form canonicals and the sitemap use
    $file .= '.php';
}

$target = $root . '/' . $file;

if (is_file($target) && pathinfo($target, PATHINFO_EXTENSION) === 'php') {
    require $target;
    exit;
}

// Unknown path: a real 404 instead of serving the home page under every URL
http_response_code(404);
require $root . '/templates/geo-404.php';
