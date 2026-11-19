<?php
/**
 * Data access, URL building and small formatting helpers for the
 * server-rendered Arab-patient pages.
 */

require_once __DIR__ . '/geo-config.php';

const GEO_BASE = '/treatment-in-india';

/* ============================================================== output */

function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function geo_origin(): string
{
    if (SITE_URL !== '') {
        return SITE_URL;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}

function abs_url(string $path): string
{
    return geo_origin() . $path;
}

/* ===================================================== page variation */
// Deterministic choices keyed by the page (same page → same result on every
// build), so neighbouring pages differ in order, emphasis and examples while
// each page stays stable over time.

function geo_hash(string $key): int
{
    return (int) sprintf('%u', crc32($key));
}

function geo_pick(string $key, array $options)
{
    $options = array_values($options);
    return $options[geo_hash($key) % count($options)];
}

/** $n items of $list in a page-specific order; items in $keep always included first. */
function geo_subset(string $key, array $list, int $n, array $keep = []): array
{
    $rest = array_values(array_diff($list, $keep));
    usort($rest, fn($a, $b) => geo_hash($key . '|' . $a) <=> geo_hash($key . '|' . $b));
    return array_slice(array_merge($keep, $rest), 0, $n);
}

/** Hero images available for rotation (one per treatment, WebP). */
function geo_hero_pool(): array
{
    $out = [];
    foreach (geo_treatments() as $t) {
        $out[$t['hero']] = true;
    }
    return array_keys($out);
}

/** Treatment family — drives travel-home advice. */
function geo_treatment_family(string $slug): string
{
    $map = [
        'cranial' => ['brain-tumor-surgery', 'brain-aneurysm-treatment', 'skull-base-surgery', 'microvascular-decompression',
                      'hydrocephalus-treatment', 'head-injury', 'stroke-management', 'brain-surgery-overview'],
        'implant' => ['spinal-fusion-surgery', 'scoliosis-treatment', 'cervical-spine-surgery', 'disc-replacement-surgery',
                      'atlantoaxial-dislocation', 'spinal-stenosis-surgery', 'degenerative-disc-disease', 'spinal-tuberculosis',
                      'spine-surgery-overview', 'minimally-invasive-spine-surgery'],
        'nerve'   => ['brachial-plexus-surgery', 'nerve-grafting-surgery', 'complex-nerve-surgery'],
    ];
    foreach ($map as $family => $slugs) {
        if (in_array($slug, $slugs, true)) {
            return $family;
        }
    }
    return 'light'; // endoscopic, herniated disc, back pain, headache
}

/** short | long | connecting — the country's best route to Delhi. */
function geo_flight_class(array $c): string
{
    $ns = geo_nonstop($c);
    if (!$ns) {
        return 'connecting';
    }
    return min(array_map(fn($r) => (float) $r['hours'], $ns)) <= 4 ? 'short' : 'long';
}

/** Keyword-first title; the brand suffix is dropped when the whole would be truncated in results. */
function geo_title(string $main, string $brand = ' | د. أرون ساروهـا', int $max = 68): string
{
    return mb_strlen($main . $brand) <= $max ? $main . $brand : $main;
}

/* ================================================================ data */

function geo_root(): string
{
    return dirname(__DIR__);
}

function geo_countries(): array
{
    static $all = null;
    if ($all === null) {
        $all = [];
        $facts = is_file(geo_root() . '/data/country-facts.php') ? require geo_root() . '/data/country-facts.php' : [];
        foreach (require geo_root() . '/data/countries.php' as $slug => $c) {
            $c['slug'] = $slug;
            $c['facts'] = $facts[$slug] ?? [];
            $all[$slug] = $c;
        }
    }
    return $all;
}

function geo_country(string $slug): ?array
{
    return geo_countries()[$slug] ?? null;
}

function geo_city(array $country, string $slug): ?array
{
    $city = $country['cities'][$slug] ?? null;
    if ($city === null) {
        return null;
    }
    $city['slug'] = $slug;
    return $city;
}

function geo_services(): array
{
    static $all = null;
    if ($all === null) {
        $all = [];
        foreach (json_decode(file_get_contents(geo_root() . '/data/services.json'), true) as $s) {
            $all[$s['slug']] = $s;
        }
    }
    return $all;
}

/** Treatment = travel profile + the service copy from services-data.js. */
function geo_treatment(string $slug): ?array
{
    static $travel = null;
    $travel ??= require geo_root() . '/data/treatment-travel.php';
    $svc = geo_services()[$slug] ?? null;
    $t = $travel[$slug] ?? null;
    if ($svc === null || $t === null) {
        return null;
    }
    $fallbackHero = $svc['cat'] === 'spine' ? '/assets/hero-spine-surgery-overview.webp' : '/assets/hero-brain-surgery-overview.webp';
    $og = is_file(geo_root() . '/assets/og/' . $slug . '.jpg') ? '/assets/og/' . $slug . '.jpg' : '/assets/og/dr-arun-saroha.jpg';
    return $t + [
        'slug' => $slug,
        'cat' => $svc['cat'],
        'svc' => $svc,
        'hero' => $svc['heroBg'] ?: $fallbackHero,
        'og' => $og,
    ];
}

/** All treatments, spine first, each group in services-data.js order. */
function geo_treatments(?string $cat = null): array
{
    $out = [];
    foreach (['spine', 'brain'] as $group) {
        if ($cat !== null && $cat !== $group) {
            continue;
        }
        foreach (geo_services() as $slug => $s) {
            if ($s['cat'] === $group && ($t = geo_treatment($slug))) {
                $out[$slug] = $t;
            }
        }
    }
    return $out;
}

const GEO_REGIONS = [
    'gulf'    => 'دول الخليج واليمن',
    'levant'  => 'العراق وبلاد الشام',
    'nile'    => 'وادي النيل والقرن الأفريقي',
    'maghreb' => 'المغرب العربي',
];

/* ================================================================ urls */

// Flat root URLs, one PHP file per page in the project root (same pattern as
// the service pages). Files are written by tools/build-pages.php.
//   /treatment-in-india                         hub
//   /treatment-in-india-{country}               country
//   /treatment-in-india-{country}-{location}    city / province
//   /{treatment}-{country}                      treatment × country
function url_hub(): string { return GEO_BASE; }
function url_country(array $c): string { return GEO_BASE . '-' . $c['slug']; }
function url_ct(array $c, array $t): string { return '/' . $t['slug'] . '-' . $c['slug']; }
function url_city(array $c, array $city): string { return GEO_BASE . '-' . $c['slug'] . '-' . $city['slug']; }
function url_service(string $slug): string { return '/' . $slug; }

/* ============================================================ indexing */

/** Treatment × country and city pages are indexable only in open waves. */
function geo_wave_open(array $c): bool
{
    return in_array((int) $c['wave'], GEO_INDEX_WAVES, true);
}

/* ========================================================= country text */

/** Hours India (UTC+5:30) is ahead of the given offset, as an Arabic phrase with the ب prefix. */
function geo_ahead_phrase(float $utc): string
{
    $diff = 5.5 - $utc;
    $map = [
        '1.5' => 'بساعة ونصف', '2.5' => 'بساعتين ونصف', '3.5' => 'بثلاث ساعات ونصف',
        '4.5' => 'بأربع ساعات ونصف', '5.5' => 'بخمس ساعات ونصف',
    ];
    return $map[(string) $diff] ?? ('بـ' . $diff . ' ساعات');
}

function geo_time_sentence(array $c): string
{
    $s = 'يسبق توقيت الهند توقيت ' . $c['name'] . ' ' . geo_ahead_phrase($c['utc']);
    if (isset($c['summer_utc'])) {
        $s .= '، و' . geo_ahead_phrase($c['summer_utc']) . ' في التوقيت الصيفي';
    }
    // worked example: noon in Delhi
    $local = 12 - (5.5 - $c['utc']);
    $h = (int) floor($local);
    $m = ($local - $h) * 60;
    $ampm = $h < 12 ? 'صباحاً' : ($h === 12 ? 'ظهراً' : 'مساءً');
    $h12 = $h > 12 ? $h - 12 : $h;
    $s .= '؛ فالساعة 12 ظهراً في دلهي تقابل ' . $h12 . ($m ? ':' . str_pad((string) $m, 2, '0', STR_PAD_LEFT) : '') . ' ' . $ampm;
    $s .= ' في ' . geo_capital_name($c) . '.';
    return $s;
}

/** Capital (first city) name, or the country name for city-states. */
function geo_capital_name(array $c): string
{
    $first = reset($c['cities']);
    return $first ? $first['name'] : $c['name'];
}

/* -------- visa (from data/country-facts.php) -------- */

function geo_visa_summary(array $c): string
{
    $f = $c['facts'];
    if (!empty($f['visa_summary'])) {
        return $f['visa_summary'];
    }
    $evisa = $f['evisa'] ?? 'unknown';
    if ($evisa === 'yes') {
        return 'التأشيرة الطبية الإلكترونية (e-Medical Visa) متاحة لحاملي جواز السفر ' . $c['adj'] . '، وتُقدَّم عبر الإنترنت';
    }
    if ($evisa === 'no') {
        return 'تُطلب التأشيرة الطبية (Medical Visa) من البعثة الهندية، إذ لا تشمل التأشيرة الإلكترونية حالياً حاملي جواز السفر ' . $c['adj'];
    }
    return 'يتحدد مسار التأشيرة الطبية حسب جواز السفر، ونوضحه لك قبل التقديم';
}

/** Two-to-four word label for the hero facts strip. */
function geo_visa_label(array $c): string
{
    $f = $c['facts'];
    if (!empty($f['visa_label'])) {
        return $f['visa_label'];
    }
    return match ($f['evisa'] ?? 'unknown') {
        'yes' => 'تأشيرة طبية إلكترونية',
        'no' => 'تأشيرة طبية عبر البعثة الهندية',
        default => 'حسب جواز السفر',
    };
}

function geo_visa_paragraphs(array $c): array
{
    $f = $c['facts'];
    $evisa = $f['evisa'] ?? 'unknown';
    $p = [];
    if ($evisa === 'yes') {
        $p[] = 'يمكن لحاملي جواز السفر ' . $c['adj'] . ' التقدم للتأشيرة الطبية الإلكترونية (e-Medical Visa) عبر البوابة الرسمية للحكومة الهندية دون مراجعة السفارة، ويمكن لمرافقَين اثنين على الأكثر التقدم لتأشيرة المرافق الطبي الإلكترونية (e-Medical Attendant Visa).';
        $p[] = 'يُشترط إرفاق خطاب من المستشفى في الهند، ونوفّره بعد مراجعة تقاريرك وتأكيد خطة العلاج. ويجب تقديم الطلب قبل موعد الوصول بأربعة أيام على الأقل، ويُفضّل التقديم مبكراً.';
    } elseif ($evisa === 'no') {
        $p[] = 'لا تشمل التأشيرة الإلكترونية الهندية حاملي جواز السفر ' . $c['adj'] . ' حالياً، لذلك يُقدَّم طلب التأشيرة الطبية (Medical Visa) عبر ' . geo_mission_phrase($c) . ' أو مركز التأشيرات المعتمد لديها، ويحصل المرافقون من العائلة على تأشيرة مرافق طبي (Medical Attendant Visa).';
        $p[] = 'يُرفق بالطلب عادةً التقارير الطبية وخطاب قبول من المستشفى في الهند؛ نوفّر الخطاب وملخص الحالة بعد مراجعة تقاريرك، ونوضح لك المستندات المطلوبة قبل موعد التقديم.';
    } elseif (empty($f['visa_notes'])) {
        $p[] = 'يتحدد نوع التأشيرة الطبية حسب جواز سفرك. تواصل معنا وسنوضح لك المسار الصحيح ونوفّر خطاب المستشفى اللازم للطلب.';
    }
    if (!empty($f['visa_notes'])) {
        $p[] = $f['visa_notes'];
    }
    if ($evisa === 'unknown') {
        $p[] = 'وفي الحالتين نوفّر خطاب المستشفى وملخص الحالة الطبية المطلوبين للطلب.';
    }
    $p[] = 'تتغير قواعد التأشيرات من وقت لآخر، لذا تحقق دائماً من البوابة الرسمية indianvisaonline.gov.in أو من البعثة الهندية قبل التقديم.';
    return $p;
}

/* -------- Indian missions -------- */

function geo_mission_phrase(array $c): string
{
    $m = $c['facts']['missions'] ?? [];
    if (!empty($m['apply_at'])) {
        return $m['apply_at'];
    }
    if (!empty($m['embassy'])) {
        $s = 'سفارة الهند في ' . $m['embassy'];
        if (!empty($m['consulates'])) {
            $s .= ' أو القنصلية العامة في ' . implode(' أو ', $m['consulates']);
        }
        return $s;
    }
    return 'البعثة الهندية المختصة';
}

function geo_missions_sentence(array $c): string
{
    $m = $c['facts']['missions'] ?? [];
    if (!empty($m['text'])) {
        return $m['text'];
    }
    if (empty($m['embassy'])) {
        return '';
    }
    $s = 'تمثّل الهندَ في ' . $c['name'] . ' سفارتُها في ' . $m['embassy'];
    if (!empty($m['consulates'])) {
        $s .= '، إضافة إلى ' . (count($m['consulates']) > 1 ? 'قنصليات عامة في ' : 'قنصلية عامة في ') . implode(' و', $m['consulates']);
    }
    $s .= '.';
    if (!empty($m['note'])) {
        $s .= ' ' . $m['note'];
    }
    return $s;
}

/* -------- flights -------- */

/** Non-stop routes to Delhi; each: airport, city, airlines[], hours. */
function geo_nonstop(array $c): array
{
    return $c['facts']['flights']['nonstop'] ?? [];
}

function geo_hubs(array $c): array
{
    return $c['facts']['flights']['via_hubs'] ?? [];
}

function geo_hours_phrase(float $h): string
{
    $whole = (int) floor($h);
    $half = ($h - $whole) >= 0.25 && ($h - $whole) < 0.75;
    if ($h - $whole >= 0.75) {
        $whole++;
    }
    $words = [2 => 'ساعتين', 3 => 'ثلاث ساعات', 4 => 'أربع ساعات', 5 => 'خمس ساعات', 6 => 'ست ساعات', 7 => 'سبع ساعات', 8 => 'ثماني ساعات'];
    $w = $words[$whole] ?? ($whole . ' ساعات');
    return 'نحو ' . $w . ($half ? ' ونصف' : '');
}

function geo_flight_summary(array $c): string
{
    $ns = geo_nonstop($c);
    if ($ns) {
        $cities = array_unique(array_map(fn($r) => $r['city_ar'] ?? $r['city'], $ns));
        $min = min(array_map(fn($r) => (float) ($r['hours'] ?? 0), $ns));
        return 'رحلات مباشرة إلى دلهي من ' . implode(' و', $cities) . ($min ? '، مدتها ' . geo_hours_phrase($min) : '');
    }
    $hubs = geo_hubs($c);
    return 'رحلات بتوقف واحد غالباً' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '');
}

/** Non-stop route departing from a given IATA code, if any. */
function geo_route_from(array $c, ?string $iata): ?array
{
    if (!$iata) {
        return null;
    }
    foreach (geo_nonstop($c) as $r) {
        if (strtoupper($r['airport']) === strtoupper($iata)) {
            return $r;
        }
    }
    return null;
}

/* ======================================================= lead / contact */

function wa_link(string $text = ''): string
{
    return 'https://wa.me/' . WHATSAPP_NUMBER . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function wa_text(?array $c = null, ?array $t = null, ?array $city = null): string
{
    $s = 'مرحباً، ';
    if ($city && $c) {
        $s .= 'أنا من ' . $city['name'] . '، ' . $c['name'] . '. ';
    } elseif ($c) {
        $s .= 'أنا من ' . $c['name'] . '. ';
    }
    $s .= $t ? 'أرغب في استشارة بخصوص ' . $t['name'] . ' مع الدكتور أرون ساروهـا.' : 'أرغب في استشارة مع الدكتور أرون ساروهـا.';
    return $s;
}

/* ============================================================== schema */

function schema_physician(): array
{
    return [
        '@type' => 'Physician',
        '@id' => abs_url('/#physician'),
        'name' => 'الدكتور أرون ساروهـا',
        'alternateName' => DOCTOR_NAME_EN,
        'medicalSpecialty' => 'Neurologic',
        'url' => abs_url('/'),
        'telephone' => PHONE_E164,
        'email' => CONTACT_EMAIL,
        'sameAs' => [
            'https://spineandbrainindia.com/',
            'https://www.facebook.com/spineandbrainindia',
            'https://www.instagram.com/spineandbrainindia/',
            'https://www.youtube.com/channel/UCbz9yM8ctTflvFKerm_klAg',
            'https://in.linkedin.com/in/arunsaroha',
        ],
        'worksFor' => ['@type' => 'Hospital', 'name' => HOSPITAL_NAME_EN],
        'address' => [
            ['@type' => 'PostalAddress', 'streetAddress' => 'Sushant Lok 1, Sector 43', 'addressLocality' => 'Gurugram', 'postalCode' => '122001', 'addressCountry' => 'IN'],
            ['@type' => 'PostalAddress', 'streetAddress' => 'Sector 10, Dwarka', 'addressLocality' => 'New Delhi', 'postalCode' => '110075', 'addressCountry' => 'IN'],
        ],
    ];
}

/** @param array $crumbs list of [name, path] */
function schema_breadcrumbs(array $crumbs): array
{
    $items = [];
    foreach ($crumbs as $i => [$name, $path]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url($path)];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

/** @param array $faqs list of [q, a] */
function schema_faq(array $faqs): array
{
    return [
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs),
    ];
}

function schema_graph(array $nodes): string
{
    return json_encode(['@context' => 'https://schema.org', '@graph' => array_values($nodes)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
}
