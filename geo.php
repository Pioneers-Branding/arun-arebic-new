<?php
/**
 * Front controller for the Arab-patient pages.
 *
 *   /treatment-in-india                         hub
 *   /treatment-in-india/{country}               country hub
 *   /treatment-in-india/{country}/{treatment}   treatment × country
 *   /treatment-in-india/{country}/{city}        city
 *
 * Reached through .htaccess (Apache) or api/index.php (Vercel).
 */

require_once __DIR__ . '/includes/geo-lead-form.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = rawurldecode(parse_url($uri, PHP_URL_PATH) ?: '/');
$query = parse_url($uri, PHP_URL_QUERY);

// One URL per page: no trailing slash, lower case.
$clean = strtolower(rtrim($path, '/'));
if ($clean !== $path) {
    header('Location: ' . $clean . ($query ? '?' . $query : ''), true, 301);
    exit;
}

$rest = substr($path, strlen(GEO_BASE));
if ($rest === false || ($rest !== '' && $rest[0] !== '/')) {
    geo_not_found();
}
$seg = array_values(array_filter(explode('/', $rest), 'strlen'));

if (count($seg) === 0) {
    require __DIR__ . '/templates/geo-hub.php';
    exit;
}

$c = geo_country($seg[0]);
if ($c === null || count($seg) > 2) {
    geo_not_found();
}

if (count($seg) === 1) {
    require __DIR__ . '/templates/geo-country.php';
    exit;
}

if ($t = geo_treatment($seg[1])) {
    require __DIR__ . '/templates/geo-treatment.php';
    exit;
}

if ($city = geo_city($c, $seg[1])) {
    require __DIR__ . '/templates/geo-city.php';
    exit;
}

geo_not_found();

function geo_not_found(): never
{
    http_response_code(404);
    require __DIR__ . '/templates/geo-404.php';
    exit;
}
