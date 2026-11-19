<?php
/**
 * Location page (city, province, governorate, emirate or state):
 *   /treatment-in-india-{country}-{location}
 * Expects $c (country) and $city from tools/build-pages.php.
 *
 * Location fields: name, note, airport (own international airport) or via
 * (slug of the location whose airport is used), province, capital.
 * Pages differ by route type, airport, mission, region and by page-keyed
 * choices: featured treatments, questions, section order, hero.
 */

$path = url_city($c, $city);
$key = $c['slug'] . '/loc/' . $city['slug'];
$wa = wa_link(wa_text($c, null, $city));
$via = !empty($city['via']) ? geo_city($c, $city['via']) : null;
$ownRoute = geo_route_from($c, $city['airport'] ?? null);
$viaRoute = $via ? geo_route_from($c, $via['airport'] ?? null) : null;
$ns = geo_nonstop($c);
$hubs = geo_hubs($c);
$evisa = $c['facts']['evisa'] ?? 'unknown';
$m = $c['facts']['missions'] ?? [];
$place = $city['name'];
$C = $c['name'];
$region = $city['province'] ?? null;
$hasMission = in_array($place, $m['consulates'] ?? [], true) || ($m['embassy'] ?? '') === $place
    || (!empty($city['capital']) && (in_array($city['capital'], $m['consulates'] ?? [], true) || ($m['embassy'] ?? '') === $city['capital']));
$H = static fn(string $slot, array $opts) => geo_pick($key . '|h|' . $slot, $opts);

/* ---- route to Delhi */
$gateways = array_values(array_unique(array_map(fn($r) => $r['city_ar'], $ns)));
if ($ownRoute) {
    $routeType = 'own-nonstop';
    $route = 'تتوفر رحلات مباشرة من ' . $place . ' (' . $city['airport'] . ') إلى دلهي'
        . (!empty($ownRoute['airlines']) ? ' مع ' . implode('، ', $ownRoute['airlines']) : '')
        . (!empty($ownRoute['hours']) ? '، مدتها ' . geo_hours_phrase((float) $ownRoute['hours']) : '') . '.';
    $routeShort = 'رحلات مباشرة' . (!empty($ownRoute['hours']) ? '، ' . geo_hours_phrase((float) $ownRoute['hours']) : '');
    $flightHours = $ownRoute['hours'] ?? null;
} elseif ($via && $viaRoute) {
    $routeType = 'via-ground';
    $route = 'يسافر المرضى من ' . $place . ' عادةً عبر مطار ' . $via['name'] . ' (' . $via['airport'] . ')، ومنه رحلات مباشرة إلى دلهي'
        . (!empty($viaRoute['hours']) ? ' مدتها ' . geo_hours_phrase((float) $viaRoute['hours']) : '') . '.';
    $routeShort = 'عبر ' . $via['name'] . ' ثم رحلة مباشرة';
    $flightHours = $viaRoute['hours'] ?? null;
} elseif ($ns) {
    $routeType = !empty($city['airport']) ? 'own-connect' : 'via-ground';
    $route = 'لا تتوفر رحلات مباشرة من ' . $place . ' إلى دلهي، ويسافر المرضى عادةً إلى ' . implode(' أو ', $gateways)
        . ' ثم برحلة مباشرة إلى دلهي' . ($hubs ? '، أو بتوقف واحد عبر ' . implode(' أو ', array_slice($hubs, 0, 2)) : '') . '.';
    $routeShort = 'عبر ' . implode(' أو ', array_slice($gateways, 0, 2)) . ' ثم رحلة مباشرة';
    $flightHours = min(array_map(fn($r) => (float) $r['hours'], $ns));
} else {
    $routeType = !empty($city['airport']) ? 'own-connect' : 'via-ground';
    $route = 'يسافر المرضى من ' . $place . ' إلى دلهي عادةً بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '') . '.';
    $routeShort = 'بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 2)) : '');
    $flightHours = null;
}
$nearest = !empty($city['airport']) ? $place . ' (' . $city['airport'] . ')'
    : ($via ? $via['name'] . (!empty($via['airport']) ? ' (' . $via['airport'] . ')' : '') : '—');

$routeAdvice = match ($routeType) {
    'own-nonstop' => ['ميزة السفر من ' . $place, 'رحلة مباشرة من مطار ' . $place . ' نفسها إلى دلهي، دون رحلة داخلية أو ترانزيت — وهذا يسهّل رحلة العودة بعد الجراحة كثيراً.'],
    'own-connect' => ['من مطار ' . $place, 'يخدم ' . $place . ' مطار محلي، لكن الرحلات إلى دلهي تمر عادةً عبر ' . ($gateways ? implode(' أو ', $gateways) : 'مطار وسيط') . '، لذا نرتب الحجز بحيث يكون وقت الانتظار بين الرحلتين مناسباً، خاصة في رحلة العودة بعد العلاج.'],
    default => ['الطريق إلى المطار', 'لا يوجد مطار دولي في ' . $place . ' نفسها، والأقرب ' . ($via ? 'مطار ' . $via['name'] : 'أحد مطارات ' . $C) . '. احرص على الوصول إلى المطار قبل موعد الرحلة بوقت كافٍ، وفي رحلة العودة بعد الجراحة يُفضّل أن يكون الانتقال البري بسيارة مريحة مع مرافق.'],
};

/* ---- where the visa is applied for */
$applyWhere = match ($evisa) {
    'yes' => 'إلكترونياً من ' . $place . ' عبر البوابة الرسمية، دون مراجعة السفارة',
    'no' => $hasMission ? 'البعثة الهندية في ' . $place . ' أو مركز التأشيرات المعتمد' : geo_mission_phrase($c) . ' أو مركز التأشيرات المعتمد',
    default => 'نتحقق معك من المسار المتاح وقت التقديم',
};

/* ---- featured treatments: a page-specific selection of 6 */
$featured = array_map('geo_treatment', geo_subset($key . '|feat', array_keys(geo_treatments()), 6));

$title = geo_title('العلاج في الهند من ' . $place . '، ' . $C);
$desc = 'للمرضى من ' . $place . ($region ? ' (' . $region . ')' : '') . ' في ' . $C . ': جراحة المخ والأعصاب والعمود الفقري في الهند مع د. أرون ساروهـا — السفر إلى دلهي، والتأشيرة الطبية، ومراجعة التقارير قبل السفر.';

$pool = [
    'travel' => ['كيف أسافر من ' . $place . ' إلى دلهي للعلاج؟', $route . ' ' . $city['note']],
    'visa' => ['أين أقدم طلب التأشيرة الطبية وأنا في ' . $place . '؟',
        ($evisa === 'unknown' ? geo_visa_summary($c) : 'يُقدَّم الطلب ' . ($evisa === 'yes' ? '' : 'عبر ') . $applyWhere) . '. ونرسل لك خطاب المستشفى المطلوب بعد مراجعة تقاريرك.'],
    'consult' => ['هل يمكن أن تبدأ الاستشارة وأنا في ' . $place . '؟',
        'نعم. أرسل الأشعة والتقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا قبل أي قرار بالسفر. ' . geo_time_sentence($c)],
    'stay' => ['كم يوماً سأبقى في الهند؟',
        'تعتمد المدة على العلاج: ' . implode('، و', array_map(fn($ft) => $ft['stay'] . ' ل' . $ft['name'], array_slice($featured, 0, 3))) . '. تُحدَّد مدتك الدقيقة بعد مراجعة التقارير.'],
    'companion' => ['هل يمكن أن يرافقني أحد من العائلة من ' . $place . '؟',
        'نعم، تسمح الهند عادةً بمرافقَين اثنين للمريض بتأشيرة مرافق طبي، ونرسل خطاب المستشفى بأسمائهم مع خطابك.'],
    'cost' => ['هل أعرف التكلفة قبل مغادرة ' . $place . '؟',
        'نعم. بعد مراجعة التقارير نرسل تقديراً مكتوباً يوضح الإجراء المقترح ومدة الإقامة والعوامل المؤثرة في التكلفة، حتى تخطط لرحلتك بوضوح.'],
    'followup' => ['كيف تتم المتابعة بعد العودة إلى ' . $place . '؟',
        'تتسلم خطة متابعة مكتوبة عند الخروج من المستشفى، وتُراجع صور المتابعة والتقارير التي ترسلها من ' . $place . ' عبر استشارات الفيديو، بالتنسيق مع طبيبك المحلي عند الحاجة.'],
    'nearest' => ['ما أقرب مطار دولي إلى ' . $place . '؟', 'أقرب مطار دولي: ' . $nearest . '. ' . $routeAdvice[1]],
    'duration' => ['كم تستغرق الرحلة من ' . $place . ' إلى دلهي؟',
        $flightHours ? 'تستغرق الرحلة المباشرة ' . geo_hours_phrase((float) $flightHours) . ' تقريباً، ويُضاف إليها وقت الوصول إلى المطار' . ($routeType === 'own-nonstop' ? '' : ' والانتقال إلى مطار المغادرة') . '.' : 'لا تتوفر رحلة مباشرة، وتختلف المدة الإجمالية حسب مطار الترانزيت ووقت الانتظار فيه.'],
    'whatsapp' => ['هل يمكن إرسال التقارير من ' . $place . ' عبر واتساب؟',
        'نعم، أرسل صور الأشعة أو رابط تحميلها مع التقارير المكتوبة، وسنؤكد استلامها ونخبرك إن احتجنا إلى أي فحص إضافي قبل الاستشارة.'],
    'arabic' => ['هل يتوفر تواصل بالعربية؟', 'نعم، يتم التواصل بالعربية منذ أول رسالة وطوال فترة العلاج والمتابعة بعد العودة إلى ' . $place . '.'],
];
$faqs = array_map(fn($k) => $pool[$k], geo_subset($key . '|faq', array_keys($pool), 7, ['travel']));

$crumbs = [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$C, url_country($c)], [$place, $path]];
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

$heroImg = geo_pick($key . '|img', geo_hero_pool());
geo_head([
    'title' => $title,
    'description' => $desc,
    'path' => $path,
    'robots' => geo_wave_open($c) ? null : 'noindex, follow',
    'nav' => 'geo',
    'preload' => $heroImg,
    'schema' => schema_graph([$page, schema_physician(), schema_breadcrumbs($crumbs), schema_faq($faqs)]),
]);
geo_body_data($c);

geo_hero([
    'variant' => geo_pick($key . '|hero', ['overlay', 'split']),
    'alt' => 'جراحة المخ والأعصاب والعمود الفقري في الهند للمرضى من ' . $place,
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$C, url_country($c)], [$place, null]],
    'tag' => ($region ?: $place) . '، ' . $c['full'],
    'h1' => 'العلاج في الهند للمرضى من ' . $place,
    'lead' => 'جراحة المخ والأعصاب والعمود الفقري مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي — ابدأ من ' . $place . ' بإرسال تقاريرك للمراجعة، ونرتب معك التأشيرة والسفر والمتابعة بعد العودة.',
    'bg' => $heroImg,
    'wa' => $wa,
    'cta_wa' => geo_pick($key . '|cta', ['استشارة عبر واتساب', 'اسأل عن حالتك عبر واتساب', 'تواصل معنا عبر واتساب']),
    'facts' => [
        ['أقرب مطار دولي', $nearest],
        ['الطريق إلى دلهي', $routeShort],
        ['التأشيرة', geo_visa_label($c)],
        ['فارق التوقيت', 'الهند تسبق ' . $C . ' ' . geo_ahead_phrase($c['utc'])],
    ],
]);

/* --------------------------------------------------- page sections */
$sections = [];

$sections['journey'] = function () use ($c, $place, $route, $applyWhere, $H) { ?>
  <div class="wrap">
    <span class="sec__kicker">من <?= e($place) ?> إلى <?= e(HOSPITAL_NAME) ?></span>
    <h2><?= e($H('journey', ['رحلتك العلاجية خطوة بخطوة', 'من ' . $place . ' إلى دلهي: مراحل الرحلة', 'كيف تبدأ رحلة العلاج من ' . $place . '؟'])) ?></h2>
    <ol class="steps">
      <li><b>أرسل التقارير من <?= e($place) ?></b><span>صور الرنين المغناطيسي أو الأشعة المقطعية وتقاريرها، وتقارير الطبيب المعالج، وقائمة الأدوية — عبر واتساب أو النموذج في هذه الصفحة.</span></li>
      <li><b>استشارة فيديو مع الدكتور أرون ساروهـا</b><span><?= e(geo_time_sentence($c)) ?></span></li>
      <li><b>خطة وتقدير مكتوب</b><span>الإجراء المقترح، ومدة الإقامة في الهند، والعوامل المؤثرة في التكلفة — قبل أن تحجز.</span></li>
      <li><b>التأشيرة الطبية</b><span><?= e(geo_visa_summary($c)) ?>. مكان التقديم: <?= e($applyWhere) ?>.</span></li>
      <li><b>السفر من <?= e($place) ?></b><span><?= e($route) ?></span></li>
      <li><b>العلاج ثم العودة إلى <?= e($place) ?></b><span>تصل إلى مطار دلهي القريب من فرع <?= e(HOSPITAL_NAME) ?> في دواركا، وبعد العلاج تتسلم خطة متابعة مكتوبة تُتابَع عن بُعد من <?= e($place) ?>.</span></li>
    </ol>
  </div>
<?php };

$sections['featured'] = function () use ($c, $place, $featured, $H) { ?>
  <div class="wrap">
    <h2><?= e($H('feat', ['علاجات يسأل عنها المرضى من ' . $place, 'من العلاجات المتاحة للمرضى من ' . $place, 'أمثلة على العلاجات ومدة الإقامة'])) ?></h2>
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
<?php };

$sections['prep'] = function () use ($c, $place, $applyWhere, $routeAdvice, $H) { ?>
  <div class="wrap grid-2">
    <div>
      <h2><?= e($H('prep', ['قبل السفر من ' . $place . ': قائمة التحضير', 'ماذا تجهّز قبل مغادرة ' . $place . '؟', 'قائمة التحضير للسفر من ' . $place])) ?></h2>
      <ul class="checks">
        <li>جواز السفر <?= e($c['adj']) ?> ساري المفعول لمدة ستة أشهر على الأقل، لك ولكل مرافق</li>
        <li>التأشيرة الطبية: <?= e($applyWhere) ?></li>
        <li>صور الأشعة على قرص أو رابط تحميل، مع تقاريرها المكتوبة</li>
        <li>تقارير العمليات أو العلاجات السابقة وقائمة الأدوية وجرعاتها</li>
        <li>مرافق من العائلة، خاصة في الجراحات التي تحتاج إلى تنويم</li>
        <li>خطاب المستشفى والتقدير المكتوب للتكلفة قبل حجز التذكرة</li>
      </ul>
      <div class="note"><b><?= e($routeAdvice[0]) ?>:</b> <?= e($routeAdvice[1]) ?></div>
    </div>
    <div><?php geo_doctor_strip(); ?></div>
  </div>
<?php };

$sections['all'] = function () use ($c, $place, $H) { ?>
  <div class="wrap">
    <h2><?= e($H('all', ['كل العلاجات المتاحة للمرضى من ' . $place, 'دليل العلاجات للمرضى من ' . $place])) ?></h2>
    <?php geo_treatment_tiles($c); ?>
  </div>
<?php };

$order = geo_pick($key . '|order', [
    ['journey', 'featured', 'prep', 'all'],
    ['featured', 'journey', 'all', 'prep'],
    ['prep', 'journey', 'featured', 'all'],
    ['journey', 'prep', 'featured', 'all'],
]);
?>

<section class="sec">
  <div class="wrap grid-2">
    <div>
      <h2><?= e($H('intro', ['من ' . $place . ' إلى دلهي للعلاج', 'السفر للعلاج في الهند من ' . $place, 'العلاج في الهند: الدليل للمرضى من ' . $place])) ?></h2>
      <p class="lede"><?= e($city['note']) ?> <?= e($route) ?></p>
      <?php if ($region || !empty($city['capital'])): ?>
        <p>تخدم هذه الصفحة المرضى من <?= e($place) ?><?= !empty($city['capital']) ? ' وعاصمتها ' . e($city['capital']) : '' ?><?= $region && $region !== $place ? ' وسائر مناطق ' . e($region) : '' ?>.</p>
      <?php endif; ?>
      <p><?= e($c['intro']) ?></p>
      <p><a href="<?= e(url_country($c)) ?>">دليل المرضى الكامل من <?= e($C) ?>: التأشيرة والرحلات والعلاجات ←</a></p>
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

<?php foreach ($order as $i => $name) { geo_section($i + 1, '', $sections[$name]); } ?>

<?php geo_lead_section($c, null, $city); ?>

<?php geo_faq($faqs, $H('faq', ['أسئلة المرضى من ' . $place, 'أسئلة شائعة من ' . $place, 'إجابات لأسئلة المرضى من ' . $place])); ?>

<?php if (count($c['cities']) > 1): ?>
<section class="sec">
  <div class="wrap">
    <h2>مناطق أخرى في <?= e($C) ?></h2>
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
