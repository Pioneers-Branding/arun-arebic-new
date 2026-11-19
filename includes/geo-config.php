<?php
/**
 * Settings for the server-rendered Arab-patient pages
 * (/treatment-in-india/...), the lead handler, sitemap and robots.
 *
 * Every value can be overridden with an environment variable of the same
 * name (Vercel → Project → Settings → Environment Variables), so secrets such
 * as the webhook URL never need to live in the repository.
 */

if (defined('GEO_CONFIG_LOADED')) {
    return;
}
define('GEO_CONFIG_LOADED', true);

function geo_env(string $name, $default = '')
{
    $v = getenv($name);
    return ($v === false || $v === '') ? $default : $v;
}

/* ------------------------------------------------------------------ site */

// Production origin with no trailing slash, in punycode (ASCII) form.
// xn------8yereac8dsaecth9swb6bxagcgf7a.com = البروفيسور-د-أرون-ساروها.com
// Used for canonicals, hreflang, Open Graph and the sitemap, so preview or
// staging hosts always point search engines at the live domain. For local
// testing set SITE_URL=http://localhost:8000 (env) to keep links local.
define('SITE_URL', rtrim(geo_env('SITE_URL', 'https://xn------8yereac8dsaecth9swb6bxagcgf7a.com'), '/'));

define('SITE_NAME', 'د. أرون ساروهـا — جراحة المخ والأعصاب والعمود الفقري');
define('DOCTOR_NAME', 'د. أرون ساروهـا');
define('DOCTOR_NAME_EN', 'Dr. Arun Saroha');
define('HOSPITAL_NAME', 'مستشفى ماكس');
define('HOSPITAL_NAME_EN', 'Max Super Speciality Hospital');

/* --------------------------------------------------------------- contact */

define('PHONE_E164', '+917860000705');
define('PHONE_DISPLAY', '+91 78600 00705');
define('WHATSAPP_NUMBER', '917860000705');
define('CONTACT_EMAIL', 'drarunsaroha@gmail.com');

/* ------------------------------------------------------- indexing waves */

// Treatment × country and city pages are indexable only for countries whose
// `wave` is listed here. Country hubs are always indexable. Pages outside
// these waves render normally (usable as ad landing pages) but carry
// `noindex, follow` and stay out of the sitemap. All three waves were opened
// on 2026-11-19 at the clinic's request; set '1' to fall back to wave 1 only
// if Search Console shows many pages "Crawled – currently not indexed".
define('GEO_INDEX_WAVES', array_map('intval', array_filter(explode(',', geo_env('GEO_INDEX_WAVES', '1,2,3')))));

// Date shown as "last reviewed" and used as sitemap lastmod for generated pages.
// Update it whenever the medical or travel data is reviewed.
define('GEO_CONTENT_REVIEWED', '2026-11-19');

/* ---------------------------------------------------------------- leads */

// Delivery channels — any combination may be active.
define('LEAD_MAIL_ENABLED', geo_env('LEAD_MAIL_ENABLED', '0') === '1');
define('LEAD_MAIL_TO', geo_env('LEAD_MAIL_TO', CONTACT_EMAIL));
define('LEAD_MAIL_FROM', geo_env('LEAD_MAIL_FROM', 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost')));

// POSTs the lead as JSON (CRM, Google Apps Script, Pabbly, Zapier, GoHighLevel …).
define('LEAD_WEBHOOK_URL', geo_env('LEAD_WEBHOOK_URL', ''));

// Appends each lead to a CSV file when the directory is writable. Vercel's
// filesystem is read-only, so there the webhook or email must be used.
define('LEAD_LOG_FILE', geo_env('LEAD_LOG_FILE', dirname(__DIR__) . '/storage/leads.csv'));

/* ------------------------------------------------------------ analytics */

define('GA4_ID', geo_env('GA4_ID', ''));                 // G-XXXXXXX
define('GADS_ID', geo_env('GADS_ID', ''));               // AW-XXXXXXX
define('GADS_LEAD_LABEL', geo_env('GADS_LEAD_LABEL', '')); // conversion label
define('META_PIXEL_ID', geo_env('META_PIXEL_ID', ''));
