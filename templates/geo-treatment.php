<?php
/**
 * Treatment × country page: /{treatment}-{country}
 * Expects $c (country) and $t (treatment) from tools/build-pages.php.
 *
 * Pages differ by real data (treatment family × the country's flight
 * situation × visa route × missions × cities) and, on top of that, by
 * page-keyed presentation choices (geo_pick / geo_subset): hero layout,
 * section order, headings, and which questions are answered.
 */

$svc = $t['svc'];
$path = url_ct($c, $t);
$key = $c['slug'] . '/' . $t['slug'];
$ns = geo_nonstop($c);
$hubs = geo_hubs($c);
$wa = wa_link(wa_text($c, $t));
$catLabel = $t['cat'] === 'spine' ? 'جراحة العمود الفقري' : 'جراحة المخ والأعصاب';
$family = geo_treatment_family($t['slug']);
$fclass = geo_flight_class($c);
$best = $ns ? array_reduce($ns, fn($a, $r) => !$a || $r['hours'] < $a['hours'] ? $r : $a) : null;
$T = $t['name'];
$C = $c['name'];

$title = geo_title($T . ' في الهند للمرضى من ' . $C);
$desc = $T . ' في الهند للمرضى من ' . $C . ': مدة الإقامة، والتأشيرة الطبية، والطيران إلى دلهي، والتقارير المطلوبة. استشر د. أرون ساروهـا في مستشفى ماكس.';

/* ------------------------------------------------ travel-home advice */
$advice = [['متى يُسمح بالسفر؟', $t['fly'] . '.']];
$advice = array_merge($advice, match ($family) {
    'cranial' => array_filter([
        ['قبل الطيران', 'بعد جراحات الدماغ يتأكد الجراح عادةً بالأشعة من زوال أي هواء متبقٍ داخل الجمجمة قبل السماح بالطيران، لأن تغيّر ضغط المقصورة قد يسبب أعراضاً.'],
        ['في حقيبة اليد', 'ملخص الخروج وتقرير العملية وقائمة الأدوية، وخاصة أدوية منع التشنجات إن وُصفت، بكمية تكفي الرحلة وما بعدها.'],
        $t['slug'] === 'hydrocephalus-treatment' ? ['الصمام', 'إذا رُكّب صمام قابل للبرمجة فاحمل بطاقته، واسأل الجراح عن الاحتياطات المتعلقة بالمغناطيس القوي.'] : null,
        $t['slug'] === 'skull-base-surgery' ? ['بعد الجراحة عبر الأنف', 'تجنّب نفخ الأنف بقوة والانحناء الشديد في الأسابيع الأولى، واتبع تعليمات الجراح قبل الطيران وأثناءه.'] : null,
    ]),
    'implant' => array_filter([
        ['تفتيش المطار', 'قد تُطلق البراغي والأقفاص المعدنية إنذار أجهزة التفتيش؛ احمل بطاقة الغرسة أو خطاباً من المستشفى.'],
        ['أثناء الرحلة', 'اختر مقعداً بجانب الممر، وقف وامشِ قليلاً كل ساعة تقريباً، واستخدم دعامة الظهر أو الرقبة إن وصفها الجراح.'],
        in_array($t['slug'], ['cervical-spine-surgery', 'atlantoaxial-dislocation'], true) ? ['دعامة الرقبة', 'إذا وُصف طوق للرقبة فارتدِه أثناء التنقل في المطارات وطوال الرحلة.'] : null,
    ]),
    'nerve' => [
        ['الذراع أثناء السفر', 'حافظ على الذراع في الحمالة أو الجبيرة حسب التعليمات، واطلب المساعدة في حمل الأمتعة.'],
        ['استمرار التأهيل', 'احمل برنامج العلاج الطبيعي مكتوباً لتبدأ متابعته مع أخصائي في ' . $C . ' فور العودة.'],
    ],
    default => [
        ['تعافٍ أسرع', 'التعافي بعد هذا النوع من العلاج أسرع عادةً، لكن تجنّب حمل الحقائب الثقيلة في الأسابيع الأولى واطلب المساعدة في الأمتعة.'],
        ['أثناء الرحلة', 'الحركة الخفيفة كل ساعة تقريباً تقلل التيبّس وألم الظهر خلال الرحلة.'],
    ],
});
$flightAdvice = match ($fclass) {
    'short' => ['مدة رحلة العودة', 'الرحلة المباشرة من دلهي إلى ' . $best['city_ar'] . ' تستغرق ' . geo_hours_phrase((float) $best['hours']) . '، وهي من أقصر رحلات العودة، ما يسهّل السفر بعد العلاج.'],
    'long' => ['مدة رحلة العودة', 'الرحلة المباشرة إلى ' . $best['city_ar'] . ' تستغرق ' . geo_hours_phrase((float) $best['hours']) . '؛ اشرب الماء بانتظام وتحرّك أثناء الرحلة، وقد يوصي الطبيب بجوارب ضاغطة.'],
    default => ['الترانزيت', 'لا تتوفر رحلة مباشرة إلى ' . $C . '، فاختر رحلة بأقصر ترانزيت ممكن' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 2)) : '') . '، واطلب كرسياً متحركاً في مطار الترانزيت عند الحاجة، وقد يوصي الطبيب بجوارب ضاغطة.'],
};
$advice[] = $flightAdvice;
if (preg_match('/[34] أسابيع|تطول/u', $t['stay'])) {
    $advice[] = ['إذا امتد العلاج', 'يمكن تمديد التأشيرة الطبية داخل الهند عبر مكتب تسجيل الأجانب (FRRO) بخطاب من المستشفى.'];
}
$companion = match (true) {
    in_array($t['slug'], ['scoliosis-treatment', 'hydrocephalus-treatment', 'brachial-plexus-surgery'], true)
        => 'إذا كان المريض طفلاً، يمكن أن يرافقه الوالدان معاً بتأشيرة المرافق الطبي، ونرسل خطاب المستشفى بأسمائهما.',
    in_array($t['slug'], ['spinal-stenosis-surgery', 'degenerative-disc-disease', 'stroke-management'], true)
        => 'كثير من مرضى هذه الحالة من كبار السن، لذا يُنصح بمرافق يساعد في التنقل داخل المطارات وخلال فترة التعافي.',
    default => 'تسمح الهند عادةً بمرافقَين اثنين للمريض بتأشيرة مرافق طبي، ووجود مرافق مفيد خلال التنويم والأيام الأولى بعد الخروج.',
};
$advice[] = ['المرافق', $companion];

/* ---------------------------------------------------------------- FAQ */
$flightAnswer = $ns
    ? 'نعم، ' . geo_flight_summary($c) . '. وتتغير جداول الطيران من موسم لآخر، لذا نراجع معك الخيارات المتاحة وقت الحجز.'
    : 'لا تتوفر حالياً رحلات مباشرة معروفة من ' . $C . ' إلى دلهي، ويسافر المرضى عادةً بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '') . '. نساعدك في اختيار رحلة مريحة تناسب حالتك.';
$pool = [
    'stay' => ['كم يوماً يبقى المريض القادم من ' . $C . ' في الهند من أجل ' . $T . '؟',
        'تكون الإقامة الإجمالية في الهند عادةً ' . $t['stay'] . '، منها في المستشفى: ' . $t['hospital'] . '. وبالنسبة للعودة بالطائرة: ' . $t['fly'] . '. تُحدَّد المدة الدقيقة لحالتك بعد مراجعة التقارير.'],
    'visa' => ['هل يمكنني الحصول على تأشيرة طبية هندية من ' . $C . '؟',
        geo_visa_summary($c) . '. ونوفّر خطاب المستشفى المطلوب بعد مراجعة تقاريرك وتأكيد خطة العلاج.'],
    'flights' => ['هل توجد رحلات مباشرة من ' . $C . ' إلى دلهي؟', $flightAnswer],
    'consult' => ['هل يمكن استشارة الدكتور قبل السفر من ' . $C . '؟',
        'نعم. أرسل ' . $t['docs'][0] . ' وبقية التقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا لتحديد ما إذا كانت حالتك تحتاج فعلاً إلى ' . $T . '. ' . geo_time_sentence($c)],
    'cost' => ['ما تكلفة ' . $T . ' في الهند للمرضى من ' . $C . '؟',
        'تختلف التكلفة من مريض لآخر، وأهم ما يحددها: ' . implode('، ', $t['cost']) . '. نرسل لك تقديراً مكتوباً بعد مراجعة تقاريرك وقبل أن تتخذ قرار السفر.'],
    'companion' => ['هل يمكن أن يرافقني أحد من العائلة؟', $companion],
    'followup' => ['كيف تتم المتابعة بعد العودة إلى ' . $C . '؟', $t['followup']],
    'docs' => ['ما التقارير التي أرسلها من ' . $C . ' لتقييم حالتي؟',
        'أرسل: ' . implode('، ', $t['docs']) . '، إضافة إلى صورة جواز السفر لإعداد خطاب المستشفى.'],
    'fly' => ['متى يمكنني الطيران إلى ' . $C . ' بعد ' . $T . '؟', $t['fly'] . '. ' . $flightAdvice[1]],
    'arabic' => ['هل يتوفر تواصل بالعربية خلال العلاج في الهند؟',
        'نعم، يتم التواصل مع المرضى من ' . $C . ' بالعربية منذ أول رسالة وطوال فترة العلاج والمتابعة.'],
    'distance' => ['أين يقع المستشفى بالنسبة لمطار دلهي؟',
        'يقع فرع ' . HOSPITAL_NAME . ' في دواركا على مسافة قصيرة بالسيارة من مطار إنديرا غاندي الدولي، وفرع جوروجرام قريب أيضاً.'],
];
$faqs = array_map(fn($k) => $pool[$k], geo_subset($key . '|faq', array_keys($pool), 7, ['stay', 'cost']));

/* ------------------------------------------------------------- schema */
$crumbs = [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$C, url_country($c)], [$T, $path]];
$page = [
    '@type' => 'MedicalWebPage',
    '@id' => abs_url($path) . '#page',
    'url' => abs_url($path),
    'name' => $title,
    'description' => $desc,
    'inLanguage' => 'ar',
    'dateModified' => GEO_CONTENT_REVIEWED,
    'about' => ['@type' => 'MedicalProcedure', 'name' => $T, 'alternateName' => $t['kw']],
    'audience' => ['@type' => 'PeopleAudience', 'geographicArea' => ['@type' => 'Country', 'name' => $c['en']]],
    'author' => ['@id' => abs_url('/#physician')],
    'isPartOf' => ['@type' => 'WebSite', 'url' => abs_url('/'), 'name' => SITE_NAME],
];

geo_head([
    'title' => $title,
    'description' => $desc,
    'path' => $path,
    'robots' => geo_wave_open($c) ? null : 'noindex, follow',
    'image' => $t['og'],
    'preload' => $t['hero'],
    'nav' => 'geo',
    'schema' => schema_graph([$page, schema_physician(), schema_breadcrumbs($crumbs), schema_faq($faqs)]),
]);
geo_body_data($c, $t);

geo_hero([
    'variant' => geo_pick($key . '|hero', ['overlay', 'split']),
    'alt' => $T . ' — الدكتور أرون ساروهـا، مستشفى ماكس نيودلهي',
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$C, url_country($c)], [$T, null]],
    'tag' => $catLabel . ' · للمرضى من ' . $C,
    'h1' => $T . ' في الهند للمرضى من ' . $C,
    'lead' => $svc['lead'] . ' مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي — وتنسيق كامل للرحلة من ' . $C . '.',
    'bg' => $t['hero'],
    'wa' => $wa,
    'cta_wa' => geo_pick($key . '|cta', ['استشارة عبر واتساب', 'اسأل عن حالتك عبر واتساب', 'تواصل معنا عبر واتساب']),
    'facts' => [
        ['التنويم في المستشفى', $t['hospital']],
        ['الإقامة في الهند', $t['stay']],
        ['الطيران إلى دلهي', geo_flight_summary($c)],
        ['التأشيرة', geo_visa_label($c)],
    ],
]);

/* --------------------------------------------------- page sections */
$H = static fn(string $slot, array $opts) => geo_pick($key . '|h|' . $slot, $opts);

$sections = [];

$sections['journey'] = function () use ($c, $t, $C, $T, $H) { ?>
  <div class="wrap">
    <span class="sec__kicker">من <?= e($C) ?> إلى دلهي</span>
    <h2 id="journey-h"><?= e($H('journey', ['رحلتك العلاجية خطوة بخطوة', 'من ' . $C . ' إلى دلهي: مراحل الرحلة', 'كيف تسير رحلة العلاج من ' . $C . '؟'])) ?></h2>
    <ol class="steps">
      <li><b>أرسل التقارير من <?= e($C) ?></b><span>أرسل <?= e($t['docs'][0]) ?> وبقية التقارير عبر واتساب أو النموذج في هذه الصفحة.</span></li>
      <li><b>استشارة فيديو مع الدكتور أرون ساروهـا</b><span>لمناقشة حالتك والخيارات المتاحة. <?= e(geo_time_sentence($c)) ?></span></li>
      <li><b>خطة وتقدير مكتوب</b><span>الإجراء المقترح، ومدة الإقامة المتوقعة (<?= e($t['stay']) ?>)، والعوامل المؤثرة في التكلفة — قبل أن تحجز.</span></li>
      <li><b>التأشيرة الطبية</b><span><?= e(geo_visa_summary($c)) ?>. نرسل لك خطاب المستشفى اللازم.</span></li>
      <li><b>السفر إلى دلهي</b><span><?= e(geo_flight_summary($c)) ?>. ويقع فرع <?= e(HOSPITAL_NAME) ?> في دواركا على مسافة قصيرة من مطار دلهي الدولي.</span></li>
      <li><b>الدخول إلى المستشفى والعلاج</b><span>يُجرى العلاج في <?= e(HOSPITAL_NAME) ?> مع تنسيق بالعربية لك ولمرافقك طوال فترة التنويم.</span></li>
      <li><b>العودة إلى <?= e($C) ?></b><span>بعد أن يسمح الجراح بالسفر بالطائرة — راجع نصائح رحلة العودة في هذه الصفحة.</span></li>
      <li><b>المتابعة من <?= e($C) ?></b><span>عبر استشارات الفيديو والتقارير التي ترسلها بعد العودة، بالتنسيق مع طبيبك المحلي عند الحاجة.</span></li>
    </ol>
  </div>
<?php };

$sections['stay'] = function () use ($c, $t, $C, $T, $H) { ?>
  <div class="wrap grid-2">
    <div>
      <h2 id="stay-h"><?= e($H('stay', ['كم ستبقى في الهند من أجل ' . $T . '؟', 'مدة الإقامة في الهند ل' . $T, 'المدة المتوقعة للعلاج والإقامة في دلهي'])) ?></h2>
      <table class="tbl">
        <tr><th scope="row">التنويم في المستشفى</th><td><?= e($t['hospital']) ?></td></tr>
        <tr><th scope="row">الإقامة الإجمالية في الهند</th><td><?= e($t['stay']) ?></td></tr>
        <tr><th scope="row">الطيران إلى <?= e($C) ?></th><td><?= e($t['fly']) ?></td></tr>
        <tr><th scope="row">المتابعة بعد العودة</th><td><?= e($t['followup']) ?></td></tr>
      </table>
      <p class="meta-line">مدد تقديرية للحالات المعتادة، وتُحدَّد لكل مريض بعد التقييم.</p>
    </div>
    <div>
      <h2><?= e($H('docs', ['التقارير المطلوبة قبل السفر', 'ماذا ترسل من ' . $C . ' قبل السفر؟', 'المستندات التي نحتاجها لتقييم حالتك'])) ?></h2>
      <ul class="checks">
        <?php foreach ($t['docs'] as $d): ?><li><?= e($d) ?></li><?php endforeach; ?>
        <li>صورة جواز السفر <?= e($c['adj']) ?> سارية المفعول (لخطاب المستشفى وطلب التأشيرة)</li>
      </ul>
      <p>يمكن إرسال التقارير بالعربية أو الإنجليزية<?= $c['region'] === 'maghreb' || in_array($c['slug'], ['djibouti', 'comoros'], true) ? ' أو الفرنسية' : '' ?>، وسنخبرك إن احتاج أي منها إلى ترجمة.</p>
    </div>
  </div>
<?php };

$sections['cost'] = function () use ($c, $t, $C, $T, $H) { ?>
  <div class="wrap grid-2">
    <div>
      <h2 id="cost-h"><?= e($H('cost', ['تكلفة ' . $T . ' في الهند: ما الذي يحددها؟', 'ما الذي يؤثر في تكلفة ' . $T . '؟'])) ?></h2>
      <p>لا نعطي سعراً واحداً قبل مراجعة الحالة، لأن التكلفة تتغير بحسب:</p>
      <ul class="checks">
        <?php foreach ($t['cost'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
      </ul>
      <p>بعد مراجعة تقاريرك نرسل تقديراً مكتوباً يمكنك مقارنته والتخطيط على أساسه قبل السفر من <?= e($C) ?>.</p>
      <a class="btn btn--primary" href="#lead-form">اطلب تقديراً مكتوباً</a>
    </div>
    <div>
      <h2><?= e($H('visa', ['التأشيرة الطبية لحاملي الجواز ' . $c['adj'], 'تأشيرة العلاج في الهند للمرضى من ' . $C])) ?></h2>
      <?php foreach (geo_visa_paragraphs($c) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
    </div>
  </div>
<?php };

$sections['travel'] = function () use ($c, $C, $H, $ns, $hubs) { ?>
  <div class="wrap grid-2">
    <div>
      <h2 id="travel-h"><?= e($H('travel', ['السفر من ' . $C . ' إلى دلهي', 'الرحلات من ' . $C . ' إلى دلهي'])) ?></h2>
      <?php if ($ns): ?>
        <ul class="checks">
          <?php foreach ($ns as $r): ?>
            <li>من <?= e($r['city_ar']) ?> (<?= e($r['airport']) ?>)<?= !empty($r['airlines']) ? ' مع ' . e(implode('، ', $r['airlines'])) : '' ?><?= !empty($r['hours']) ? ' — ' . e(geo_hours_phrase((float) $r['hours'])) : '' ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p>لا تتوفر حالياً رحلات مباشرة معروفة إلى دلهي، ويسافر المرضى عادةً بتوقف واحد<?= $hubs ? ' عبر ' . e(implode(' أو ', $hubs)) : '' ?>.</p>
      <?php endif; ?>
      <p>تصل الرحلات الدولية إلى مطار إنديرا غاندي الدولي في دلهي (DEL)، ويقع فرع <?= e(HOSPITAL_NAME) ?> في دواركا على مسافة قصيرة منه بالسيارة، وفرع جوروجرام على مسافة قريبة أيضاً.</p>
      <p class="meta-line">جداول الطيران تتغير؛ تحقق من شركة الطيران قبل الحجز.</p>
    </div>
    <div>
      <?php if ($m = geo_missions_sentence($c)): ?>
        <h3>البعثة الهندية في <?= e($C) ?></h3>
        <p><?= e($m) ?></p>
      <?php endif; ?>
      <h3>فارق التوقيت</h3>
      <p><?= e(geo_time_sentence($c)) ?></p>
      <?php if ($c['cities']): ?>
        <h3>نخدم المرضى من كل مدن ومحافظات <?= e($C) ?></h3>
        <p><?php $links = []; foreach ($c['cities'] as $cs => $cy) { $links[] = '<a href="' . e(url_city($c, $cy + ['slug' => $cs])) . '">' . e($cy['name']) . '</a>'; } echo implode('، ', $links); ?></p>
      <?php endif; ?>
    </div>
  </div>
<?php };

$sections['home'] = function () use ($C, $T, $H, $advice) { ?>
  <div class="wrap">
    <h2 id="home-h"><?= e($H('home', ['العودة إلى ' . $C . ' بعد ' . $T . ': نصائح السفر', 'رحلة العودة بعد ' . $T, 'قبل رحلة العودة إلى ' . $C])) ?></h2>
    <div class="advice">
      <?php foreach ($advice as [$h, $p]): ?><div><h3><?= e($h) ?></h3><p><?= e($p) ?></p></div><?php endforeach; ?>
    </div>
    <p class="meta-line">إرشادات عامة؛ يحدد الجراح ما يناسب حالتك قبل الخروج من المستشفى.</p>
  </div>
<?php };

$order = geo_pick($key . '|order', [
    ['journey', 'stay', 'home', 'cost', 'travel'],
    ['stay', 'cost', 'journey', 'travel', 'home'],
    ['cost', 'journey', 'home', 'stay', 'travel'],
    ['journey', 'travel', 'stay', 'home', 'cost'],
]);
?>

<section class="sec">
  <div class="wrap grid-2">
    <div>
      <h2><?= e($H('intro', [$T . ' في الهند: ما الذي يحتاج المريض من ' . $C . ' إلى معرفته؟', 'دليل المرضى من ' . $C . ' حول ' . $T . ' في الهند', $T . ' للمرضى القادمين من ' . $C . ': نظرة قبل القرار'])) ?></h2>
      <p class="lede">إذا كنت في <?= e($c['full']) ?> وتبحث عن <?= e(implode(' أو ', geo_subset($key . '|kw', $t['kw'], 3))) ?>، فهذه الصفحة تجمع ما تحتاجه قبل اتخاذ القرار: مدة الإقامة في الهند، والتأشيرة الطبية، والسفر إلى دلهي، والتقارير التي ترسلها مسبقاً.</p>
      <p><?= e($c['intro']) ?></p>
      <?php if (!empty($t['note'])): ?>
        <div class="note" role="note"><b>تنبيه مهم:</b> <?= e($t['note']) ?></div>
      <?php endif; ?>
      <p><a href="<?= e(url_service($t['slug'])) ?>">اقرأ الدليل الكامل عن <?= e($T) ?>: الأعراض والتشخيص وخيارات العلاج ←</a></p>
    </div>
    <div class="card">
      <h3>متى تُعد <?= e($T) ?> خياراً مطروحاً؟</h3>
      <?php if (!empty($svc['symptoms'])): ?>
        <p>من الأعراض التي تستدعي التقييم:</p>
        <ul class="checks">
          <?php foreach (geo_subset($key . '|sym', $svc['symptoms'], 5) as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($svc['when'])): ?><p><?= e($svc['when']) ?></p><?php endif; ?>
    </div>
  </div>
</section>

<?php foreach ($order as $i => $name) { geo_section($i + 1, '', $sections[$name]); } ?>

<section class="sec<?= count($order) % 2 ? '' : ' sec--alt' ?>">
  <div class="wrap"><?php geo_doctor_strip(); ?></div>
</section>

<?php geo_lead_section($c, $t); ?>

<?php geo_faq($faqs, $H('faq', ['أسئلة المرضى من ' . $C . ' حول ' . $T, 'أسئلة شائعة من ' . $C, 'إجابات لأسئلة المرضى من ' . $C])); ?>

<section class="sec" aria-labelledby="more-h">
  <div class="wrap">
    <h2 id="more-h">علاجات أخرى للمرضى من <?= e($C) ?></h2>
    <?php geo_treatment_tiles($c, $t['slug']); ?>
    <h2 style="margin-top:36px"><?= e($T) ?> للمرضى من دول أخرى</h2>
    <ul class="tiles">
      <?php foreach (geo_related_countries($c) as $rc): ?>
        <li><a href="<?= e(url_ct($rc, $t)) ?>">من <?= e($rc['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <p class="meta-line">آخر تحديث: <?= e(GEO_CONTENT_REVIEWED) ?></p>
  </div>
</section>

<?php geo_cta_band($c, $t); ?>
<?php geo_foot(['country' => $c, 'treatment' => $t]); ?>
