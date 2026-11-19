<?php
/**
 * Location page (city, province, governorate, emirate or state):
 *   /treatment-in-india/{country}/{location}
 * Expects $c (country) and $city from geo.php.
 *
 * Location fields: name, note, airport (own international airport) or via
 * (slug of the location whose airport is used), province (official region
 * name, optional), capital (for province entries named after the region).
 */

$path = url_city($c, $city);
$wa = wa_link(wa_text($c, null, $city));
$via = !empty($city['via']) ? geo_city($c, $city['via']) : null;
$ownRoute = geo_route_from($c, $city['airport'] ?? null);
$viaRoute = $via ? geo_route_from($c, $via['airport'] ?? null) : null;
$ns = geo_nonstop($c);
$hubs = geo_hubs($c);
$evisa = $c['facts']['evisa'] ?? 'unknown';
$m = $c['facts']['missions'] ?? [];
$place = $city['name'];
$region = $city['province'] ?? null;
$hasMission = in_array($place, $m['consulates'] ?? [], true) || ($m['embassy'] ?? '') === $place
    || (!empty($city['capital']) && (in_array($city['capital'], $m['consulates'] ?? [], true) || ($m['embassy'] ?? '') === $city['capital']));

/* ---- route to Delhi, in one sentence */
if ($ownRoute) {
    $route = 'تتوفر رحلات مباشرة من ' . $place . ' (' . $city['airport'] . ') إلى دلهي'
        . (!empty($ownRoute['airlines']) ? ' مع ' . implode('، ', $ownRoute['airlines']) : '')
        . (!empty($ownRoute['hours']) ? '، مدتها ' . geo_hours_phrase((float) $ownRoute['hours']) : '') . '.';
    $routeShort = 'رحلات مباشرة' . (!empty($ownRoute['hours']) ? '، ' . geo_hours_phrase((float) $ownRoute['hours']) : '');
    $flightHours = $ownRoute['hours'] ?? null;
} elseif ($via && $viaRoute) {
    $route = 'يسافر المرضى من ' . $place . ' عادةً عبر مطار ' . $via['name'] . ' (' . $via['airport'] . ')، ومنه رحلات مباشرة إلى دلهي'
        . (!empty($viaRoute['hours']) ? ' مدتها ' . geo_hours_phrase((float) $viaRoute['hours']) : '') . '.';
    $routeShort = 'عبر ' . $via['name'] . ' ثم رحلة مباشرة';
    $flightHours = $viaRoute['hours'] ?? null;
} elseif ($ns) {
    $gateways = array_values(array_unique(array_map(fn($r) => $r['city_ar'], $ns)));
    $route = 'لا تتوفر رحلات مباشرة من ' . $place . ' إلى دلهي، ويسافر المرضى عادةً إلى ' . implode(' أو ', $gateways)
        . ' ثم برحلة مباشرة إلى دلهي' . ($hubs ? '، أو بتوقف واحد عبر ' . implode(' أو ', array_slice($hubs, 0, 2)) : '') . '.';
    $routeShort = 'عبر ' . implode(' أو ', array_slice($gateways, 0, 2)) . ' ثم رحلة مباشرة';
    $flightHours = min(array_map(fn($r) => (float) $r['hours'], $ns));
} else {
    $route = 'يسافر المرضى من ' . $place . ' إلى دلهي عادةً بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '') . '.';
    $routeShort = 'بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 2)) : '');
    $flightHours = null;
}
$nearest = !empty($city['airport']) ? $place . ' (' . $city['airport'] . ')'
    : ($via ? $via['name'] . (!empty($via['airport']) ? ' (' . $via['airport'] . ')' : '') : '—');

/* ---- where the visa is applied for, from this location */
$applyWhere = match ($evisa) {
    'yes' => 'إلكترونياً من ' . $place . ' عبر البوابة الرسمية، دون مراجعة السفارة',
    'no' => $hasMission ? 'البعثة الهندية في ' . $place . ' أو مركز التأشيرات المعتمد' : geo_mission_phrase($c) . ' أو مركز التأشيرات المعتمد',
    default => 'نتحقق معك من المسار المتاح وقت التقديم',
};

/* ---- common treatments shown as cards */
$featured = array_filter(array_map('geo_treatment', [
    'herniated-disc-treatment', 'spinal-fusion-surgery', 'cervical-spine-surgery',
    'brain-tumor-surgery', 'brain-aneurysm-treatment', 'hydrocephalus-treatment',
]));

$title = geo_title('العلاج في الهند من ' . $place . '، ' . $c['name']);
$desc = 'للمرضى من ' . $place . ($region ? ' (' . $region . ')' : '') . ' في ' . $c['name'] . ': جراحة المخ والأعصاب والعمود الفقري في الهند مع د. أرون ساروهـا — السفر إلى دلهي، والتأشيرة الطبية، ومراجعة التقارير قبل السفر.';

$faqs = [
    ['كيف أسافر من ' . $place . ' إلى دلهي للعلاج؟', $route . ' ' . $city['note']],
    ['أين أقدم طلب التأشيرة الطبية وأنا في ' . $place . '؟',
     ($evisa === 'unknown' ? geo_visa_summary($c) : 'يُقدَّم الطلب ' . ($evisa === 'yes' ? '' : 'عبر ') . $applyWhere) . '. ونرسل لك خطاب المستشفى المطلوب بعد مراجعة تقاريرك.'],
    ['هل يمكن أن تبدأ الاستشارة وأنا في ' . $place . '؟',
     'نعم. أرسل الأشعة والتقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا قبل أي قرار بالسفر. ' . geo_time_sentence($c)],
    ['كم يوماً سأبقى في الهند؟',
     'تعتمد المدة على العلاج: نحو أسبوع لجراحة الديسك بالمنظار، وأسبوعان إلى ثلاثة أسابيع لتثبيت الفقرات، ومن أسبوعين إلى أربعة أسابيع لجراحة أورام الدماغ. تُحدَّد مدتك الدقيقة بعد مراجعة التقارير.'],
    ['هل يمكن أن يرافقني أحد من العائلة من ' . $place . '؟',
     'نعم، تسمح الهند عادةً بمرافقَين اثنين للمريض بتأشيرة مرافق طبي، ونرسل خطاب المستشفى بأسمائهم مع خطابك.'],
    ['هل أعرف التكلفة قبل مغادرة ' . $place . '؟',
     'نعم. بعد مراجعة التقارير نرسل تقديراً مكتوباً يوضح الإجراء المقترح ومدة الإقامة والعوامل المؤثرة في التكلفة، حتى تخطط لرحلتك بوضوح.'],
    ['كيف تتم المتابعة بعد العودة إلى ' . $place . '؟',
     'تتسلم خطة متابعة مكتوبة عند الخروج من المستشفى، وتُراجع صور المتابعة والتقارير التي ترسلها من ' . $place . ' عبر استشارات الفيديو، بالتنسيق مع طبيبك المحلي عند الحاجة.'],
];

$crumbs = [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], url_country($c)], [$place, $path]];
$page = [
    '@type' => 'MedicalWebPage',
    '@id' => abs_url($path) . '#page',
    'url' => abs_url($path),
    'name' => $title,
    'description' => $desc,
    'inLanguage' => 'ar',
    'dateModified' => GEO_CONTENT_REVIEWED,
    'audience' => ['@type' => 'PeopleAudience', 'geographicArea' => ['@type' => 'AdministrativeArea', 'name' => $place, 'containedInPlace' => ['@type' => 'Country', 'name' => $c['en']]]],
    'author' => ['@id' => abs_url('/#physician')],
];

geo_head([
    'title' => $title,
    'description' => $desc,
    'path' => $path,
    'robots' => geo_wave_open($c) ? null : 'noindex, follow',
    'nav' => 'geo',
    'preload' => '/assets/hero-spine-surgery-overview.webp',
    'schema' => schema_graph([$page, schema_physician(), schema_breadcrumbs($crumbs), schema_faq($faqs)]),
]);
geo_body_data($c);

geo_hero([
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], url_country($c)], [$place, null]],
    'tag' => ($region ?: $place) . '، ' . $c['full'],
    'h1' => 'العلاج في الهند للمرضى من ' . $place,
    'lead' => 'جراحة المخ والأعصاب والعمود الفقري مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي — ابدأ من ' . $place . ' بإرسال تقاريرك للمراجعة، ونرتب معك التأشيرة والسفر والمتابعة بعد العودة.',
    'bg' => '/assets/hero-spine-surgery-overview.webp',
    'wa' => $wa,
    'facts' => [
        ['أقرب مطار دولي', $nearest],
        ['الطريق إلى دلهي', $routeShort],
        ['التأشيرة', geo_visa_label($c)],
        ['فارق التوقيت', 'الهند تسبق ' . $c['name'] . ' ' . geo_ahead_phrase($c['utc'])],
    ],
]);
?>

<section class="sec">
  <div class="wrap grid-2">
    <div>
      <h2>من <?= e($place) ?> إلى دلهي للعلاج</h2>
      <p class="lede"><?= e($city['note']) ?> <?= e($route) ?></p>
      <?php if ($region || !empty($city['capital'])): ?>
        <p>تخدم هذه الصفحة المرضى من <?= e($place) ?><?= !empty($city['capital']) ? ' وعاصمتها ' . e($city['capital']) : '' ?><?= $region && $region !== $place ? ' وسائر مناطق ' . e($region) : '' ?>.</p>
      <?php endif; ?>
      <p><?= e($c['intro']) ?></p>
      <p><a href="<?= e(url_country($c)) ?>">دليل المرضى الكامل من <?= e($c['name']) ?>: التأشيرة والرحلات والعلاجات ←</a></p>
    </div>
    <div class="card">
      <h3>معلومات السفر من <?= e($place) ?></h3>
      <table class="tbl">
        <tr><th scope="row">أقرب مطار دولي</th><td><?= e($nearest) ?></td></tr>
        <tr><th scope="row">الطريق إلى دلهي</th><td><?= e($route) ?></td></tr>
        <?php if ($flightHours): ?><tr><th scope="row">مدة الرحلة المباشرة</th><td><?= e(geo_hours_phrase((float) $flightHours)) ?></td></tr><?php endif; ?>
        <tr><th scope="row">التأشيرة الطبية</th><td><?= e(geo_visa_label($c)) ?></td></tr>
        <tr><th scope="row">مكان التقديم</th><td><?= e($applyWhere) ?></td></tr>
        <tr><th scope="row">فارق التوقيت</th><td><?= e(geo_time_sentence($c)) ?></td></tr>
        <tr><th scope="row">مطار الوصول</th><td>مطار إنديرا غاندي الدولي، دلهي (DEL)</td></tr>
        <tr><th scope="row">مفتاح الاتصال</th><td><span class="ltr"><?= e($c['dial']) ?></span></td></tr>
      </table>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="journey-h">
  <div class="wrap">
    <span class="sec__kicker">من <?= e($place) ?> إلى <?= e(HOSPITAL_NAME) ?></span>
    <h2 id="journey-h">رحلتك العلاجية خطوة بخطوة</h2>
    <ol class="steps">
      <li><b>أرسل التقارير من <?= e($place) ?></b><span>صور الرنين المغناطيسي أو الأشعة المقطعية وتقاريرها، وتقارير الطبيب المعالج، وقائمة الأدوية — عبر واتساب أو النموذج في هذه الصفحة.</span></li>
      <li><b>استشارة فيديو مع الدكتور أرون ساروهـا</b><span><?= e(geo_time_sentence($c)) ?></span></li>
      <li><b>خطة وتقدير مكتوب</b><span>الإجراء المقترح، ومدة الإقامة في الهند، والعوامل المؤثرة في التكلفة — قبل أن تحجز.</span></li>
      <li><b>التأشيرة الطبية</b><span><?= e(geo_visa_summary($c)) ?>. مكان التقديم: <?= e($applyWhere) ?>.</span></li>
      <li><b>السفر من <?= e($place) ?></b><span><?= e($route) ?></span></li>
      <li><b>العلاج ثم العودة إلى <?= e($place) ?></b><span>تصل إلى مطار دلهي القريب من فرع <?= e(HOSPITAL_NAME) ?> في دواركا، وبعد العلاج تتسلم خطة متابعة مكتوبة تُتابَع عن بُعد من <?= e($place) ?>.</span></li>
    </ol>
  </div>
</section>

<section class="sec" aria-labelledby="feat-h">
  <div class="wrap">
    <h2 id="feat-h">علاجات شائعة للمرضى من <?= e($place) ?></h2>
    <p class="lede">المدد التالية تقديرية للحالات المعتادة، وتُحدَّد لكل مريض بعد مراجعة التقارير.</p>
    <div class="cards">
      <?php foreach ($featured as $ft): ?>
        <article class="card">
          <h3><a href="<?= e(url_ct($c, $ft)) ?>"><?= e($ft['name']) ?></a></h3>
          <p><?= e($ft['svc']['lead']) ?></p>
          <table class="tbl tbl--mini">
            <tr><th scope="row">التنويم</th><td><?= e($ft['hospital']) ?></td></tr>
            <tr><th scope="row">الإقامة في الهند</th><td><?= e($ft['stay']) ?></td></tr>
          </table>
          <p class="meta-line">أرسل أولاً: <?= e($ft['docs'][0]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="prep-h">
  <div class="wrap grid-2">
    <div>
      <h2 id="prep-h">قبل السفر من <?= e($place) ?>: قائمة التحضير</h2>
      <ul class="checks">
        <li>جواز السفر <?= e($c['adj']) ?> ساري المفعول لمدة ستة أشهر على الأقل، لك ولكل مرافق</li>
        <li>التأشيرة الطبية: <?= e($applyWhere) ?></li>
        <li>صور الأشعة على قرص أو رابط تحميل، مع تقاريرها المكتوبة</li>
        <li>تقارير العمليات أو العلاجات السابقة وقائمة الأدوية وجرعاتها</li>
        <li>مرافق من العائلة، خاصة في الجراحات التي تحتاج إلى تنويم</li>
        <li>خطاب المستشفى والتقدير المكتوب للتكلفة قبل حجز التذكرة</li>
      </ul>
    </div>
    <div><?php geo_doctor_strip(); ?></div>
  </div>
</section>

<section class="sec" aria-labelledby="tx-h">
  <div class="wrap">
    <h2 id="tx-h">كل العلاجات المتاحة للمرضى من <?= e($place) ?></h2>
    <?php geo_treatment_tiles($c); ?>
  </div>
</section>

<?php geo_lead_section($c, null, $city); ?>

<?php geo_faq($faqs, 'أسئلة المرضى من ' . $place); ?>

<?php if (count($c['cities']) > 1): ?>
<section class="sec">
  <div class="wrap">
    <h2>مناطق أخرى في <?= e($c['name']) ?></h2>
    <ul class="tiles">
      <?php foreach ($c['cities'] as $cs => $cy): if ($cs === $city['slug']) continue; ?>
        <li><a href="<?= e(url_city($c, $cy + ['slug' => $cs])) ?>">العلاج في الهند من <?= e($cy['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <p class="meta-line">آخر تحديث: <?= e(GEO_CONTENT_REVIEWED) ?></p>
  </div>
</section>
<?php endif; ?>

<?php geo_cta_band($c, null, $city); ?>
<?php geo_foot(['country' => $c, 'city' => $city]); ?>
