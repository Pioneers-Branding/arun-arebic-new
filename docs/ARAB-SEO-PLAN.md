# Arab Patient Lead-Generation Plan — Country, City & Treatment Pages

Goal: rank in Arabic search for "treatment in India" queries from every Arab country and turn that
traffic into consultation leads (WhatsApp, call, form) for Dr. Arun Saroha's medical-tourism desk.

---

## 1. Audit — what the site has today

| # | Finding | Impact | Severity |
|---|---------|--------|----------|
| 1 | Every page is rendered **in the browser** by `support.js` (design-canvas runtime + React). The HTML a crawler downloads holds `{{ title }}` placeholders; the H1, body copy, FAQs and schema only appear after JavaScript runs. | Google indexes late and partially; Bing, Yandex and AI crawlers (ChatGPT, Perplexity) mostly see empty pages. | Critical |
| 2 | **No lead is ever captured.** Both forms (`index.php`, `ServicePage.php`) call `alert()` and discard the data; inputs have no `name` attributes. | Every form lead is lost. | Critical |
| 3 | `<title>` and meta description live inside `<helmet>` in `<body>` and are rewritten by JavaScript after load; the raw `<head>` has none. | Titles in search results are unreliable. | High |
| 4 | Canonical tags point to a placeholder domain `https://drarunsaroha.example/...`. | Google is told the real page lives elsewhere. | Critical |
| 5 | No `sitemap.xml`, no `robots.txt`, no hreflang. | Slow discovery of new pages. | High |
| 6 | Hero images are 1.7–2.3 MB PNGs while ~100 KB WebP copies already exist in `assets/`. | Slow LCP on mobile networks common in the target markets. | Medium |
| 7 | Named patient testimonials and "أفضل جراح" (best surgeon) superlatives. | Risk under NMC professional-conduct rules for doctor advertising. | Medium |
| 8 | No country/city/treatment-for-country pages exist; international patients are one homepage section. | The whole Arab long-tail is uncovered. | Opportunity |

## 2. Strategy

**Hub-and-spoke, server-rendered, data-driven.** One data file per entity (countries, cities,
treatments), one PHP template per page type, real HTML on first byte. New pages do not depend on
`support.js`.

### URL structure (Arabic content, ASCII slugs so links survive WhatsApp/SMS sharing)

| Page type | URL | Count |
|-----------|-----|-------|
| Arab patients hub | `/treatment-in-india` | 1 |
| Country hub | `/treatment-in-india-saudi-arabia` | 22 |
| Treatment × country | `/brain-tumor-surgery-saudi-arabia` | 22 × 25 = 550 |
| City / province / governorate / state | `/treatment-in-india-egypt-sharqia` | 150 |
| Thank-you (noindex) | `/thank-you` | 1 |
| Sitemap / robots | `/sitemap.xml`, `/robots.txt` | — |

**Why not district level, and why not city × treatment (~1,750 more pages)?** Google's
scaled-content and doorway-page policies target exactly that pattern: thousands of pages that differ
only by a place name. A district or city × treatment page has no information a patient can use that
the country × treatment page lacks. City pages are kept to cities with their own travel facts
(airport, consulate, route to Delhi).

### The 22 Arab League countries, by launch wave

| Wave | Countries | Indexed from |
|------|-----------|--------------|
| 1 | Iraq, Oman, Yemen, Saudi Arabia, UAE, Kuwait, Qatar, Bahrain, Sudan, Egypt | Launch |
| 2 | Jordan, Syria, Somalia, Libya, Palestine, Lebanon | +4–6 weeks |
| 3 | Algeria, Morocco, Tunisia, Mauritania, Djibouti, Comoros | +8–12 weeks |

**Update 2026-11-19: at the clinic's request all three waves are open — all 723 pages are indexable and in the sitemap.** If Search Console shows many "Crawled – currently not indexed", set `GEO_INDEX_WAVES` back to `1`.

All 22 country hubs are indexed from day one. Treatment × country pages for waves 2–3 are live
(usable as ad landing pages) but `noindex, follow` until their wave opens — one setting in
`includes/geo-config.php` (`GEO_INDEX_WAVES`). Releasing ~250 pages first, then watching Search
Console's "Crawled – currently not indexed" report, protects the site's quality signals.

### What makes each page worth indexing (not a name-swap)

Treatment × country page = **treatment facts × country facts**, combined into answers neither page
type has alone:

- **Journey timeline** for *this* treatment from *this* country: reports review → video consult (in
  the patient's time zone) → visa route for that nationality (e-Medical visa or embassy) → flight
  options from that country's airports → admission → hospital stay → recovery stay in India → when
  flying home is usually allowed → follow-up from home.
- **Documents to bring**: scans specific to the treatment (e.g. contrast MRI for tumours, CT
  angiography for aneurysms) plus visa paperwork for that nationality.
- **Cost factors** for the treatment and a personalised-estimate CTA (no invented prices).
- **FAQs** whose answers are computed from both datasets.
- Short treatment summary linking to the main service page (the canonical deep resource).
- Links: other treatments for the same country, same treatment for neighbouring countries.

Country hub = visa, flights per airport, Indian missions, time difference, currency, accompanying
family (attendant visas), what the medical-travel desk arranges, all 25 treatments, cities.

City page = nearest airport and route to Delhi, which Indian mission serves the city, local-time
consult hours, and the country's treatments.

### Lead capture on every page

1. WhatsApp button with a **pre-filled Arabic message** naming the city/country and treatment, so
   every chat arrives already attributed.
2. Form: name, phone (country code pre-set), country, city, treatment (pre-selected), message,
   preferred contact method; hidden page URL + UTM + referrer; honeypot spam trap.
3. `POST /lead` handler: validates, then delivers to any of email, a webhook (CRM / Google Sheets /
   Pabbly / GoHighLevel) and a local log file — configured in `includes/geo-config.php`.
4. Redirect to `/thank-you` so GA4 / Google Ads / Meta can count conversions per country.
5. Sticky mobile bar: call · WhatsApp · send reports.

### On-page SEO standard (every generated page)

Unique `<title>` and meta description · one H1 · `<html lang="ar" dir="rtl">` · self-referencing
canonical on the real domain · Open Graph · breadcrumb + `MedicalWebPage` + `FAQPage` JSON-LD in the
first HTML response · WebP images with width/height and lazy loading · one small stylesheet, no
framework JS · internal links in both directions · listed in `sitemap.xml` with `lastmod`.

### Compliance guardrails (NMC / Google YMYL)

No cure or outcome guarantees, no "best" superlatives, no patient testimonials, no discounts, no
prices unless supplied by the clinic. Hospital-stay and fit-to-fly ranges are labelled "typical,
confirmed after evaluation" and **must be reviewed by Dr. Saroha before wave 1 goes live**. No fake
local addresses or listings in Arab countries.

## 3. Phases

### Phase 1 — Engine + all pages ✅ done 2026-11-19
- [x] Audit and plan
- [x] `includes/` layer: config, layout (header/footer matching the current blue design), helpers
- [x] `data/treatment-travel.php` — 25 travel profiles; copy read from `services-data.js` via `data/services.json`
- [x] `data/countries.php` (22 countries, 85 cities) + `data/country-facts.php` (researched visa / flights / missions)
- [x] Templates: hub, country, treatment × country, city, thank-you, 404
- [x] `POST /lead` handler + `/thank-you` with conversion events
- [x] `sitemap.xml` (356 URLs at wave 1), `robots.txt`
- [x] Routing for Vercel (`api/index.php`) and Apache (`.htaccess`); real 404s; private folders blocked
- [x] Local crawl of all 658 pages: 200, unique titles + descriptions, one H1, valid JSON-LD,
      canonical + robots correct, avg ~1,500 words

Measured overlap between sibling pages (5-word shingles, link grids excluded): same country /
different treatment ≈ 59 %; same treatment / different country 59–68 %. This is the structural
limit of a template matrix — see Phase 4 "enrich winners".

### Phase 2 — Fix the existing site
- [x] Wire the home and service-page forms to `/lead` (all 22 countries in the country select;
      the upload box, which never sent files, now points to WhatsApp)
- [x] Replace `drarunsaroha.example` canonicals with the live domain; gallery canonical pointed to `/services` — fixed
- [x] Add "المرضى العرب" link to the header (desktop + mobile) of existing pages
- [x] Vercel router: extensionless URLs (`/brain-tumor-surgery`) used to serve the home page — now resolve correctly
- [x] Swap PNG heroes for the existing WebP files (44 references; home hero 1.78 MB → 54 KB)
- [x] Title, description, canonical, Open Graph and JSON-LD moved from the JS-injected `<helmet>`
      into the real `<head>` of all 28 canvas pages — WhatsApp/Facebook previews and non-JS crawlers
      now see them; `ServicePage.php` no longer overwrites the tuned titles with generic ones
- [x] 1200×630 JPEG share images in `assets/og/` (one per treatment + doctor portrait;
      regenerate with `tools/make-og-images.ps1`)
- [x] Home Physician schema: image was a photo of the doctor with armed guards → professional portrait;
      `@id` now shared with the new pages so all of them describe one entity
- [ ] Remove or anonymise testimonials; soften superlatives ("أفضل جراح" in the home title) — client decision

### Post-deploy checks (live host)
Run these right after uploading; each line is a URL on the live domain → expected result.
- [ ] `/treatment-in-india`, `/treatment-in-india-iraq`, `/treatment-in-india-iraq-basra`, `/herniated-disc-treatment-iraq` → 200
- [ ] `/herniated-disc-treatment-iraq.php` → 301 to the extensionless URL
- [ ] `/treatment-in-india-nowhere` → 404
- [ ] `/sitemap.xml` → XML with 751 URLs; `/robots.txt` → ends with the Sitemap line
- [ ] `/storage/leads.csv`, `/data/countries.php`, `/includes/geo-config.php` → 403 (blocked)
- [ ] Submit one test lead from a country page → lands on `/thank-you`, row appears in `storage/leads.csv`
      (then delete the test row)
- [ ] Submit the home-page form → same result
- [ ] Search Console: add the domain property, submit `/sitemap.xml`, inspect 3–4 new URLs

### Round 2 (2026-11-19) — audit fixes + province pages
- [x] Visual audit of every page type, desktop and 390 px: fixed form labels (required mark broke onto its own line),
      treatment tiles (title and stay squeezed side by side), footer country list (one 22-row column),
      sparse single-column journey steps, city hero cropping the doctor's head, cramped tables on phones
- [x] Location pages rebuilt: travel-facts table, 6-step journey, treatment cards with stay durations,
      pre-travel checklist, doctor profile, 7 FAQs (thinnest page 776 → 1,052 words; average 1,625)
- [x] 65 province / governorate / emirate / state pages for the main markets (Saudi 14, UAE 8, Oman 11,
      Iraq 19, Yemen 22, Egypt 27, Sudan 19 locations). Qatar, Kuwait, Bahrain skipped on purpose: one airport
      and one embassy each, so governorate pages would be duplicates
- [x] `docs/page-list.csv` (regenerate: `php tools/list-pages.php`) lists all 723 URLs
- Note: province pages inside one country are 72–79 % alike (same gateway airport, visa route and embassy);
  watch their indexing in Search Console and enrich the ones that get impressions

### Round 3 (2026-11-19) — complete static page per file, anti-doorway variation
- [x] Every page is a complete, self-contained HTML file in the project root (e.g. `brain-tumor-surgery-iraq.php`
      → `/brain-tumor-surgery-iraq`); nothing is rendered from other files at runtime. `data/` + `templates/` are the
      build source: `php tools/build-pages.php` regenerates all pages and never touches hand-written files
- [x] Pages differ by real content, not word spinning: return-journey advice per treatment family (brain surgery,
      spinal implants, nerve repair, minor procedures) × the country's flight situation (short direct, long direct,
      connecting); visa-extension note for long treatments; companion advice for children / older patients;
      route type for each location (own direct flight, connection, road to another city's airport)
- [x] Page-keyed (stable) presentation choices on top: two hero layouts (345 split / 378 overlay), rotated hero
      images, 4 section orders, heading variants, FAQ questions drawn from a pool of 11, and 6 featured treatments
      chosen per location
- [x] Similarity (5-word shingles, link grids excluded), before → after: same treatment in two countries
      59–68 % → 53–57 %; two treatments in one country 59 % → 49 %; provinces in one country 72–79 % → 42–54 %

### Phase 3 — Server-render the existing pages
- [ ] Render the 25 service pages, `services.php` and `index.php` through the new PHP layout so
      their content is in the first HTML response (keeps the same URLs and design)

### Phase 4 — Measure, then expand
- [ ] Submit sitemap in Search Console; GA4 + Ads/Meta conversion on `/thank-you`
- [ ] Track leads by country/treatment (the `lead` payload carries both)
- [ ] Open wave 2, then wave 3, based on indexing and lead data
- [ ] Enrich winners: for the 20–30 country × treatment pages that get impressions or leads, add a
      hand-written section (real questions from those patients, local referral patterns)
- [ ] Re-check `data/country-facts.php` every 6 months (visa lists and routes change often)
- [ ] Arabic blog cluster answering visa / cost / travel questions, linking into country pages
- [ ] Off-page: Arabic health directories, YouTube Arabic captions, PR in Gulf media

## 4. Inputs needed from the clinic

1. ~~Production domain~~ — `https://xn------8yereac8dsaecth9swb6bxagcgf7a.com`
   (البروفيسور-د-أرون-ساروها.com), LiteSpeed host. Set as `SITE_URL`; all 28 existing pages now
   carry absolute canonicals on it.
2. Where leads should go: email address, CRM webhook URL, or both.
3. Dr. Saroha's sign-off on hospital-stay / recovery / fit-to-fly ranges.
4. Which facilitation services are actually offered (invitation letter, airport pickup, interpreter,
   accommodation help, cost estimate before travel, free report review?).
5. Optional: price ranges per treatment, if they want cost shown.
6. Saudi Arabia e-Visa: the Indian embassy in Riyadh says e-Medical visas were restored in March
   2023, but Saudi Arabia is missing from the official portal list. Pages currently say "we check
   the route at application time" — confirm with a recent Saudi patient and update
   `data/country-facts.php`.

## 5. Research findings that shape the copy (verified 2026-11-19)

- **e-Visa eligible (11):** UAE, Qatar, Kuwait, Bahrain, Oman, Jordan, Palestine, Morocco,
  Mauritania, Djibouti, Comoros. **Not eligible (10):** Iraq, Yemen, Lebanon, Syria, Egypt, Sudan,
  Libya, Tunisia, Algeria, Somalia — these patients need a regular Medical visa from an Indian mission,
  so the hospital letter is the critical lead-conversion step.
- **Non-stop to Delhi:** Dubai, Abu Dhabi, Sharjah, Doha, Kuwait, Bahrain, Muscat, Riyadh, Jeddah,
  Dammam, Cairo, Baghdad, Basra. Everyone else connects (Gulf hubs, Istanbul, Addis Ababa, Cairo).
- **Unusual missions:** Sudan's embassy works from Port Sudan; Yemen is covered from Riyadh plus an
  Aden office (Oct 2025); Somalia from Nairobi; Comoros from Antananarivo; Palestine has a
  representative office in Ramallah.
- Sources: `docs/country-facts-sources.json`.
