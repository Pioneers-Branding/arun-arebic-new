<?php
/**
 * /thank-you — shown after a lead is submitted. Not indexed.
 * Fires the conversion events (GA4 generate_lead, Google Ads, Meta Lead).
 */

require_once __DIR__ . '/includes/geo-layout.php';

$c = geo_country((string) ($_GET['c'] ?? ''));
$t = geo_treatment((string) ($_GET['t'] ?? ''));

$waText = 'مرحباً، أرسلت للتو طلب استشارة عبر الموقع' . ($t ? ' بخصوص ' . $t['name'] : '') . ($c ? ' من ' . $c['name'] : '') . '، وأود إرسال التقارير والأشعة.';

geo_head([
    'title' => 'تم استلام طلبك | ' . DOCTOR_NAME,
    'description' => 'تم استلام طلب الاستشارة.',
    'path' => '/thank-you',
    'robots' => 'noindex, nofollow',
]);
?>
<section class="sec" style="padding-top:64px">
  <div class="wrap" style="max-width:760px">
    <span class="sec__kicker">تم الإرسال</span>
    <h1>شكراً لك، تم استلام طلبك</h1>
    <p class="lede">سيتواصل معك فريق الدكتور أرون ساروهـا قريباً<?= $c ? ' بما يناسب توقيت ' . e($c['name']) : '' ?>. لتسريع المراجعة، أرسل الآن الأشعة والتقارير الطبية عبر واتساب.</p>
    <div class="hero__ctas">
      <a class="btn btn--wa" href="<?= e(wa_link($waText)) ?>" data-track="whatsapp"><?= ICON_WA ?> أرسل التقارير عبر واتساب</a>
      <a class="btn btn--primary" href="<?= e($c ? url_country($c) : url_hub()) ?>">العودة إلى الدليل</a>
    </div>
    <div class="card" style="margin-top:28px">
      <h3>ما الذي يُرسَل؟</h3>
      <ul class="checks">
        <?php foreach ($t ? $t['docs'] : ['صور الأشعة (الرنين المغناطيسي أو الأشعة المقطعية) وتقاريرها', 'تقارير الطبيب المعالج وأي عمليات سابقة', 'قائمة الأدوية الحالية'] as $d): ?>
          <li><?= e($d) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
<script>
(function () {
  var p = { country: <?= json_encode($c['slug'] ?? '') ?>, treatment: <?= json_encode($t['slug'] ?? '') ?> };
  if (window.gtag) {
    gtag('event', 'generate_lead', p);
    <?php if (GADS_ID !== '' && GADS_LEAD_LABEL !== ''): ?>
    gtag('event', 'conversion', { send_to: <?= json_encode(GADS_ID . '/' . GADS_LEAD_LABEL) ?> });
    <?php endif; ?>
  }
  if (window.fbq) fbq('track', 'Lead', p);
})();
</script>
<?php geo_foot(['country' => $c, 'treatment' => $t]); ?>
