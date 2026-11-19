<?php
/**
 * City page: /treatment-in-india/{country}/{city}
 * Expects $c (country) and $city from geo.php.
 */

$path = url_city($c, $city);
$wa = wa_link(wa_text($c, null, $city));
$via = !empty($city['via']) ? geo_city($c, $city['via']) : null;
$ownRoute = geo_route_from($c, $city['airport'] ?? null);
$viaRoute = $via ? geo_route_from($c, $via['airport'] ?? null) : null;
$hubs = geo_hubs($c);
$m = $c['facts']['missions'] ?? [];
$hasConsulate = in_array($city['name'], $m['consulates'] ?? [], true) || ($m['embassy'] ?? '') === $city['name'];

// How a patient from this city reaches Delhi, in one sentence.
if ($ownRoute) {
    $route = 'تتوفر رحلات مباشرة من ' . $city['name'] . ' (' . $city['airport'] . ') إلى دلهي'
        . (!empty($ownRoute['airlines']) ? ' مع ' . implode('، ', $ownRoute['airlines']) : '')
        . (!empty($ownRoute['hours']) ? '، مدتها ' . geo_hours_phrase((float) $ownRoute['hours']) : '') . '.';
} elseif ($via && $viaRoute) {
    $route = 'يسافر المرضى من ' . $city['name'] . ' عادةً عبر مطار ' . $via['name'] . ' (' . $via['airport'] . ')، ومنه رحلات مباشرة إلى دلهي'
        . (!empty($viaRoute['hours']) ? ' مدتها ' . geo_hours_phrase((float) $viaRoute['hours']) : '') . '.';
} elseif ($ns = geo_nonstop($c)) {
    $gateways = array_values(array_unique(array_map(fn($r) => $r['city_ar'], $ns)));
    $route = 'لا تتوفر رحلات مباشرة من ' . $city['name'] . ' إلى دلهي، ويسافر المرضى عادةً إلى ' . implode(' أو ', $gateways)
        . ' ثم برحلة مباشرة إلى دلهي' . ($hubs ? '، أو بتوقف واحد عبر ' . implode(' أو ', array_slice($hubs, 0, 2)) : '') . '.';
} else {
    $route = 'يسافر المرضى من ' . $city['name'] . ' إلى دلهي عادةً بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '') . '.';
}

$title = geo_title('العلاج في الهند من ' . $city['name'] . '، ' . $c['name']);
$desc = 'للمرضى من ' . $city['name'] . ' في ' . $c['name'] . ': جراحة المخ والأعصاب والعمود الفقري في الهند مع د. أرون ساروهـا — السفر إلى دلهي، والتأشيرة الطبية، ومراجعة التقارير قبل السفر.';

$faqs = [
    ['كيف أسافر من ' . $city['name'] . ' إلى دلهي للعلاج؟', $route . ' ' . $city['note']],
    ['أين أقدم طلب التأشيرة الطبية وأنا في ' . $city['name'] . '؟',
     match ($c['facts']['evisa'] ?? 'unknown') {
         'yes' => 'يمكن لحاملي جواز السفر ' . $c['adj'] . ' التقديم إلكترونياً من ' . $city['name'] . ' دون مراجعة السفارة. ',
         'no' => 'يُقدَّم الطلب عبر ' . ($hasConsulate ? 'البعثة الهندية الموجودة في ' . $city['name'] : geo_mission_phrase($c)) . ' أو مركز التأشيرات المعتمد. ',
         default => geo_visa_summary($c) . '. ',
     } . 'ونرسل لك خطاب المستشفى المطلوب.'],
    ['هل يمكن أن تبدأ الاستشارة وأنا في ' . $city['name'] . '؟',
     'نعم. أرسل الأشعة والتقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا قبل أي قرار بالسفر. ' . geo_time_sentence($c)],
];

$crumbs = [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], url_country($c)], [$city['name'], $path]];
$page = [
    '@type' => 'MedicalWebPage',
    '@id' => abs_url($path) . '#page',
    'url' => abs_url($path),
    'name' => $title,
    'description' => $desc,
    'inLanguage' => 'ar',
    'dateModified' => GEO_CONTENT_REVIEWED,
    'audience' => ['@type' => 'PeopleAudience', 'geographicArea' => ['@type' => 'City', 'name' => $city['name'], 'containedInPlace' => ['@type' => 'Country', 'name' => $c['en']]]],
    'author' => ['@id' => abs_url('/#physician')],
];

geo_head([
    'title' => $title,
    'description' => $desc,
    'path' => $path,
    'robots' => geo_wave_open($c) ? null : 'noindex, follow',
    'nav' => 'geo',
    'preload' => '/assets/hero-bg.webp',
    'schema' => schema_graph([$page, schema_physician(), schema_breadcrumbs($crumbs), schema_faq($faqs)]),
]);
geo_body_data($c);

geo_hero([
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], url_country($c)], [$city['name'], null]],
    'tag' => $city['name'] . '، ' . $c['full'],
    'h1' => 'العلاج في الهند للمرضى من ' . $city['name'],
    'lead' => 'جراحة المخ والأعصاب والعمود الفقري مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي — ابدأ من ' . $city['name'] . ' بإرسال تقاريرك للمراجعة.',
    'bg' => '/assets/hero-bg.webp',
    'wa' => $wa,
    'facts' => [
        ['أقرب مطار دولي', !empty($city['airport']) ? $city['name'] . ' (' . $city['airport'] . ')' : ($via ? $via['name'] . ($via['airport'] ?? '' ? ' (' . $via['airport'] . ')' : '') : '—')],
        ['الطيران إلى دلهي', $ownRoute ? 'رحلات مباشرة' : ($viaRoute ? 'مباشر عبر ' . $via['name'] : 'بتوقف واحد غالباً')],
        ['التأشيرة', geo_visa_label($c)],
    ],
]);
?>

<section class="sec">
  <div class="wrap grid-2">
    <div>
      <h2>من <?= e($city['name']) ?> إلى دلهي</h2>
      <p class="lede"><?= e($city['note']) ?> <?= e($route) ?></p>
      <p>تصل الرحلات إلى مطار إنديرا غاندي الدولي في دلهي، ويقع فرع <?= e(HOSPITAL_NAME) ?> في دواركا على مسافة قصيرة منه بالسيارة.</p>
      <?php if ($hasConsulate): ?>
        <p>توجد في <?= e($city['name']) ?> بعثة دبلوماسية هندية، ما يسهّل إنجاز أي معاملات تتعلق بالسفر.</p>
      <?php elseif ($ms = geo_missions_sentence($c)): ?>
        <p><?= e($ms) ?></p>
      <?php endif; ?>
      <p><?= e(geo_time_sentence($c)) ?></p>
      <p><a href="<?= e(url_country($c)) ?>">دليل المرضى الكامل من <?= e($c['name']) ?>: التأشيرة والرحلات والعلاجات ←</a></p>
    </div>
    <div class="card">
      <h3>كيف تبدأ من <?= e($city['name']) ?>؟</h3>
      <ol class="steps">
        <li><b>أرسل التقارير</b><span>الأشعة وتقارير الطبيب عبر واتساب.</span></li>
        <li><b>استشارة فيديو</b><span>مع الدكتور أرون ساروهـا قبل قرار السفر.</span></li>
        <li><b>خطة مكتوبة</b><span>الإجراء، ومدة الإقامة، والتكلفة المتوقعة.</span></li>
        <li><b>التأشيرة والسفر</b><span>نرسل خطاب المستشفى ونساعد في ترتيب الوصول.</span></li>
      </ol>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="tx-h">
  <div class="wrap">
    <h2 id="tx-h">العلاجات المتاحة للمرضى من <?= e($city['name']) ?></h2>
    <?php geo_treatment_tiles($c); ?>
  </div>
</section>

<?php geo_lead_section($c, null, $city); ?>

<?php geo_faq($faqs, 'أسئلة المرضى من ' . $city['name']); ?>

<?php if (count($c['cities']) > 1): ?>
<section class="sec">
  <div class="wrap">
    <h2>مدن أخرى في <?= e($c['name']) ?></h2>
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
