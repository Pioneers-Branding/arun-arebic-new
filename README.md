# Dr. Arun Saroha — PHP site

## Arab-patient pages (`/treatment-in-india...`)

723 server-rendered pages for patients from the 22 Arab countries — 22 country hubs, 550 treatment ×
country pages and 150 city / province pages. Unlike the canvas pages below, these are plain PHP: the full content,
meta tags and JSON-LD are in the first HTML response. Strategy and status: `docs/ARAB-SEO-PLAN.md`.

```bash
SITE_URL=http://localhost:8000 php tools/build-pages.php   # build pages with local links
php -S localhost:8000 tools/dev-router.php                 # preview; rebuild without SITE_URL before deploying
```

| What | Where |
|------|-------|
| Domain, phone, lead delivery, analytics IDs, indexing waves | `includes/geo-config.php` (or env vars of the same name) |
| Country names, cities, launch wave, intro copy | `data/countries.php` |
| Visa route, flights, Indian missions (researched, re-check every 6 months) | `data/country-facts.php` |
| Hospital stay, time in India, fit-to-fly, documents, cost factors | `data/treatment-travel.php` — **needs Dr. Saroha's review** |
| Treatment copy | `services-data.js` → run `node tools/export-services.mjs` to refresh `data/services.json` |
| Page templates (build source) | `templates/geo-*.php`, shared parts in `includes/geo-layout.php` |
| Lead form handler | `lead.php` → `/thank-you` |

**Live domain:** `https://xn------8yereac8dsaecth9swb6bxagcgf7a.com` (البروفيسور-د-أرون-ساروها.com),
served by LiteSpeed, so `.htaccess` does the routing. `SITE_URL` defaults to it; for local testing
run with `SITE_URL=http://localhost:8000` so links stay local.

**Leads:** on this host every submission is appended to `storage/leads.csv` (web access blocked,
git-ignored). Add a second channel so the team is notified instantly: `LEAD_WEBHOOK_URL`
(CRM / Google Sheets / Pabbly) or `LEAD_MAIL_ENABLED` + `LEAD_MAIL_TO` in `includes/geo-config.php`.
If no channel succeeds, the lead is written to the PHP error log as `[LEAD-UNDELIVERED]`.

**One complete, self-contained page per file in the root**, like the service pages:
`brain-tumor-surgery-iraq.php` → `/brain-tumor-surgery-iraq`, `treatment-in-india-iraq.php` → `/treatment-in-india-iraq`,
`treatment-in-india-iraq-basra.php` → `/treatment-in-india-iraq-basra`. Each file holds the full HTML (head,
content, structured data, form, footer) and loads nothing from `data/`, `includes/` or `templates/` at runtime —
only the stylesheet, images and fonts. Those folders are the **source**: edit them, then run
`php tools/build-pages.php` to regenerate all pages (it never touches files it did not generate).
Full URL list: `docs/page-list.csv` (`php tools/list-pages.php`).
All waves are indexed (`GEO_INDEX_WAVES` = `'1,2,3'`).

---

## Canvas pages

The Arabic (RTL) site converted from the original `.dc.html` design canvas to plain PHP
with shared includes and one external stylesheet.

## Run it

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>. On a real host, point the document root at this folder.

## Structure

```
index.php                  home page
services.php               services index (grouped: spine / brain)
<slug>.php                 25 service pages — each is 2 lines, naming its slug

includes/
  config.php               site constants, nav arrays, shared SVG icons, helpers
  header-link.php          everything inside <head>: meta, OG, fonts, CSS <link>
  header.php               <!DOCTYPE> … <head> … <body> + sticky site header
  footer.php               footer, mobile action bar, scripts, closing tags
  services-data.php        all 25 services (copy, images, FAQs) — single source
  home-data.php            home page content arrays
  service-page.php         the layout shared by every service page
  contact-form.php         appointment form markup
  contact-handler.php      appointment form POST validation / delivery

css/style.css              the whole design — no inline styles anywhere
js/main.js                 mobile menu, FAQ accordion, smooth anchors
assets/                    images (shared by both the PHP site and html/)

html/                      the ORIGINAL Claude Design canvas pages (28 × .dc.html)
support.js                 canvas runtime — loaded by html/*.dc.html as ../support.js
image-slot.js              canvas image-slot widget
services-data.js           canvas copy of the service data
```

`html/` holds the design source the PHP site was converted from. It is kept for reference
and is not part of the running site — nothing in the PHP site loads from it. Its three
runtime scripts stay at the root and the pages reach them with `../`. If you ever move
those scripts into `html/`, drop the `../` from the `<script src>` tags and from the
`assets/` paths in `services-data.js`.

> The canvas copy `services-data.js` uses `../assets/…` (its pages sit one level down);
> the PHP copy `includes/services-data.php` uses `assets/…` (its pages sit at the root).
> They are separate files — edit the PHP one to change the live site.

## How a page is built

```php
<?php
require_once __DIR__ . '/includes/config.php';

$page_title       = '...';   // optional, all have defaults
$page_description = '...';
$page_canonical   = '...';

require __DIR__ . '/includes/header.php';
?>
   ... page content ...
<?php require __DIR__ . '/includes/footer.php'; ?>
```

`header.php` pulls in `header-link.php`, which is where the stylesheet is attached:

```html
<link rel="stylesheet" href="/css/style.css">
```

Add another sheet for one page by setting `$extra_css = ['css/print.css'];` before
including `header.php`. Add a script the same way with `$extra_js`.

## Editing content

- **Navigation and footer links** — the `$NAV` and `$FOOTER_LINKS` arrays in `includes/config.php`.
- **Phone, WhatsApp, email, addresses, social** — constants at the top of `includes/config.php`.
- **Service copy, symptoms, FAQs** — `includes/services-data.php`. Adding an entry there
  plus a two-line `<slug>.php` is all a new service needs; it appears on `services.php`
  and in "related services" automatically.
- **Home page copy** — `includes/home-data.php`.

## Sub-folder installs

If the site does not sit at the web root, set the base path once:

```php
define('BASE_URL', '/drarunsaroha');   // includes/config.php
```

Every link and asset is built through `url()`, so nothing else needs changing.

## Appointment form

`includes/contact-handler.php` validates the submission (name, phone and country are
required; email is format-checked) and re-renders the form with the values kept and a
success or error message.

Email delivery is **off** by default so the form cannot fail on a host with no mail
transport. Turn it on in `includes/config.php`:

```php
define('MAIL_ENABLED', true);
define('MAIL_TO', 'drarunsaroha@gmail.com');
```

For production, prefer SMTP (PHPMailer or similar) over PHP's `mail()`, and add a
CSRF token and a spam check before going live. The uploaded-reports field is accepted
by the browser but is not yet stored server-side.
