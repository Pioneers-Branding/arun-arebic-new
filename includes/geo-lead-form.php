<?php
/**
 * Consultation form. Posts to /lead (lead.php). Country, city and treatment
 * are pre-selected from the page so every lead arrives attributed.
 */

require_once __DIR__ . '/geo-layout.php';

function geo_lead_section(?array $c = null, ?array $t = null, ?array $city = null): void
{
    $heading = $t ? 'احجز استشارتك حول ' . $t['name'] : 'احجز استشارتك مع الدكتور أرون ساروهـا';
    $page = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    ?>
<section class="sec lead" id="lead-form" aria-labelledby="lead-h">
  <div class="wrap lead__grid">
    <div>
      <span class="sec__kicker">الخطوة الأولى</span>
      <h2 id="lead-h"><?= e($heading) ?></h2>
      <p class="lede">أرسل بياناتك ووصفاً مختصراً لحالتك، وسيتواصل معك فريق الدكتور أرون ساروهـا<?= $c ? ' بما يناسب توقيت ' . e($c['name']) : '' ?> لطلب التقارير والأشعة وترتيب الاستشارة.</p>
      <ul class="checks">
        <li>مراجعة التقارير والأشعة قبل أي قرار بالسفر</li>
        <li>استشارة فيديو مع الدكتور عند الحاجة</li>
        <li>خطة مكتوبة: الإجراء المقترح ومدة الإقامة والتكاليف المتوقعة</li>
        <li>خطاب المستشفى المطلوب للتأشيرة الطبية</li>
      </ul>
      <div class="contact-list">
        <a href="<?= e(wa_link(wa_text($c, $t, $city))) ?>" data-track="whatsapp"><span style="color:#20b858"><?= ICON_WA ?></span> أرسل التقارير عبر واتساب</a>
        <a href="tel:<?= e(PHONE_E164) ?>" data-track="call"><span style="color:#1466b8"><?= ICON_PHONE ?></span> <span class="ltr"><?= e(PHONE_DISPLAY) ?></span></a>
      </div>
    </div>

    <form class="form" method="post" action="/lead" data-lead>
      <div class="alert" role="alert" id="lead-error" hidden>تعذّر إرسال الطلب. تأكد من كتابة الاسم ورقم الهاتف، أو راسلنا مباشرة عبر واتساب.</div>
      <script>if (/[?&]lead_error=/.test(location.search)) document.getElementById('lead-error').hidden = false;</script>
      <div class="form__row">
        <label class="field"><span>الاسم الكامل <em>*</em></span>
          <input type="text" name="name" required maxlength="120" autocomplete="name">
        </label>
        <label class="field"><span>الهاتف / واتساب <em>*</em></span>
          <input type="tel" name="phone" required maxlength="30" dir="ltr" autocomplete="tel" placeholder="<?= e($c['dial'] ?? '+') ?> ..." value="<?= e($c['dial'] ?? '') ?>">
        </label>
      </div>
      <div class="form__row">
        <label class="field"><span>الدولة <em>*</em></span>
          <select name="country" required>
            <option value="">اختر الدولة</option>
            <?php foreach (geo_countries() as $slug => $cc): ?>
              <option value="<?= e($slug) ?>"<?= ($c['slug'] ?? '') === $slug ? ' selected' : '' ?>><?= e($cc['name']) ?></option>
            <?php endforeach; ?>
            <option value="other">دولة أخرى</option>
          </select>
        </label>
        <label class="field">المدينة
          <input type="text" name="city" maxlength="80" autocomplete="address-level2" value="<?= e($city['name'] ?? '') ?>">
        </label>
      </div>
      <label class="field">الحالة أو العلاج المطلوب
        <select name="treatment">
          <option value="">لست متأكداً — أحتاج إلى تقييم</option>
          <?php foreach (geo_treatments() as $slug => $tt): ?>
            <option value="<?= e($slug) ?>"<?= ($t['slug'] ?? '') === $slug ? ' selected' : '' ?>><?= e($tt['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">وصف مختصر للحالة
        <textarea name="message" rows="3" maxlength="2000" placeholder="الأعراض، ومدتها، والتشخيص أو العلاج السابق إن وُجد"></textarea>
      </label>
      <fieldset class="radios">
        <legend>طريقة التواصل المفضلة</legend>
        <label><input type="radio" name="contact_via" value="whatsapp" checked> <span>واتساب</span></label>
        <label><input type="radio" name="contact_via" value="call"> <span>اتصال</span></label>
        <label><input type="radio" name="contact_via" value="email"> <span>بريد إلكتروني</span></label>
      </fieldset>
      <label class="field">البريد الإلكتروني (اختياري)
        <input type="email" name="email" maxlength="160" dir="ltr" autocomplete="email">
      </label>

      <input type="hidden" name="page" value="<?= e($page) ?>">
      <input type="hidden" name="ts" value="<?= time() ?>">
      <?php foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'landing', 'referrer'] as $k): ?>
        <input type="hidden" name="attr_<?= $k ?>" value="">
      <?php endforeach; ?>
      <label class="hp" aria-hidden="true">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>

      <button class="btn btn--primary" type="submit">إرسال طلب الاستشارة</button>
      <p class="form__fine">بياناتك سرية وتُستخدم فقط للتواصل بشأن استشارتك الطبية. يمكنك إرسال التقارير والأشعة عبر واتساب بعد الإرسال.</p>
    </form>
  </div>
</section>
<?php
}
