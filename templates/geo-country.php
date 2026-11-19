<?php
/**
 * Country hub: /treatment-in-india-{country}
 * Expects $c from tools/build-pages.php. Always indexable.
 */

$path = url_country($c);
$ns = geo_nonstop($c);
$hubs = geo_hubs($c);
$wa = wa_link(wa_text($c));
$evisa = $c['facts']['evisa'] ?? 'unknown';

$title = geo_title('العلاج في الهند للمرضى من ' . $c['name'], ' | جراحة المخ والعمود الفقري', 70);
$desc = 'دليل المرضى من ' . $c['name'] . ' للعلاج في الهند مع د. أرون ساروهـا: التأشيرة الطبية، والرحلات إلى دلهي، ومدة الإقامة لكل علاج، ومراجعة التقارير قبل السفر.';

$faqs = [
    ['هل يحتاج المريض من ' . $c['name'] . ' إلى تأشيرة لدخول الهند للعلاج؟',
     geo_visa_summary($c) . '. ويمكن لمرافقَين من العائلة الحصول على تأشيرة مرافق طبي. ونوفّر خطاب المستشفى المطلوب للطلب.'],
    ['كيف أسافر من ' . $c['name'] . ' إلى دلهي؟',
     $ns ? geo_flight_summary($c) . '. وتصل الرحلات إلى مطار إنديرا غاندي الدولي القريب من مستشفى ماكس في دواركا.'
         : 'يسافر المرضى عادةً بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '') . ' إلى مطار إنديرا غاندي الدولي في دلهي، القريب من مستشفى ماكس في دواركا.'],
    ['هل يمكن مراجعة تقاريري قبل السفر من ' . $c['name'] . '؟',
     'نعم، وهذه هي الخطوة الأولى دائماً. أرسل الأشعة والتقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا عند الحاجة. ' . geo_time_sentence($c)],
    ['كم تستغرق الإقامة في الهند؟',
     'تختلف حسب العلاج: من نحو أسبوع في إجراءات العمود الفقري بالمنظار، إلى 3–4 أسابيع في جراحات قاعدة الجمجمة وتصحيح الجنف. تجد المدة المعتادة لكل علاج في القائمة أعلاه، وتُحدَّد مدتك بدقة بعد مراجعة تقاريرك.'],
    ['هل يتوفر تنسيق باللغة العربية؟',
     'نعم، يتم التواصل مع المرضى من ' . $c['name'] . ' بالعربية منذ أول رسالة، ونساعد في ترتيب ما يلزم خلال فترة العلاج في الهند.'],
    ['هل يمكنني معرفة التكلفة قبل السفر؟',
     'نعم. بعد مراجعة التقارير نرسل تقديراً مكتوباً يوضح الإجراء المقترح ومدة الإقامة والعوامل المؤثرة في التكلفة، حتى تخطط لرحلتك من ' . $c['name'] . ' بوضوح.'],
];

$crumbs = [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], $path]];
$page = [
    '@type' => 'MedicalWebPage',
    '@id' => abs_url($path) . '#page',
    'url' => abs_url($path),
    'name' => $title,
    'description' => $desc,
    'inLanguage' => 'ar',
    'dateModified' => GEO_CONTENT_REVIEWED,
    'audience' => ['@type' => 'PeopleAudience', 'geographicArea' => ['@type' => 'Country', 'name' => $c['en']]],
    'author' => ['@id' => abs_url('/#physician')],
    'specialty' => 'Neurologic',
];

geo_head([
    'title' => $title,
    'description' => $desc,
    'path' => $path,
    'nav' => 'geo',
    'preload' => $heroImg = geo_pick('country/' . $c['slug'] . '|img', array_merge(['/assets/hero-home.webp'], geo_hero_pool())),
    'schema' => schema_graph([$page, schema_physician(), schema_breadcrumbs($crumbs), schema_faq($faqs)]),
]);
geo_body_data($c);

$facts = [
    ['التأشيرة', geo_visa_label($c)],
    ['الطيران إلى دلهي', geo_flight_summary($c)],
    ['فارق التوقيت', 'الهند تسبق ' . $c['name'] . ' ' . geo_ahead_phrase($c['utc'])],
    ['الاستشارة الأولى', 'عن بُعد قبل السفر'],
];

geo_hero([
    'variant' => geo_pick('country/' . $c['slug'] . '|hero', ['overlay', 'split']),
    'alt' => 'العلاج في الهند للمرضى من ' . $c['name'] . ' — الدكتور أرون ساروهـا',
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], null]],
    'tag' => 'دليل المرضى من ' . $c['full'],
    'h1' => 'العلاج في الهند للمرضى من ' . $c['name'],
    'lead' => 'جراحة المخ والأعصاب والعمود الفقري مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي — من مراجعة التقارير في ' . $c['name'] . ' حتى المتابعة بعد العودة.',
    'bg' => $heroImg,
    'wa' => $wa,
    'facts' => $facts,
]);
?>

<section class="sec">
  <div class="wrap grid-2">
    <div>
      <h2>من <?= e($c['name']) ?> إلى دلهي: كيف نساعدك؟</h2>
      <p class="lede"><?= e($c['intro']) ?></p>
      <ul class="checks">
        <li>مراجعة الأشعة والتقارير وتحديد ما إذا كان السفر ضرورياً</li>
        <li>استشارة فيديو مع الدكتور أرون ساروهـا في وقت يناسب توقيت <?= e($c['name']) ?></li>
        <li>خطة مكتوبة بالإجراء المقترح ومدة الإقامة والتكاليف المتوقعة</li>
        <li>خطاب المستشفى المطلوب للتأشيرة الطبية لك ولمرافقيك</li>
        <li>تنسيق الوصول إلى دلهي والإقامة القريبة من المستشفى</li>
        <li>تواصل بالعربية طوال فترة العلاج، وخطة متابعة بعد العودة</li>
      </ul>
    </div>
    <div class="card">
      <h3>معلومات السفر من <?= e($c['name']) ?></h3>
      <table class="tbl">
        <tr><th scope="row">التأشيرة</th><td><?= e(geo_visa_summary($c)) ?></td></tr>
        <tr><th scope="row">الرحلات</th><td><?= e(geo_flight_summary($c)) ?></td></tr>
        <?php if (!empty($c['gateway'])): ?><tr><th scope="row">منفذ السفر</th><td><?= e($c['gateway']) ?></td></tr><?php endif; ?>
        <tr><th scope="row">فارق التوقيت</th><td><?= e(geo_time_sentence($c)) ?></td></tr>
        <tr><th scope="row">مطار الوصول</th><td>مطار إنديرا غاندي الدولي، دلهي (DEL)</td></tr>
        <tr><th scope="row">مفتاح الاتصال</th><td><span class="ltr"><?= e($c['dial']) ?></span></td></tr>
      </table>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="tx-h">
  <div class="wrap">
    <span class="sec__kicker">25 علاجاً وإجراءً</span>
    <h2 id="tx-h">العلاجات المتاحة للمرضى من <?= e($c['name']) ?></h2>
    <p class="lede">اختر الحالة لمعرفة مدة الإقامة في الهند، والتقارير المطلوبة، وخطوات الرحلة من <?= e($c['name']) ?>.</p>
    <?php geo_treatment_tiles($c); ?>
  </div>
</section>

<section class="sec" aria-labelledby="visa-h">
  <div class="wrap grid-2">
    <div>
      <h2 id="visa-h">التأشيرة الطبية الهندية لحاملي الجواز <?= e($c['adj']) ?></h2>
      <?php foreach (geo_visa_paragraphs($c) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      <?php if ($m = geo_missions_sentence($c)): ?><p><?= e($m) ?></p><?php endif; ?>
    </div>
    <div>
      <h2>الرحلات من <?= e($c['name']) ?> إلى دلهي</h2>
      <?php if ($ns): ?>
        <ul class="checks">
          <?php foreach ($ns as $r): ?>
            <li>من <?= e($r['city_ar'] ?? $r['city']) ?> (<?= e($r['airport']) ?>)<?= !empty($r['airlines']) ? ' مع ' . e(implode('، ', $r['airlines'])) : '' ?><?= !empty($r['hours']) ? ' — ' . e(geo_hours_phrase((float) $r['hours'])) : '' ?></li>
          <?php endforeach; ?>
        </ul>
        <?php if ($hubs): ?><p>ويمكن أيضاً السفر بتوقف واحد عبر <?= e(implode(' أو ', $hubs)) ?>.</p><?php endif; ?>
      <?php else: ?>
        <p>لا تتوفر حالياً رحلات مباشرة معروفة إلى دلهي، ويسافر المرضى عادةً بتوقف واحد<?= $hubs ? ' عبر ' . e(implode(' أو ', $hubs)) : '' ?>. نساعدك في اختيار الرحلة الأنسب لحالتك الصحية ومدة الترانزيت.</p>
      <?php endif; ?>
      <p class="meta-line">جداول الطيران تتغير؛ تحقق من شركة الطيران قبل الحجز.</p>
    </div>
  </div>
</section>

<?php if ($c['cities']): ?>
<section class="sec sec--alt" aria-labelledby="cities-h">
  <div class="wrap">
    <h2 id="cities-h">المرضى من مدن ومحافظات <?= e($c['name']) ?></h2>
    <p class="lede">اختر منطقتك لمعرفة أقرب مطار، وطريق السفر إلى دلهي، ومكان تقديم التأشيرة.</p>
    <ul class="tiles">
      <?php foreach ($c['cities'] as $cs => $cy): ?>
        <li><a href="<?= e(url_city($c, $cy + ['slug' => $cs])) ?>">العلاج في الهند من <?= e($cy['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="sec" aria-labelledby="steps-h">
  <div class="wrap">
    <h2 id="steps-h">خطوات الرحلة العلاجية من <?= e($c['name']) ?></h2>
    <ol class="steps">
      <li><b>أرسل التقارير</b><span>الأشعة (الرنين أو المقطعية) وتقارير الطبيب المعالج عبر واتساب أو النموذج أدناه.</span></li>
      <li><b>المراجعة والاستشارة</b><span>يراجع الفريق الطبي حالتك، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا عند الحاجة.</span></li>
      <li><b>الخطة المكتوبة</b><span>الإجراء المقترح، ومدة الإقامة، والتكاليف المتوقعة، والمستندات المطلوبة.</span></li>
      <li><b>التأشيرة والسفر</b><span><?= e(geo_visa_summary($c)) ?>. ونرسل لك خطاب المستشفى.</span></li>
      <li><b>العلاج والمتابعة</b><span>العلاج في <?= e(HOSPITAL_NAME) ?>، ثم خطة متابعة مكتوبة بعد عودتك إلى <?= e($c['name']) ?>.</span></li>
    </ol>
  </div>
</section>

<section class="sec sec--alt">
  <div class="wrap"><?php geo_doctor_strip(); ?></div>
</section>

<?php geo_lead_section($c); ?>

<?php geo_faq($faqs, 'أسئلة المرضى من ' . $c['name']); ?>

<section class="sec">
  <div class="wrap">
    <h2>دول أخرى قريبة</h2>
    <ul class="tiles">
      <?php foreach (geo_related_countries($c) as $rc): ?>
        <li><a href="<?= e(url_country($rc)) ?>">العلاج في الهند من <?= e($rc['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <p class="meta-line">آخر تحديث: <?= e(GEO_CONTENT_REVIEWED) ?></p>
  </div>
</section>

<?php geo_cta_band($c); ?>
<?php geo_foot(['country' => $c]); ?>
