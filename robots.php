<?php
/** /robots.txt — generated so the Sitemap line always carries the live origin. */

require_once __DIR__ . '/includes/geo-lib.php';

header('Content-Type: text/plain; charset=utf-8');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /lead\n";
echo "Disallow: /api/\n";
echo "Disallow: /storage/\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /templates/\n";
echo "\n";
echo 'Sitemap: ' . abs_url('/sitemap.xml') . "\n";
