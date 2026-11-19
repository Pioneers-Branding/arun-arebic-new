<?php
/**
 * Hub: /treatment-in-india — every Arab country, grouped by region.
 */

$path = url_hub();
$title = 'العلاج في الهند للمرضى العرب | جراحة المخ والأعصاب والعمود الفقري';
$desc = 'دليل المرضى من الدول العربية للعلاج في الهند مع د. أرون ساروهـا في مستشفى ماكس: التأشيرة الطبية، والرحلات إلى دلهي، ومدة الإقامة، ومراجعة التقارير قبل السفر.';

$evisaYes = array_filter(geo_countries(), fn($c) => ($c['facts']['evisa'] ?? '') === 'yes');
$evisaNo = array_filter(geo_countries(), fn($c) => ($c['facts']['evisa'] ?? '') === 'no');

$faqs = [
    ['هل أحتاج إلى تأشيرة طبية للعلاج في الهند؟',
     'نعم. حاملو جوازات ' . implode('، ', array_map(fn($c) => $c['name'], $evisaYes)) . ' يمكنهم التقدم للتأشيرة الطبية الإلكترونية عبر الإنترنت. أما حاملو جوازات ' . implode('، ', array_map(fn($c) => $c['name'], $evisaNo)) . ' فيتقدمون للتأشيرة الطبية عبر البعثة الهندية. ونوفّر في الحالتين خطاب المستشفى المطلوب.'],
    ['هل يمكن مراجعة تقاريري قبل السفر؟',
     'نعم، وهذه هي الخطوة الأولى دائماً. أرسل الأشعة والتقارير عبر واتساب، وتُرتب استشارة فيديو مع الدكتور أرون ساروهـا لتحديد ما إذا كان السفر ضرورياً.'],
    ['كم يرافقني من العائلة؟',
     'تسمح الهند عادةً بمرافقَين اثنين للمريض بتأشيرة مرافق طبي.'],
    ['أين يقع المستشفى؟',
     'يعمل الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . ' بفرعيه في جوروجرام ودواركا. ويقع فرع دواركا على مسافة قصيرة بالسيارة من مطار إنديرا غاندي الدولي في دلهي.'],
    ['هل أعرف التكلفة قبل السفر؟',
     'نعم. بعد مراجعة التقارير نرسل تقديراً مكتوباً يوضح الإجراء المقترح ومدة الإقامة والعوامل المؤثرة في التكلفة.'],
];

$page = [
    '@type' => 'MedicalWebPage',
    '@id' => abs_url($path) . '#page',
    'url' => abs_url($path),
    'name' => $title,
    'description' => $desc,
    'inLanguage' => 'ar',
    'dateModified' => GEO_CONTENT_REVIEWED,
    'author' => ['@id' => abs_url('/#physician')],
];
$physician = schema_physician() + ['areaServed' => array_values(array_map(fn($c) => ['@type' => 'Country', 'name' => $c['en']], geo_countries()))];

geo_head([
    'title' => $title,
    'description' => $desc,
    'path' => $path,
    'nav' => 'geo',
    'preload' => '/assets/hero-home.webp',
    'schema' => schema_graph([$page, $physician, schema_breadcrumbs([['الرئيسية', '/'], ['المرضى العرب', $path]]), schema_faq($faqs)]),
]);

geo_hero([
    'crumbs' => [['الرئيسية', '/'], ['المرضى العرب', null]],
    'tag' => '22 دولة عربية',
    'h1' => 'العلاج في الهند للمرضى العرب',
    'lead' => 'جراحة المخ والأعصاب والعمود الفقري مع الدكتور أرون ساروهـا في ' . HOSPITAL_NAME . '، نيودلهي. اختر بلدك لمعرفة التأشيرة الطبية والرحلات إلى دلهي ومدة الإقامة لكل علاج.',
    'bg' => '/assets/hero-home.webp',
    'wa' => wa_link(wa_text()),
    'facts' => [
        ['الخطوة الأولى', 'مراجعة التقارير عن بُعد'],
        ['قبل السفر', 'خطة وتقدير مكتوب'],
        ['التأشيرة', 'خطاب المستشفى للطلب'],
        ['بعد العودة', 'متابعة عن بُعد'],
    ],
]);
?>

<section class="sec" aria-labelledby="countries-h">
  <div class="wrap">
    <span class="sec__kicker">اختر بلدك</span>
    <h2 id="countries-h">دليل العلاج في الهند حسب البلد</h2>
    <div class="regions">
      <?php foreach (GEO_REGIONS as $rk => $rlabel): ?>
        <div>
          <h3 class="group-h"><?= e($rlabel) ?></h3>
          <ul class="tiles">
            <?php foreach (geo_countries() as $c): if ($c['region'] !== $rk) continue; ?>
              <li><a href="<?= e(url_country($c)) ?>">المرضى من <?= e($c['name']) ?><small><?= e(geo_visa_label($c)) ?> · <?= e(geo_nonstop($c) ? 'رحلات مباشرة' : 'رحلات بتوقف') ?></small></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec sec--alt" aria-labelledby="how-h">
  <div class="wrap">
    <h2 id="how-h">كيف تسير الرحلة العلاجية إلى الهند؟</h2>
    <ol class="steps">
      <li><b>أرسل التقارير</b><span>الأشعة وتقارير الطبيب المعالج عبر واتساب أو النموذج أدناه.</span></li>
      <li><b>استشارة فيديو</b><span>مع الدكتور أرون ساروهـا لتحديد الحاجة إلى العلاج أو الجراحة، وما إذا كان السفر ضرورياً.</span></li>
      <li><b>خطة مكتوبة</b><span>الإجراء المقترح، ومدة الإقامة في الهند، والتكاليف المتوقعة.</span></li>
      <li><b>التأشيرة والسفر</b><span>خطاب المستشفى للتأشيرة الطبية، وتنسيق الوصول إلى دلهي.</span></li>
      <li><b>العلاج والعودة والمتابعة</b><span>العلاج في <?= e(HOSPITAL_NAME) ?>، ثم متابعة عن بُعد بعد العودة.</span></li>
    </ol>
  </div>
</section>

<section class="sec" aria-labelledby="tx-h">
  <div class="wrap">
    <h2 id="tx-h">العلاجات والعمليات</h2>
    <?php foreach (['spine' => 'جراحة العمود الفقري', 'brain' => 'جراحة المخ والأعصاب'] as $cat => $label): ?>
      <h3 class="group-h"><?= e($label) ?></h3>
      <ul class="tiles">
        <?php foreach (geo_treatments($cat) as $t): ?>
          <li><a href="<?= e(url_service($t['slug'])) ?>"><?= e($t['name']) ?><small>الإقامة في الهند: <?= e($t['stay']) ?></small></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  </div>
</section>

<section class="sec sec--alt">
  <div class="wrap"><?php geo_doctor_strip(); ?></div>
</section>

<?php geo_lead_section(); ?>
<?php geo_faq($faqs); ?>
<?php geo_cta_band(); ?>
<?php geo_foot(); ?>
