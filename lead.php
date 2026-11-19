<?php
/**
 * POST /lead — receives the consultation form from every server-rendered page.
 *
 * Delivery (configure in includes/geo-config.php or environment variables):
 *   LEAD_WEBHOOK_URL   JSON POST to a CRM / Google Apps Script / Pabbly / Zapier
 *   LEAD_MAIL_ENABLED  PHP mail() to LEAD_MAIL_TO
 *   LEAD_LOG_FILE      CSV append, when the directory is writable
 * If none succeeds the lead is written to the PHP error log (visible in the
 * Vercel / hosting logs) so it is never silently dropped.
 */

require_once __DIR__ . '/includes/geo-lib.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: /', true, 303);
    exit;
}

$in = static fn(string $k, int $max = 300): string => mb_substr(trim(str_replace(["\r", "\0"], '', (string) ($_POST[$k] ?? ''))), 0, $max);

$back = $in('page', 300);
// Local paths only; "//host" would be an open redirect.
if (!preg_match('#^/(?!/)[a-z0-9/_.-]*$#i', $back) || str_contains($back, '..')) {
    $back = '/';
}

// Spam traps: hidden field filled, or form submitted faster than a person can.
// Bots get the normal thank-you page so they learn nothing.
$ts = (int) ($_POST['ts'] ?? 0);
if ($in('website') !== '' || ($ts > 0 && time() - $ts < 3)) {
    header('Location: /thank-you', true, 303);
    exit;
}

$name = $in('name', 120);
$phone = $in('phone', 30);
if ($name === '' || strlen(preg_replace('/\D+/', '', $phone)) < 7) {
    header('Location: ' . $back . '?lead_error=1#lead-form', true, 303);
    exit;
}

$countrySlug = $in('country', 40);
$country = geo_country($countrySlug);
$treatmentSlug = $in('treatment', 60);
$treatment = $treatmentSlug !== '' ? geo_treatment($treatmentSlug) : null;
$email = $in('email', 160);
$via = $in('contact_via', 10);

$attr = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'landing', 'referrer'] as $k) {
    $v = $in('attr_' . $k, 300);
    if ($v !== '') {
        $attr[$k] = $v;
    }
}

$lead = [
    'received_at' => gmdate('c'),
    'name' => $name,
    'phone' => $phone,
    'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '',
    'contact_via' => in_array($via, ['whatsapp', 'call', 'email'], true) ? $via : 'whatsapp',
    'country' => $country ? $country['slug'] : ($countrySlug === 'other' ? 'other' : ''),
    'country_name' => $country['en'] ?? '',
    'city' => $in('city', 80),
    'treatment' => $treatment ? $treatment['slug'] : '',
    'treatment_name' => $treatment['name'] ?? '',
    'message' => $in('message', 2000),
    'page' => $back,
    'page_url' => abs_url($back),
    'attribution' => $attr,
    'user_agent' => mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
];

$delivered = [];

/* ------------------------------------------------------------- webhook */
if (LEAD_WEBHOOK_URL !== '') {
    $body = json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $ok = false;
    if (function_exists('curl_init')) {
        $ch = curl_init(LEAD_WEBHOOK_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 8,
        ]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $ok = $code >= 200 && $code < 400;
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json\r\n", 'content' => $body, 'timeout' => 8, 'ignore_errors' => true]]);
        $res = @file_get_contents(LEAD_WEBHOOK_URL, false, $ctx);
        $status = function_exists('http_get_last_response_headers') ? (http_get_last_response_headers()[0] ?? '') : '';
        $ok = $res !== false && ($status === '' || preg_match('#\s[23]\d\d\s#', $status));
    }
    if ($ok) {
        $delivered[] = 'webhook';
    }
}

/* --------------------------------------------------------------- email */
if (LEAD_MAIL_ENABLED) {
    $subject = 'طلب استشارة جديد — ' . ($country['name'] ?? 'غير محدد') . ' — ' . ($treatment['name'] ?? 'تقييم عام');
    $lines = [
        'الاسم: ' . $lead['name'],
        'الهاتف: ' . $lead['phone'],
        'البريد: ' . ($lead['email'] ?: '—'),
        'التواصل المفضل: ' . $lead['contact_via'],
        'الدولة: ' . ($country['name'] ?? $lead['country']),
        'المدينة: ' . ($lead['city'] ?: '—'),
        'العلاج: ' . ($lead['treatment_name'] ?: '—'),
        'الرسالة: ' . ($lead['message'] ?: '—'),
        '',
        'الصفحة: ' . $lead['page_url'],
    ];
    foreach ($attr as $k => $v) {
        $lines[] = $k . ': ' . $v;
    }
    $headers = implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . LEAD_MAIL_FROM,
        $lead['email'] ? 'Reply-To: ' . $lead['email'] : 'X-No-Reply: 1',
    ]);
    if (@mail(LEAD_MAIL_TO, '=?UTF-8?B?' . base64_encode($subject) . '?=', implode("\n", $lines), $headers)) {
        $delivered[] = 'email';
    }
}

/* ----------------------------------------------------------------- csv */
$dir = dirname(LEAD_LOG_FILE);
if ((is_dir($dir) || @mkdir($dir, 0750, true)) && is_writable($dir)) {
    $new = !is_file(LEAD_LOG_FILE);
    if ($fh = @fopen(LEAD_LOG_FILE, 'a')) {
        if ($new) {
            fwrite($fh, "\xEF\xBB\xBF"); // BOM so Excel opens Arabic correctly
            fputcsv($fh, ['received_at', 'name', 'phone', 'email', 'contact_via', 'country', 'city', 'treatment', 'message', 'page_url', 'attribution'], ',', '"', '\\');
        }
        fputcsv($fh, [$lead['received_at'], $lead['name'], $lead['phone'], $lead['email'], $lead['contact_via'], $lead['country'], $lead['city'], $lead['treatment'], $lead['message'], $lead['page_url'], json_encode($attr, JSON_UNESCAPED_UNICODE)], ',', '"', '\\');
        fclose($fh);
        $delivered[] = 'csv';
    }
}

if (!$delivered) {
    error_log('[LEAD-UNDELIVERED] ' . json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

$q = http_build_query(array_filter(['c' => $lead['country'], 't' => $lead['treatment']]));
header('Location: /thank-you' . ($q ? '?' . $q : ''), true, 303);
exit;
