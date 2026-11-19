<?php
/** 404 for unknown paths. Sent with HTTP 404 so crawlers drop the URL. */

require_once dirname(__DIR__) . '/includes/geo-lead-form.php';

geo_head([
    'title' => 'الصفحة غير موجودة | ' . DOCTOR_NAME,
    'description' => 'الصفحة المطلوبة غير موجودة.',
    'path' => strtok($_SERVER['REQUEST_URI'] ?? '/', '?'),
    'robots' => 'noindex, follow',
]);
?>
<section class="sec" style="padding-top:60px">
  <div class="wrap">
    <h1>الصفحة غير موجودة</h1>
    <p class="lede">ربما تغيّر الرابط. اختر بلدك من القائمة أدناه، أو تواصل معنا مباشرة.</p>
    <ul class="tiles">
      <li><a href="/">الصفحة الرئيسية</a></li>
      <li><a href="<?= e(url_hub()) ?>">دليل المرضى العرب</a></li>
      <?php foreach (geo_countries() as $c): ?>
        <li><a href="<?= e(url_country($c)) ?>">المرضى من <?= e($c['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php geo_foot(); ?>
