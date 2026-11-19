<?php
/**
 * /sitemap.xml — existing pages plus every indexable Arab-patient page.
 * Treatment × country and city pages appear only for countries whose wave is
 * open (GEO_INDEX_WAVES), matching their robots meta tag.
 */

require_once __DIR__ . '/includes/geo-lib.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$urls = [];
$add = static function (string $path, string $lastmod, string $priority) use (&$urls): void {
    $urls[] = [abs_url($path), $lastmod, $priority];
};
$mtime = static fn(string $file): string => is_file(__DIR__ . '/' . $file) ? date('Y-m-d', filemtime(__DIR__ . '/' . $file)) : GEO_CONTENT_REVIEWED;

// Existing canvas pages
$add('/', $mtime('index.php'), '1.0');
$add('/services', $mtime('services.php'), '0.8');
$add('/gallery', $mtime('gallery.php'), '0.5');
$svcMod = max($mtime('services-data.js'), $mtime('ServicePage.php'));
foreach (geo_services() as $slug => $s) {
    if (is_file(__DIR__ . '/' . $slug . '.php')) {
        $add('/' . $slug, $svcMod, '0.8');
    }
}

// Arab-patient pages
$add(url_hub(), GEO_CONTENT_REVIEWED, '0.9');
foreach (geo_countries() as $c) {
    $add(url_country($c), GEO_CONTENT_REVIEWED, '0.9');
    if (!geo_wave_open($c)) {
        continue;
    }
    foreach (geo_treatments() as $t) {
        $add(url_ct($c, $t), GEO_CONTENT_REVIEWED, '0.7');
    }
    foreach ($c['cities'] as $slug => $city) {
        $add(url_city($c, $city + ['slug' => $slug]), GEO_CONTENT_REVIEWED, '0.6');
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $lastmod, $priority]) {
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc><lastmod>' . $lastmod . '</lastmod><priority>' . $priority . "</priority></url>\n";
}
echo "</urlset>\n";
