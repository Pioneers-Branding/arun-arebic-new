<?php
/**
 * Page shell for the server-rendered pages: <head>, site header, footer,
 * mobile action bar. Everything a crawler needs is in the first response.
 */

require_once __DIR__ . '/geo-lib.php';

const ICON_LOGO = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3c-.9 2.4-2.6 3.4-4.6 3.7C5.6 7 5 8 5 9.6c0 3.1 2.6 5.9 7 8.9 4.4-3 7-5.8 7-8.9 0-1.6-.6-2.6-2.4-2.9C14.6 6.4 12.9 5.4 12 3Z" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 11h1.5l1 2 1.5-4 1 2H15" stroke="#7ec6ff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
const ICON_WA = '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2Zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .3-3.4-.7-2.9-1.2-4.7-4.2-4.9-4.4-.1-.2-1.1-1.5-1.1-2.9 0-1.3.7-2 1-2.3.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5.2.6.8 2 .9 2.1.1.1.1.3 0 .5s-.2.4-.3.6c-.2.2-.3.4-.5.6-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.3 1.1 2.3 1.5 2.6 1.6.3.1.5.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.9-.1 1.5Z"/></svg>';
const ICON_PHONE = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5c0-.6.4-1 1-1h2.3c.5 0 .9.3 1 .8l.7 3c.1.4 0 .8-.3 1L8 10.5a12 12 0 0 0 5.5 5.5l.7-1.7c.2-.3.6-.5 1-.4l3 .7c.5.1.8.5.8 1V18c0 1-1 2-2 2A16 16 0 0 1 4 6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>';
const ICON_DOC = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h7l5 5v13H7z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 3v5h5M10 13h6M10 17h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';

/**
 * @param array $m title, description, path, robots?, image?, schema? (JSON string), nav?
 */
function geo_head(array $m): void
{
    $canonical = abs_url($m['path']);
    $image = abs_url($m['image'] ?? '/assets/og/dr-arun-saroha.jpg');
    $robots = $m['robots'] ?? 'index, follow, max-image-preview:large';
    ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($m['title']) ?></title>
<meta name="description" content="<?= e($m['description']) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="ar" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="ar_AR">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($m['title']) ?>">
<meta property="og:description" content="<?= e($m['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0c2340">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@700;800;900&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/geo.css?v=4">
<?php if (!empty($m['preload'])): ?>
<link rel="preload" as="image" href="<?= e($m['preload']) ?>" fetchpriority="high">
<?php endif; ?>
<?php if (!empty($m['schema'])): ?>
<script type="application/ld+json"><?= $m['schema'] ?></script>
<?php endif; ?>
<?php geo_analytics_head(); ?>
<script src="/video-popup.js" defer></script>
</head>
<body>
<a class="skip" href="#main">تخطَّ إلى المحتوى</a>
<header class="site-head">
  <div class="site-head__bar">
    <a class="brand" href="/" aria-label="<?= e(DOCTOR_NAME) ?> — الصفحة الرئيسية">
      <span class="brand__mark"><?= ICON_LOGO ?></span>
      <span class="brand__text"><b><?= e(DOCTOR_NAME) ?></b><span>جراحة المخ والأعصاب والعمود الفقري</span></span>
    </a>
    <nav class="nav" aria-label="القائمة الرئيسية">
      <?php foreach (geo_nav() as [$label, $href, $key]): ?>
        <a href="<?= e($href) ?>"<?= ($m['nav'] ?? '') === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="btn btn--primary btn--sm head-cta" href="#lead-form">أرسل تقاريرك</a>
    <details class="menu">
      <summary aria-label="القائمة"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/></svg></summary>
      <nav class="menu__panel" aria-label="القائمة الرئيسية للجوال">
        <?php foreach (geo_nav() as [$label, $href]): ?>
          <a href="<?= e($href) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <a href="#lead-form">أرسل تقاريرك</a>
      </nav>
    </details>
  </div>
</header>
<main id="main">
<?php
}

function geo_nav(): array
{
    return [
        ['الرئيسية', '/', 'home'],
        ['العلاجات والعمليات', '/services', 'services'],
        ['المرضى العرب', url_hub(), 'geo'],
        ['معرض الصور', '/gallery', 'gallery'],
    ];
}

/**
 * @param array $ctx optional: country, treatment, city (for the WhatsApp text)
 */
function geo_foot(array $ctx = []): void
{
    $wa = wa_link(wa_text($ctx['country'] ?? null, $ctx['treatment'] ?? null, $ctx['city'] ?? null));
    ?>
</main>
<footer class="site-foot">
  <div class="wrap">
    <div class="site-foot__grid">
      <div>
        <b><?= e(DOCTOR_NAME) ?></b>
        <p>استشاري جراحة المخ والأعصاب والعمود الفقري في <?= e(HOSPITAL_NAME) ?> (جوروجرام ودواركا)، نيودلهي — مع تنسيق كامل لرحلة المرضى القادمين من الدول العربية.</p>
        <ul>
          <li><a href="tel:<?= e(PHONE_E164) ?>"><span class="ltr"><?= e(PHONE_DISPLAY) ?></span></a></li>
          <li><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
        </ul>
      </div>
      <div>
        <b>العلاج في الهند حسب البلد</b>
        <ul class="foot-countries">
          <?php foreach (geo_countries() as $c): ?>
            <li><a href="<?= e(url_country($c)) ?>"><?= e($c['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <b>روابط</b>
        <ul>
          <li><a href="/">الصفحة الرئيسية</a></li>
          <li><a href="/services">كل العلاجات والعمليات</a></li>
          <li><a href="/spine-surgery-overview">جراحة العمود الفقري</a></li>
          <li><a href="/brain-surgery-overview">جراحة المخ والأعصاب</a></li>
          <li><a href="<?= e(url_hub()) ?>">دليل المرضى العرب</a></li>
          <li><a href="/gallery">معرض الصور</a></li>
        </ul>
      </div>
    </div>
    <div class="site-foot__legal">
      <p>المعلومات الواردة في هذا الموقع لأغراض توعوية ولا تُعد بديلاً عن الاستشارة الطبية المباشرة. المدد الزمنية المذكورة تقديرية وتُحدَّد لكل مريض بعد التقييم.</p>
      <p>© <?= date('Y') ?> <?= e(DOCTOR_NAME) ?>. جميع الحقوق محفوظة.</p>
    </div>
  </div>
</footer>
<nav class="mbar" aria-label="تواصل سريع">
  <a href="tel:<?= e(PHONE_E164) ?>" data-track="call"><?= ICON_PHONE ?>اتصل</a>
  <a href="<?= e($wa) ?>" data-track="whatsapp" style="color:#169947"><?= ICON_WA ?>واتساب</a>
  <a class="mbar__go" href="#lead-form" data-track="form_jump"><?= ICON_DOC ?>أرسل تقاريرك</a>
</nav>
<script>
/* Carries UTM / referrer into the lead form and reports contact clicks. */
(function () {
  var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];
  var stash = {};
  try { stash = JSON.parse(sessionStorage.getItem('lead_attr') || '{}'); } catch (e) {}
  var q = new URLSearchParams(location.search);
  keys.forEach(function (k) { if (q.get(k)) stash[k] = q.get(k); });
  if (!stash.landing) stash.landing = location.pathname;
  if (!stash.referrer && document.referrer && document.referrer.indexOf(location.host) === -1) stash.referrer = document.referrer;
  try { sessionStorage.setItem('lead_attr', JSON.stringify(stash)); } catch (e) {}
  document.querySelectorAll('form[data-lead]').forEach(function (f) {
    Object.keys(stash).forEach(function (k) {
      var i = f.querySelector('input[name="attr_' + k + '"]');
      if (i) i.value = stash[k];
    });
  });
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest('[data-track]');
    if (!a) return;
    var p = { event_category: 'lead', country: document.body.dataset.country || '', treatment: document.body.dataset.treatment || '' };
    if (window.gtag) gtag('event', a.dataset.track + '_click', p);
    if (window.fbq && a.dataset.track === 'whatsapp') fbq('track', 'Contact');
  });
})();
</script>
</body>
</html>
<?php
}

function geo_analytics_head(): void
{
    if (GA4_ID !== '' || GADS_ID !== '') {
        $first = GA4_ID !== '' ? GA4_ID : GADS_ID;
        echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . e($first) . '"></script>';
        echo '<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());';
        if (GA4_ID !== '') echo 'gtag("config",' . json_encode(GA4_ID) . ');';
        if (GADS_ID !== '') echo 'gtag("config",' . json_encode(GADS_ID) . ');';
        echo '</script>';
    }
    if (META_PIXEL_ID !== '') {
        echo '<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");fbq("init",' . json_encode(META_PIXEL_ID) . ');fbq("track","PageView");</script>';
    }
}

/** Opening <body> data attributes can't be set after geo_head, so pages call this right after. */
function geo_body_data(?array $c = null, ?array $t = null): void
{
    if (!$c && !$t) {
        return;
    }
    echo '<script>document.body.dataset.country=' . json_encode($c['slug'] ?? '') . ';document.body.dataset.treatment=' . json_encode($t['slug'] ?? '') . ';</script>';
}

/* ================================================================ parts */

/** @param array $crumbs list of [name, path|null] — last item is the current page */
function geo_crumbs(array $crumbs): void
{
    echo '<ol class="crumbs" aria-label="مسار التصفح">';
    foreach ($crumbs as [$name, $path]) {
        echo '<li>' . ($path ? '<a href="' . e($path) . '">' . e($name) . '</a>' : '<span aria-current="page">' . e($name) . '</span>') . '</li>';
    }
    echo '</ol>';
}

/** @param array $faqs list of [q, a] */
function geo_faq(array $faqs, string $heading = 'أسئلة شائعة'): void
{
    echo '<section class="sec sec--alt" aria-labelledby="faq-h"><div class="wrap"><h2 id="faq-h">' . e($heading) . '</h2><div class="faq">';
    foreach ($faqs as $i => [$q, $a]) {
        echo '<details' . ($i === 0 ? ' open' : '') . '><summary>' . e($q) . '</summary><div><p>' . e($a) . '</p></div></details>';
    }
    echo '</div></div></section>';
}

function geo_doctor_strip(): void
{
    ?>
  <div class="card doc">
    <img src="/assets/dr-arun-saroha.webp" alt="الدكتور أرون ساروهـا، استشاري جراحة المخ والأعصاب والعمود الفقري" width="150" height="150" loading="lazy">
    <div>
      <h3>الدكتور أرون ساروهـا</h3>
      <p>استشاري ومدير أول جراحة المخ والأعصاب والعمود الفقري في <?= e(HOSPITAL_NAME) ?> بفرعيه في جوروجرام ودواركا، بخبرة تمتد لأكثر من 25 عاماً في جراحات الدماغ والعمود الفقري والأعصاب الطرفية. وتتاح للمرضى الدوليين استشارة أولى عن بُعد قبل اتخاذ قرار السفر.</p>
      <p><a href="/">تعرّف على الدكتور أرون ساروهـا</a></p>
    </div>
  </div>
<?php
}

/**
 * @param array $h crumbs, tag, h1, lead, bg (image path), facts ([label, value] list),
 *                 wa (WhatsApp URL), variant ('overlay' | 'split'), alt (image alt for split)
 */
function geo_hero(array $h): void
{
    $split = ($h['variant'] ?? 'overlay') === 'split';
    $text = static function () use ($h): void {
        geo_crumbs($h['crumbs']);
        if (!empty($h['tag'])) {
            echo '<span class="hero__tag">' . e($h['tag']) . '</span>';
        }
        echo '<h1>' . e($h['h1']) . '</h1><p class="hero__lead">' . e($h['lead']) . '</p>';
        echo '<div class="hero__ctas"><a class="btn btn--wa" href="' . e($h['wa']) . '" data-track="whatsapp">' . ICON_WA . ' ' . e($h['cta_wa'] ?? 'استشارة عبر واتساب') . '</a>'
            . '<a class="btn btn--ghost" href="#lead-form" data-track="form_jump">' . e($h['cta_form'] ?? 'أرسل تقاريرك للمراجعة') . '</a></div>';
    };
    $facts = static function () use ($h): void {
        if (empty($h['facts'])) {
            return;
        }
        echo '<ul class="facts">';
        foreach ($h['facts'] as [$label, $value]) {
            echo '<li><b>' . e($label) . '</b><span>' . e($value) . '</span></li>';
        }
        echo '</ul>';
    };
    if ($split): ?>
<section class="hero hero--split">
  <div class="wrap">
    <div class="hero__grid">
      <div><?php $text(); ?></div>
      <figure class="hero__figure"><img src="<?= e($h['bg']) ?>" alt="<?= e($h['alt'] ?? '') ?>" width="1800" height="663" fetchpriority="high"></figure>
    </div>
    <?php $facts(); ?>
  </div>
</section>
<?php else: ?>
<section class="hero">
  <?php if (!empty($h['bg'])): ?>
    <div class="hero__bg"><img src="<?= e($h['bg']) ?>" alt="" width="1800" height="663" fetchpriority="high"></div>
  <?php endif; ?>
  <div class="wrap">
    <?php $text(); $facts(); ?>
  </div>
</section>
<?php endif;
}

/** Wraps a section body with alternating background by its position on the page. */
function geo_section(int $i, string $id, callable $body): void
{
    echo '<section class="sec' . ($i % 2 ? ' sec--alt' : '') . '"' . ($id ? ' aria-labelledby="' . e($id) . '"' : '') . '>';
    $body();
    echo '</section>';
}

/** Treatment links for a country, grouped spine / brain. */
function geo_treatment_tiles(array $c, ?string $exclude = null): void
{
    foreach (['spine' => 'جراحة العمود الفقري', 'brain' => 'جراحة المخ والأعصاب'] as $cat => $label) {
        echo '<h3 class="group-h">' . e($label) . '</h3><ul class="tiles">';
        foreach (geo_treatments($cat) as $slug => $tt) {
            if ($slug === $exclude) {
                continue;
            }
            echo '<li><a href="' . e(url_ct($c, $tt)) . '">' . e($tt['name']) . '<small>الإقامة في الهند: ' . e($tt['stay']) . '</small></a></li>';
        }
        echo '</ul>';
    }
}

/** Up to $n countries for "other countries" links: same region first, then wave 1. */
function geo_related_countries(array $c, int $n = 8): array
{
    $out = [];
    foreach (geo_countries() as $slug => $cc) {
        if ($slug !== $c['slug'] && $cc['region'] === $c['region']) {
            $out[$slug] = $cc;
        }
    }
    foreach (geo_countries() as $slug => $cc) {
        if (count($out) >= $n) {
            break;
        }
        if ($slug !== $c['slug'] && $cc['wave'] === 1 && !isset($out[$slug])) {
            $out[$slug] = $cc;
        }
    }
    return array_slice($out, 0, $n, true);
}

function geo_cta_band(?array $c = null, ?array $t = null, ?array $city = null): void
{
    ?>
<section class="cta-band">
  <div class="wrap">
    <h2>ابدأ بإرسال تقاريرك اليوم</h2>
    <p>تُراجع حالتك ويُرد عليك بخطة واضحة قبل أن تتخذ قرار السفر.</p>
    <div class="hero__ctas">
      <a class="btn btn--wa" href="<?= e(wa_link(wa_text($c, $t, $city))) ?>" data-track="whatsapp"><?= ICON_WA ?> تواصل عبر واتساب</a>
      <a class="btn btn--ghost" href="#lead-form">املأ نموذج الاستشارة</a>
    </div>
  </div>
</section>
<?php
}
