# Release 2026-12-05 · GA4 only after consent, Pricing FAQ, first topic page (theme 2.5.0 / 2.5.1)

**2.5.1** adds the seed for the machine and fault pages (sample: Fans, as drafts) on top of 2.5.0. **2.5.2** fixes FAQ blocks that the seeds left without questions on production. **2.5.3** redesigns the topic pages. **2.5.4** adds the Polish Terms of Use. **2.5.5** adds Fathom Analytics. Deploy 2.5.5.

### 2.5.5 · Fathom Analytics (2026-12-09)

GA4 numbers dropped sharply from 13 October. That's measurement, not traffic: GA4 now counts only visitors who click "Accept all", where before it counted everyone, bots included, without consent. Search Console (cookie-free) shows Google clicks flat: 4.4/day before vs 4.3/day after.

To see real visit counts again, Fathom (site ID `GODCBULV`) is added in `inc/analytics.php`. It's cookieless and stores no personal data, so it **loads for every visitor without consent**. Tested: it records the page view before any banner choice, sets no cookies, and Google/Clarity still send nothing before consent.

Found during testing: **WPForms sets a `_wpfuuid` tracking cookie on every page before consent.** To switch it off: WPForms → Settings → General → GDPR Enhancements → enable, then "Disable User Cookies". Also consider adding Fathom to the Privacy Policy's list of processors.

### 2.5.4 · Polish Terms of Use

Viezo's Polish text (2026-12) goes on /pl/warunki-korzystania-z-serwisu/, via seed `seo-pl-terms` and the source file `seeds/assets/seo/terms-pl.html`. It's formatted like the English page: date line, numbered H2 sections, lists, links. The pasted text started at section 1's second paragraph, so three things were added to mirror the English version, **for Viezo to check**: "Ostatnia aktualizacja: 26 października 2026 r.", "1. Wprowadzenie", and the first sentence defining the Website and Viezo. The seed only fills the page while it's empty (under 100 words). With text, the page becomes indexable automatically.

**After uploading:** run "SEO: Polish Terms of Use text". Expect "Page #… filled (… words)". Then the page source shows `index, follow`.

### 2.5.3 · Topic page redesign

The first Fans draft used the theme's plain default page layout: misaligned subtitle and button, oversized headings, a single text column and no images. Topic pages are now built only from the designed blocks the Sonora page uses:
- header with the topic photo (factory-fans.jpg from Sonora's "Monitored equipment"), with the subtitle and button inside the header;
- "Why monitor …" with a case-study photo;
- the faults as cards;
- "How Sonora monitors …" with Sonora's sensor and gateway photo and a "Build my setup" button;
- "Validated defects in the dashboard" with the dashboard screenshot;
- then the case studies and the FAQ.

Images are found by file name, so they work on any site. Re-running the seed **rebuilds pages that are still drafts**; published pages are never rebuilt.

The right-image block's button used `button blue-transparent`, a class with no styles (a leftover), so it showed as plain blue text. It now uses the site's standard `button outline-black`. No live page used that button.

**After uploading 2.5.3:** run "SEO: machine and fault pages (drafts)" again. Expect "fans/en: draft #… rebuilt (6 case studies, images: header ok, intro ok, how ok, dashboard ok)", then preview the drafts.

### 2.5.2 · Empty FAQ blocks

On production the Pricing seed (and the topic-page seed) created the FAQ block, but ACF stored it without its questions, so the page showed no FAQ. Locally it worked, so the cause is environment-specific. The seeds now:
- **also write the block's values directly** in ACF's storage format (`vzo__seed_write_layout_meta()` in `inc/seeds.php`), then read them back and fail loudly if the questions are missing;
- **fill an existing FAQ block that has no questions** in place, instead of skipping it. A filled FAQ block is still left alone.

**After uploading 2.5.2, run again:** "SEO: FAQ on the Pricing pages" (expect "empty FAQ block 2 filled with 3 questions") and "SEO: machine and fault pages (drafts)" (expect "exists (#…), empty FAQ filled" for the Fans drafts).

## What's in it

| Backlog | Change | Where |
|---|---|---|
| M-05 | **GA4 isn't loaded at all before "Accept all"** (basic consent mode). Viezo asked to keep the old setup only if pre-consent pings are clearly GDPR-compliant; that is disputed among EU regulators, so we took the safe option. Before consent `gtag` is a no-op: events (e.g. from the setup builder) are dropped, not queued. Reports now include only visitors who accepted. | `inc/analytics.php`, `inc/consent.php` |
| C-14 | FAQ on the Pricing pages (EN/PL) with Viezo's sizing text: "1–2 sensors per machine, about one gateway per 10 sensors…", plus the approved installation and machine-range answers. No prices. | seed `seo-pricing-faq`, shared helper `vzo__seed_add_faq_block()` in `inc/seeds.php` |
| S-01 | YouTube channel (youtube.com/@Viezo) added to the Organization `sameAs` and llms-full.txt | `inc/seo.php`, `inc/llms.php` |
| S-06 | Gateway ratio added to the Sonora facts in llms-full.txt | `inc/seo.php` |

Decided, no change: **Tidio chat stays always on**, regardless of the cookie choice (Viezo, 2026-12-05).

## Deploy

1. `npm run zip` → upload (Replace current with uploaded).
2. **Tools → Viezo seeds → SEO: FAQ on the Pricing pages → Run.** Expected: "FAQ added as block 2" for EN and PL.
3. **Optional, for review:** Tools → Viezo seeds → **SEO: machine and fault pages (drafts)** → Run. Two drafts are created under Pages ("Vibration monitoring for industrial fans", EN and PL). Preview them; they are not public until published.
4. Clear the LiteSpeed cache, if active.
5. **Sonora datasheet PDF redirect** (still 404 after 2.4.2: WebP Express's `wp-content/uploads/.htaccess` turns off WordPress's rules in that folder). Over SSH, add to the top of the root `.htaccess`:

   ```apache
   # BEGIN Viezo legacy files
   Redirect 301 /wp-content/uploads/2021/01/Sonora_Sensors_Datasheet.pdf https://viezo.lt/for-factory-owners-sonora/
   Redirect 301 /wp-content/uploads/2021/01/VIEZO-Railways.pdf https://viezo.lt/
   # END Viezo legacy files
   ```

   Check: `curl -sI https://viezo.lt/wp-content/uploads/2021/01/Sonora_Sensors_Datasheet.pdf` shows `301`.

## Verify

- Private window, DevTools → Network, filter "google": before clicking the banner there are **no** requests to googletagmanager.com or google-analytics.com and no `_ga` cookie. After "Accept all", gtag.js and a `g/collect` request appear.
- /pricing/ and /pl/ceny/: "Sizing your Sonora system" / "Jak dobrać wielkość systemu Sonora" with 3 questions. The page source has `"@type":"FAQPage"`.
- Page source of any page: `"sameAs"` includes the YouTube URL.

## Tested locally (2026-12-05)

Network capture in headless Chrome: 0 requests to Google or Clarity and no cookies before consent, and an event fired before consent was never sent. After "Accept all": gtag.js, one collect hit, `_ga`/`_clck` cookies. Returning visitor who accepted: loads at once. "Reject optional": cookies deleted, nothing requested after reload. Pricing seed added the FAQ as block 2 of 3 (EN/PL); re-runs skip. The refactored Sonora seed still skips (FAQ present).
