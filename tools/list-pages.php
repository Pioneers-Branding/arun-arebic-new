<?php
/**
 * Writes docs/page-list.csv — every Arab-patient page with its live URL,
 * type, title and whether it is indexable. The pages themselves are not
 * files: geo.php builds each one from data/*.php on request, so this list is
 * the place to see them all.
 *
 *   php tools/list-pages.php
 */

require dirname(__DIR__) . '/includes/geo-lib.php';

$rows = [['type', 'country', 'page', 'url', 'h1', 'indexable']];
$rows[] = ['hub', '', '', abs_url(url_hub()), 'العلاج في الهند للمرضى العرب', 'yes'];
foreach (geo_countries() as $c) {
    $rows[] = ['country', $c['en'], '', abs_url(url_country($c)), 'العلاج في الهند للمرضى من ' . $c['name'], 'yes'];
    $idx = geo_wave_open($c) ? 'yes' : 'no (wave ' . $c['wave'] . ')';
    foreach ($c['cities'] as $slug => $city) {
        $rows[] = ['location', $c['en'], $slug, abs_url(url_city($c, $city + ['slug' => $slug])), 'العلاج في الهند للمرضى من ' . $city['name'], $idx];
    }
    foreach (geo_treatments() as $t) {
        $rows[] = ['treatment', $c['en'], $t['slug'], abs_url(url_ct($c, $t)), $t['name'] . ' في الهند للمرضى من ' . $c['name'], $idx];
    }
}

$out = dirname(__DIR__) . '/docs/page-list.csv';
$fh = fopen($out, 'w');
fwrite($fh, "\xEF\xBB\xBF"); // BOM so Excel shows Arabic correctly
foreach ($rows as $r) {
    fputcsv($fh, $r, ',', '"', '\\');
}
fclose($fh);

$types = array_count_values(array_column(array_slice($rows, 1), 0));
printf("docs/page-list.csv — %d pages (%s)\n", count($rows) - 1, implode(', ', array_map(fn($k, $v) => "$v $k", array_keys($types), $types)));
