<?php
/**
 * Verified travel facts per country, researched 2026-11-19 from the official
 * India e-Visa portal (indianvisaonline.gov.in), Indian mission websites,
 * airline route announcements and Delhi airport destination lists.
 * Sources are kept in docs/country-facts-sources.json.
 *
 *   evisa        yes | no | unknown — e-Medical / e-Medical Attendant eligibility
 *   visa_label   optional short label override (hero fact)
 *   visa_summary optional one-line override (used where sources conflict)
 *   visa_notes   country-specific sentence appended to the visa section
 *   flights      nonstop: airport, city_ar, airlines (Arabic), hours
 *                via_hubs: usual one-stop connections (Arabic)
 *                Routes marked low-confidence in research are left out.
 *   missions     embassy (city), consulates (cities), apply_at (where a
 *                non-e-Visa patient applies, if not "the embassy in X"),
 *                note, or text (full custom sentence for unusual set-ups)
 *
 * RE-CHECK every 6 months: visa lists and air routes change often.
 */

return [

'saudi-arabia' => [
    'evisa' => 'unknown',
    'visa_label' => 'نتحقق من المسار وقت التقديم',
    'visa_summary' => 'أعلنت سفارة الهند في الرياض إتاحة التأشيرة الطبية الإلكترونية للمواطنين السعوديين، لكن القائمة الرسمية لا تُظهر السعودية حالياً، لذا نتحقق معك من المسار المتاح وقت التقديم',
    'visa_notes' => 'أعلنت سفارة الهند في الرياض استئناف التأشيرة الإلكترونية (ومنها التأشيرة الطبية) للمواطنين السعوديين في مارس 2023، غير أن قائمة الدول المؤهلة على البوابة الرسمية لا تتضمن السعودية وقت آخر تحديث لهذه الصفحة. لذلك نتحقق معك قبل التقديم: إما التأشيرة الطبية الإلكترونية، أو التأشيرة الطبية عبر السفارة في الرياض أو القنصلية العامة في جدة.',
    'flights' => [
        'nonstop' => [
            ['airport' => 'RUH', 'city_ar' => 'الرياض', 'airlines' => ['الخطوط السعودية', 'طيران الهند', 'إنديجو', 'طيران ناس', 'طيران الهند إكسبريس'], 'hours' => 4],
            ['airport' => 'JED', 'city_ar' => 'جدة', 'airlines' => ['الخطوط السعودية', 'طيران الهند', 'إنديجو'], 'hours' => 5],
            ['airport' => 'DMM', 'city_ar' => 'الدمام', 'airlines' => ['إنديجو', 'طيران الهند إكسبريس'], 'hours' => 3.7],
        ],
        'via_hubs' => ['دبي', 'الدوحة', 'أبوظبي'],
    ],
    'missions' => ['embassy' => 'الرياض', 'consulates' => ['جدة']],
],

'uae' => [
    'evisa' => 'yes',
    'visa_notes' => 'ويمكن لحاملي الجواز الإماراتي الذين سبق أن حصلوا على تأشيرة هندية الاستفادة من التأشيرة عند الوصول، لكن التأشيرة الطبية الإلكترونية تبقى المسار الأوضح لرحلات العلاج. أما المقيمون في الإمارات من جنسيات أخرى فيتحدد مسارهم حسب جواز سفرهم.',
    'flights' => [
        'nonstop' => [
            ['airport' => 'DXB', 'city_ar' => 'دبي', 'airlines' => ['طيران الإمارات', 'فلاي دبي', 'طيران الهند', 'إنديجو'], 'hours' => 3.3],
            ['airport' => 'AUH', 'city_ar' => 'أبوظبي', 'airlines' => ['الاتحاد للطيران', 'طيران الهند إكسبريس'], 'hours' => 3.3],
            ['airport' => 'SHJ', 'city_ar' => 'الشارقة', 'airlines' => ['العربية للطيران', 'طيران الهند إكسبريس'], 'hours' => 3.3],
        ],
        'via_hubs' => [],
    ],
    'missions' => ['embassy' => 'أبوظبي', 'consulates' => ['دبي']],
],

'qatar' => [
    'evisa' => 'yes',
    'visa_notes' => 'استُؤنفت التأشيرة الإلكترونية للمواطنين القطريين في فبراير 2025. أما المقيمون في قطر من جنسيات أخرى فيتحدد مسارهم حسب جواز سفرهم.',
    'flights' => [
        'nonstop' => [
            ['airport' => 'DOH', 'city_ar' => 'الدوحة', 'airlines' => ['الخطوط الجوية القطرية', 'طيران الهند', 'إنديجو'], 'hours' => 3.7],
        ],
        'via_hubs' => [],
    ],
    'missions' => ['embassy' => 'الدوحة'],
],

'kuwait' => [
    'evisa' => 'yes',
    'visa_notes' => 'أُتيحت التأشيرة الإلكترونية للمواطنين الكويتيين في يوليو 2025. أما المقيمون في الكويت من جنسيات أخرى فيتحدد مسارهم حسب جواز سفرهم.',
    'flights' => [
        'nonstop' => [
            ['airport' => 'KWI', 'city_ar' => 'الكويت', 'airlines' => ['الخطوط الجوية الكويتية', 'طيران الجزيرة', 'إنديجو', 'طيران الهند إكسبريس'], 'hours' => 3.8],
        ],
        'via_hubs' => [],
    ],
    'missions' => ['embassy' => 'مدينة الكويت'],
],

'bahrain' => [
    'evisa' => 'yes',
    'visa_notes' => 'أُتيحت التأشيرة الإلكترونية للمواطنين البحرينيين في يوليو 2025.',
    'flights' => [
        'nonstop' => [
            ['airport' => 'BAH', 'city_ar' => 'البحرين', 'airlines' => ['طيران الخليج'], 'hours' => 4],
        ],
        'via_hubs' => [],
    ],
    'missions' => ['embassy' => 'المنامة'],
],

'oman' => [
    'evisa' => 'yes',
    'flights' => [
        'nonstop' => [
            ['airport' => 'MCT', 'city_ar' => 'مسقط', 'airlines' => ['الطيران العُماني'], 'hours' => 3],
        ],
        'via_hubs' => [],
    ],
    'missions' => ['embassy' => 'مسقط'],
],

'yemen' => [
    'evisa' => 'no',
    'visa_notes' => 'افتتحت الهند في أكتوبر 2025 مكتباً قنصلياً في عدن لتسهيل الخدمات القنصلية، ومنها تأشيرات المرضى اليمنيين. وإذا كنت مقيماً في دولة أخرى، فيمكنك عادةً التقديم لدى البعثة الهندية في بلد إقامتك.',
    'flights' => [
        'nonstop' => [],
        'via_hubs' => ['القاهرة', 'جدة', 'الرياض', 'أديس أبابا'],
    ],
    'missions' => [
        'apply_at' => 'المكتب القنصلي الهندي في عدن',
        'consulates' => ['عدن'],
        'text' => 'لا تعمل سفارة الهند في صنعاء حالياً، ويتولى سفير الهند لدى اليمن مهامه من الرياض. وفي أكتوبر 2025 افتتحت الهند مكتباً تمثيلياً وقنصلياً في عدن.',
    ],
],

'iraq' => [
    'evisa' => 'no',
    'flights' => [
        'nonstop' => [
            ['airport' => 'BGW', 'city_ar' => 'بغداد', 'airlines' => ['الخطوط الجوية العراقية'], 'hours' => 4.2],
            ['airport' => 'BSR', 'city_ar' => 'البصرة', 'airlines' => ['الخطوط الجوية العراقية'], 'hours' => 3.8],
        ],
        'via_hubs' => ['دبي', 'الدوحة', 'إسطنبول'],
    ],
    'missions' => ['embassy' => 'بغداد', 'consulates' => ['أربيل']],
],

'jordan' => [
    'evisa' => 'yes',
    'flights' => [
        'nonstop' => [],
        'via_hubs' => ['دبي', 'الدوحة', 'أبوظبي', 'القاهرة'],
    ],
    'missions' => ['embassy' => 'عمّان'],
],

'lebanon' => [
    'evisa' => 'no',
    'flights' => ['nonstop' => [], 'via_hubs' => ['دبي', 'الدوحة', 'أبوظبي', 'القاهرة']],
    'missions' => ['embassy' => 'بيروت'],
],

'syria' => [
    'evisa' => 'no',
    'visa_notes' => 'وإذا كنت مقيماً في دولة أخرى، فيمكنك عادةً التقديم لدى البعثة الهندية في بلد إقامتك.',
    'flights' => ['nonstop' => [], 'via_hubs' => ['دبي', 'الشارقة', 'الدوحة', 'أبوظبي']],
    'missions' => ['embassy' => 'دمشق'],
],

'palestine' => [
    'evisa' => 'yes',
    'flights' => ['nonstop' => [], 'via_hubs' => ['عمّان', 'دبي', 'الدوحة', 'القاهرة']],
    'missions' => ['text' => 'تمثّل الهندَ في فلسطين مكتبٌ تمثيلي في رام الله.'],
],

'egypt' => [
    'evisa' => 'no',
    'flights' => [
        'nonstop' => [
            ['airport' => 'CAI', 'city_ar' => 'القاهرة', 'airlines' => ['مصر للطيران'], 'hours' => 5.5],
        ],
        'via_hubs' => ['دبي', 'الدوحة', 'أبوظبي'],
    ],
    'missions' => ['embassy' => 'القاهرة'],
],

'sudan' => [
    'evisa' => 'no',
    'visa_notes' => 'وإذا كنت مقيماً حالياً في دولة أخرى مثل مصر أو إحدى دول الخليج، فيمكنك عادةً التقديم لدى البعثة الهندية في بلد إقامتك.',
    'flights' => ['nonstop' => [], 'via_hubs' => ['الدوحة', 'القاهرة', 'جدة', 'أديس أبابا']],
    'missions' => ['embassy' => 'بورتسودان', 'note' => 'تعمل السفارة مؤقتاً من بورتسودان منذ مايو 2023 بعد انتقالها من الخرطوم.'],
],

'somalia' => [
    'evisa' => 'no',
    'visa_notes' => 'ويمكن للصوماليين المقيمين في دول أخرى التقديم عادةً لدى البعثة الهندية في بلد الإقامة.',
    'flights' => ['nonstop' => [], 'via_hubs' => ['أديس أبابا', 'إسطنبول', 'مسقط', 'القاهرة']],
    'missions' => [
        'apply_at' => 'المفوضية العليا للهند في نيروبي (كينيا)',
        'text' => 'لا توجد بعثة هندية مقيمة في الصومال حالياً، وتتولى المفوضية العليا للهند في نيروبي شؤون الصومال.',
    ],
],

'djibouti' => [
    'evisa' => 'yes',
    'flights' => ['nonstop' => [], 'via_hubs' => ['أديس أبابا', 'دبي', 'إسطنبول', 'القاهرة']],
    'missions' => ['embassy' => 'جيبوتي'],
],

'comoros' => [
    'evisa' => 'yes',
    'flights' => ['nonstop' => [], 'via_hubs' => ['أديس أبابا']],
    'missions' => ['text' => 'لا توجد سفارة هندية مقيمة في جزر القمر، وتتولى سفارة الهند في أنتاناناريفو (مدغشقر) شؤونها، مع وجود قنصل فخري للهند في موروني.'],
],

'libya' => [
    'evisa' => 'no',
    'flights' => ['nonstop' => [], 'via_hubs' => ['إسطنبول', 'القاهرة', 'دبي']],
    'missions' => ['embassy' => 'طرابلس', 'note' => 'أُعيد افتتاح السفارة في طرابلس في يوليو 2024.'],
],

'tunisia' => [
    'evisa' => 'no',
    'flights' => ['nonstop' => [], 'via_hubs' => ['الدوحة', 'دبي', 'أبوظبي', 'إسطنبول']],
    'missions' => ['embassy' => 'تونس العاصمة'],
],

'algeria' => [
    'evisa' => 'no',
    'flights' => ['nonstop' => [], 'via_hubs' => ['الدوحة', 'إسطنبول', 'دبي', 'القاهرة']],
    'missions' => ['embassy' => 'الجزائر العاصمة'],
],

'morocco' => [
    'evisa' => 'yes',
    'visa_notes' => 'أُضيف المغرب إلى قائمة التأشيرة الإلكترونية الهندية في يناير 2024.',
    'flights' => ['nonstop' => [], 'via_hubs' => ['الدوحة', 'دبي', 'أبوظبي', 'جدة']],
    'missions' => ['embassy' => 'الرباط'],
],

'mauritania' => [
    'evisa' => 'yes',
    'visa_notes' => 'أُضيفت موريتانيا إلى قائمة التأشيرة الإلكترونية الهندية في عام 2025.',
    'flights' => ['nonstop' => [], 'via_hubs' => ['إسطنبول']],
    'missions' => ['embassy' => 'نواكشوط'],
],

];
