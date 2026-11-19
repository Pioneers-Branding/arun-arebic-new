<?php
/**
 * Treatment × country page: /treatment-in-india/{country}/{treatment}
 * Expects $c (country) and $t (treatment) from geo.php.
 */

$svc = $t['svc'];
$path = url_ct($c, $t);
$cap = geo_capital_name($c);
$ns = geo_nonstop($c);
$hubs = geo_hubs($c);
$wa = wa_link(wa_text($c, $t));
$catLabel = $t['cat'] === 'spine' ? 'جراحة العمود الفقري' : 'جراحة المخ والأعصاب';

$title = geo_title($t['name'] . ' في الهند للمرضى من ' . $c['name']);
$desc = $t['name'] . ' في الهند للمرضى من ' . $c['name'] . ': مدة الإقامة، والتأشيرة الطبية، والطيران إلى دلهي، والتقارير المطلوبة. استشر د. أرون ساروهـا في مستشفى ماكس.';

/* ---------------------------------------------------------------- FAQ */
$flightAnswer = $ns
    ? 'نعم، ' . geo_flight_summary($c) . '. وتتغير جداول الطيران من موسم لآخر، لذا نراجع معك الخيارات المتاحة وقت الحجز.'
    : 'لا تتوفر حالياً رحلات مباشرة معروفة من ' . $c['name'] . ' إلى دلهي، ويسافر المرضى عادةً بتوقف واحد' . ($hubs ? ' عبر ' . implode(' أو ', array_slice($hubs, 0, 3)) : '') . '. نساعدك في اختيار رحلة مريحة تناسب حالتك، وفي طلب المساعدة أو الكرسي المتحرك من شركة الطيران عند الحاجة.';

$faqs = [
    ['كم يوماً يبقى المريض القادم من ' . $c['name'] . ' في الهند من أجل ' . $t['name'] . '؟',
     'تكون الإقامة الإجمالية في الهند عادةً ' . $t['stay'] . '، منها في المستشفى: ' . $t['hospital'] . '. وبالنسبة للعودة بالطائرة: ' . $t['fly'] . '. تُحدَّد المدة الدقيقة لحالتك بعد مراجعة التقارير.'],
    ['هل يمكنني الحصول على تأشيرة طبية هندية من ' . $c['name'] . '؟',
     geo_visa_summary($c) . '. ونوفّر خطاب المستشفى المطلوب بعد مراجعة تقاريرك وتأكيد خطة العلاج.'],
    ['هل توجد رحلات مباشرة من ' . $c['name'] . ' إلى دلهي؟', $flightAnswer],
    ['هل يمكن استشارة الدكتور قبل السفر من ' . $c['name'] . '؟',
     'نعم. أرسل ' . $t['docs'][0] . ' وبقية التقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا لتحديد ما إذا كانت حالتك تحتاج فعلاً إلى ' . $t['name'] . ' وما إذا كان السفر ضرورياً. ' . geo_time_sentence($c)],
    ['ما تكلفة ' . $t['name'] . ' في الهند للمرضى من ' . $c['name'] . '؟',
     'تختلف التكلفة من مريض لآخر، وأهم ما يحددها: ' . implode('، ', $t['cost']) . '. نرسل لك تقديراً مكتوباً بعد مراجعة تقاريرك وقبل أن تتخذ قرار السفر.'],
    ['هل يمكن أن يرافقني أحد من العائلة؟',
     'نعم، تسمح الهند عادةً بمرافقَين اثنين للمريض بتأشيرة مرافق طبي، ويُنصح بوجود مرافق خلال فترة التنويم والأيام الأولى بعد الخروج من المستشفى.'],
    ['كيف تتم المتابعة بعد العودة إلى ' . $c['name'] . '؟', $t['followup']],
];

/* ------------------------------------------------------------- schema */
$crumbs = [
    ['الرئيسية', '/'],
    ['المرضى العرب', url_hub()],
    [$c['name'], url_country($c)],
    [$t['name'], $path],
];
$page = [
    '@type' => 'MedicalWebPage',
    '@id' => abs_url($path) . '#page',
    'url' => abs_url($path),
    'name' => $title,
    'description' => $desc,
    'inLanguage' => 'ar',
    'dateModified' => GEO_CONTENT_REVIEWED,
    'about' => ['@type' => 'MedicalProcedure', 'name' => $t['name'], 'alternateName' => $t['kw']],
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
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', url_hub()], [$c['name'], url_country($c)], [$t['name'], null]],
    'tag' => $catLabel . ' · للمرضى من ' . $c['name'],
    'h1' => $t['name'] . ' في الهند للمرضى من ' . $c['name'],
    'lead' => $svc['lead'] . ' مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي — وتنسيق كامل للرحلة من ' . $c['name'] . '.',
    'bg' => $t['hero'],
    'wa' => $wa,
    'facts' => [
        ['التنويم في المستشفى', $t['hospital']],
        ['الإقامة في الهند', $t['stay']],
        ['الطيران إلى دلهي', geo_flight_summary($c)],
        ['التأشيرة', geo_visa_label($c)],
    ],
]);
?>

<section class="sec">
  <div class="wrap grid-2">
    <div>
      <h2><?= e($t['name']) ?> في الهند: ما الذي يحتاج المريض من <?= e($c['name']) ?> إلى معرفته؟</h2>
      <p class="lede">إذا كنت في <?= e($c['full']) ?> وتبحث عن <?= e(implode(' أو ', array_slice($t['kw'], 0, 3))) ?>، فهذه الصفحة تجمع ما تحتاجه قبل اتخاذ القرار: مدة الإقامة في الهند، والتأشيرة الطبية، والسفر إلى دلهي، والتقارير التي ترسلها مسبقاً.</p>
      <p><?= e($c['intro']) ?></p>
      <?php if (!empty($t['note'])): ?>
        <div class="note" role="note"><b>تنبيه مهم:</b> <?= e($t['note']) ?></div>
      <?php endif; ?>
      <p><a href="<?= e(url_service($t['slug'])) ?>">اقرأ الدليل الكامل عن <?= e($t['name']) ?>: الأعراض والتشخيص وخيارات العلاج ←</a></p>
    </div>
    <div class="card">
      <h3>متى تُعد <?= e($t['name']) ?> خياراً مطروحاً؟</h3>
      <?php if (!empty($svc['symptoms'])): ?>
        <p>من الأعراض التي تستدعي التقييم:</p>
        <ul class="checks">
          <?php foreach (array_slice($svc['symptoms'], 0, 5) as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($svc['when'])): ?><p><?= e($svc['when']) ?></p><?php endif; ?>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="journey-h">
  <div class="wrap">
    <span class="sec__kicker">من <?= e($c['name']) ?> إلى دلهي</span>
    <h2 id="journey-h">رحلتك العلاجية خطوة بخطوة</h2>
    <ol class="steps">
      <li><b>أرسل التقارير من <?= e($c['name']) ?></b><span>أرسل <?= e($t['docs'][0]) ?> وبقية التقارير عبر واتساب أو النموذج في هذه الصفحة.</span></li>
      <li><b>استشارة فيديو مع الدكتور أرون ساروهـا</b><span>لمناقشة حالتك والخيارات المتاحة. <?= e(geo_time_sentence($c)) ?></span></li>
      <li><b>خطة وتقدير مكتوب</b><span>الإجراء المقترح، ومدة الإقامة المتوقعة (<?= e($t['stay']) ?>)، والعوامل المؤثرة في التكلفة — قبل أن تحجز.</span></li>
      <li><b>التأشيرة الطبية</b><span><?= e(geo_visa_summary($c)) ?>. نرسل لك خطاب المستشفى اللازم.</span></li>
      <li><b>السفر إلى دلهي</b><span><?= e(geo_flight_summary($c)) ?>. ويقع فرع <?= e(HOSPITAL_NAME) ?> في دواركا على مسافة قصيرة من مطار دلهي الدولي.</span></li>
      <li><b>الدخول إلى المستشفى والعلاج</b><span>يُجرى العلاج في <?= e(HOSPITAL_NAME) ?> مع تنسيق بالعربية لك ولمرافقك طوال فترة التنويم.</span></li>
      <li><b>العودة إلى <?= e($c['name']) ?></b><span>بعد أن يسمح الجراح بالسفر بالطائرة — المدد المعتادة في الجدول أدناه.</span></li>
      <li><b>المتابعة من <?= e($c['name']) ?></b><span>عبر استشارات الفيديو والتقارير التي ترسلها بعد العودة، بالتنسيق مع طبيبك المحلي عند الحاجة.</span></li>
    </ol>
  </div>
</section>

<section class="sec" aria-labelledby="stay-h">
  <div class="wrap grid-2">
    <div>
      <h2 id="stay-h">كم ستبقى في الهند من أجل <?= e($t['name']) ?>؟</h2>
      <table class="tbl">
        <tr><th scope="row">التنويم في المستشفى</th><td><?= e($t['hospital']) ?></td></tr>
        <tr><th scope="row">الإقامة الإجمالية في الهند</th><td><?= e($t['stay']) ?></td></tr>
        <tr><th scope="row">الطيران إلى <?= e($c['name']) ?></th><td><?= e($t['fly']) ?></td></tr>
        <tr><th scope="row">المتابعة بعد العودة</th><td><?= e($t['followup']) ?></td></tr>
      </table>
      <p class="meta-line">مدد تقديرية للحالات المعتادة، وتُحدَّد لكل مريض بعد التقييم.</p>
    </div>
    <div>
      <h2>التقارير المطلوبة قبل السفر</h2>
      <ul class="checks">
        <?php foreach ($t['docs'] as $d): ?><li><?= e($d) ?></li><?php endforeach; ?>
        <li>صورة جواز السفر <?= e($c['adj']) ?> سارية المفعول (لخطاب المستشفى وطلب التأشيرة)</li>
      </ul>
      <p>يمكن إرسال التقارير بالعربية أو الإنجليزية<?= in_array($c['region'], ['maghreb'], true) || in_array($c['slug'], ['djibouti', 'comoros'], true) ? ' أو الفرنسية' : '' ?>، وسنخبرك إن احتاج أي منها إلى ترجمة.</p>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="cost-h">
  <div class="wrap grid-2">
    <div>
      <h2 id="cost-h">تكلفة <?= e($t['name']) ?> في الهند: ما الذي يحددها؟</h2>
      <p>لا نعطي سعراً واحداً قبل مراجعة الحالة، لأن التكلفة تتغير بحسب:</p>
      <ul class="checks">
        <?php foreach ($t['cost'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
      </ul>
      <p>بعد مراجعة تقاريرك نرسل تقديراً مكتوباً يمكنك مقارنته والتخطيط على أساسه قبل السفر من <?= e($c['name']) ?>.</p>
      <a class="btn btn--primary" href="#lead-form">اطلب تقديراً مكتوباً</a>
    </div>
    <div>
      <h2>التأشيرة الطبية لحاملي الجواز <?= e($c['adj']) ?></h2>
      <?php foreach (geo_visa_paragraphs($c) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" aria-labelledby="travel-h">
  <div class="wrap grid-2">
    <div>
      <h2 id="travel-h">السفر من <?= e($c['name']) ?> إلى دلهي</h2>
      <?php if ($ns): ?>
        <ul class="checks">
          <?php foreach ($ns as $r): ?>
            <li>من <?= e($r['city_ar'] ?? $r['city']) ?> (<?= e($r['airport']) ?>)<?= !empty($r['airlines']) ? ' مع ' . e(implode('، ', $r['airlines'])) : '' ?><?= !empty($r['hours']) ? ' — ' . e(geo_hours_phrase((float) $r['hours'])) : '' ?></li>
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
        <h3>البعثة الهندية في <?= e($c['name']) ?></h3>
        <p><?= e($m) ?></p>
      <?php endif; ?>
      <h3>فارق التوقيت</h3>
      <p><?= e(geo_time_sentence($c)) ?></p>
      <?php if ($c['cities']): ?>
        <h3>نخدم المرضى من كل مدن ومحافظات <?= e($c['name']) ?></h3>
        <p>
          <?php $links = []; foreach ($c['cities'] as $cs => $cy) { $links[] = '<a href="' . e(url_city($c, $cy + ['slug' => $cs])) . '">' . e($cy['name']) . '</a>'; } echo implode('، ', $links); ?>
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="sec sec--alt">
  <div class="wrap"><?php geo_doctor_strip(); ?></div>
</section>

<?php geo_lead_section($c, $t); ?>

<?php geo_faq($faqs, 'أسئلة المرضى من ' . $c['name'] . ' حول ' . $t['name']); ?>

<section class="sec" aria-labelledby="more-h">
  <div class="wrap">
    <h2 id="more-h">علاجات أخرى للمرضى من <?= e($c['name']) ?></h2>
    <?php geo_treatment_tiles($c, $t['slug']); ?>
    <h2 style="margin-top:36px"><?= e($t['name']) ?> للمرضى من دول أخرى</h2>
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
