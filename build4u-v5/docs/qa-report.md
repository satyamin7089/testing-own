# QA report — v6.1.0

**Status: static verification complete; runtime + visual verification not yet run.**

> **v6.1.0 note.** Graphic-heavy rebuild: 18 inline SVG scenes, a new five-layer CSS system, a 13-section homepage, and every page at 10+ sections. All artwork was rendered in isolation with `@resvg/resvg-js` against the real IBM Plex WOFF2 files and inspected; the scene fixes from that pass are listed in §9. Page-level layout still needs a browser.
>
> **v6.0.0 note.** New design language, new homepage with the CRM pipeline hero, helpers deleted, all 19 templates at 10–12 sections, mono face added. Static checks below were re-run against this tree. Visual verification at breakpoints is still the reviewer's step.
>
> **v5.2.0 note.** Every page now ships 10–12 full sections with inline copy, the theme installs its own pages and templates on activation, all raster artwork is gone (inline SVG and CSS only), and the mega menu is centred instead of right-aligned. Defects found and fixed in this pass are listed in §9.
>
> **v5.1.0 note.** This release is a design pass: IBM Plex Sans only, generated brand artwork, a rebuilt homepage, half-width mega menu, and the removal of the companion plugin and CRM wiring. It has **not** been rendered in a browser from this environment, so the pixel-perfect checks at 320/360/390/480/768/860/1024/1200/1440/1920 are still the reviewer's step. What could be verified statically is listed below.

This environment has no PHP binary, no web server and no browser, so nothing in this report claims a Lighthouse score, an axe result, a rendered screenshot or a live keyboard test. Everything below is either an automated static check that was actually executed, or an explicit test still to be run on a real install. Read the columns literally.

## 1. Automated checks executed

| Check | Tool | Scope | Result |
|-------|------|-------|--------|
| PHP syntax | php-parser 3.2.5 (node) | 40 theme files | **40/40 parsed, 0 errors** |
| JavaScript syntax | `node --check` | 8 ES modules (incl. `pages/home.js`) | **8/8 OK** |
| CSS brace balance | script | 18 stylesheets | **18/18 balanced** |
| `theme.json` | `JSON.parse` | theme config | **valid, version 3** |
| Custom function references | static scan | all `b4u_*` calls vs definitions | **0 undefined**, 0 duplicate definitions |
| Icon sprite coverage | static scan | `b4u_icon()` names vs 39 symbols | **all resolved** (`chevron-right` added during QA) |
| CSS custom properties | static scan | `var(--x)` vs definitions | **all resolved**, 74 tokens, 0 undefined |
| Template key resolver | manual review | `b4u_template_key()` | **was missing; implemented** (page CSS would not have loaded) |
| Meta lengths | script | 17 titles + 17 descriptions | **max title 54, max description 155** |
| Single H1 | script | 19 templates | **exactly one H1 each** |
| Section count | script | 19 templates | **all ≥10**: home 13, four verticals + services + services×5 at 12, about 11, six pages at 10 |
| SVG scene render | `@resvg/resvg-js` | 18 scenes + 6 minis | **all render**, geometry inspected, 8 fixed in this pass |
| Undefined CSS classes | static scan | template class attrs vs 18 stylesheets | **0 undefined** |
| Duplicate IDs | script | 19 templates | **0** |
| External hosts in code | grep | PHP/JS/CSS | only `wa.me`, `build4u.in`, `schema.org`, `w3.org`, `gnu.org` (license) — no CDN, no Google Fonts |
| Placeholder copy | grep | PHP | **0** `lorem ipsum` / `TODO` / `coming soon` |
| HTML tag balance | script | page templates | **balanced** (header/footer intentionally split) |
| Weight | `gzip -9` | assets | CSS **16.2 KB gz**, JS **8.3 KB gz**, fonts **132 KB** (6 WOFF2), home HTML 102 KB raw / **14.4 KB gz**, theme 2.2 MB |
| Dead references | grep | theme | no `build4u-core`, no REST endpoint, no Inter font files, no `hero-crm.js` |
| Files | count | theme | 40 PHP (8,392 lines), 18 CSS, 8 JS, 6 WOFF2, no patterns |

## 2. Still to run on a real install

| Test | How | Target |
|------|-----|--------|
| Lighthouse mobile (perf/a11y/BP/SEO) | Chrome DevTools, Moto G Power profile, 3 runs | ≥92 / ≥98 / ≥98 / 100 |
| LCP / CLS / INP | Lighthouse + `PerformanceObserver` in console | <2.0 s / <0.02 / <150 ms |
| CLS on mega-menu open | DevTools Performance, open the panel 10× | 0 shift |
| axe DevTools | every template, desktop + mobile viewport | 0 critical, 0 serious |
| Keyboard walk | Tab through header, mega menu, drawer, forms, FAQ, accordion, sliders | visible focus everywhere, no trap |
| Reduced motion | OS setting → `prefers-reduced-motion: reduce` | all animation static |
| Horizontal overflow | script at 320/360/390/480/768/860/1024/1200/1440/1920 | `scrollWidth === clientWidth` |
| Form delivery | submit with CRM up, then block the webhook | success inline, then `queued`, then auto-delivery |
| Outage test | stop the CRM for 10 minutes, submit 3 leads | 3 leads delivered after recovery, 0 lost |
| Rich Results | Google Rich Results Test on home, service, contact, post | all schema valid |
| theme-check | `wp theme-check build4u-v5` | no errors |
| PHPCS | `phpcs --standard=WordPress` | 0 errors |
| Console | DevTools console on every template | 0 errors, 0 warnings |

Script for the overflow sweep (run in the browser console on each template):

```js
[...document.querySelectorAll('*')]
  .filter(el => el.getBoundingClientRect().right > document.documentElement.clientWidth + 1)
  .forEach(el => console.warn('overflow', el));
```

## 3. Defects found and fixed during this pass

1. `inc/brand.php` — the wordmark path was concatenated without quotes; the file would have been a fatal parse error. Fixed and re-parsed.
2. `assets/css/pages/service.css` — invalid selector `. wa-demo__head` (leading space) silently dropped the WhatsApp demo header style. Fixed.
3. `inc/helpers.php` — `chevron-right` icon used by breadcrumbs but absent from the sprite. Added.
4. `inc/helpers.php` — `b4u_template_key()` was referenced by `assets.php` and `seo.php` but never defined, so no page CSS layer would have loaded and every page would have fallen back to the home metadata. Implemented.
5. `inc/seo.php` — OG image pointed at a `.jpg` that does not exist; now points at the generated `assets/img/og-cover.png`.
6. `inc/seo.php` — thank-you page was indexable; now `noindex, follow` and excluded from the sitemap along with privacy and terms.
7. `inc/seo.php` — legacy URL map documented but missing; `b4u_handle_legacy_redirects()` added (22 aliases, 301).
8. SEO meta description was 156 characters; trimmed to 155.
9. **`b4u_template_key()` was declared twice** — in `functions.php` and in `inc/helpers.php`; PHP raised `Fatal error: Cannot redeclare b4u_template_key()` on every request after activation. The duplicate in `functions.php` was removed. The earlier duplicate scan had run before the second definition existed, which is why it passed; the scan now covers the whole theme and plugin and reports 105 functions with 0 duplicates.
10. Every WordPress function called from the theme and plugin was checked against WordPress 6.7.1 core source (4,293 functions indexed): 0 undefined calls, 0 collisions with core function names.
11. v5.1.0 — the homepage rendered a second `<main id="main">` inside the header's own `<main id="main-content">`; the wrapper is now a plain `<div>` and the skip link targets `#main-content`.
12. v5.1.0 — `.contact-layout__form`, `.approval-flow__copy` and `.seo-stages-head` were used in templates but never styled; all three now have rules.
13. v5.1.0 — hero and banner top padding added `--header-h` on top of a `position: sticky` header that already occupies flow, which would have pushed every banner 76px down; padding now budgets for the sticky bar only.
14. v5.1.0 — plan-card rules lived in `home.css` but were also used by `/pricing/`; moved to `components.css`. Same for `.strip`, `.premium-split`, `.quote-block`, `.answer-list`, `.rail` and `.closing`.
15. **v5.2.0** — mega panel was anchored `right: 0`, so it flew to the right edge of the header. Now `left: 50%` with `translate(-50%, …)`, centred under the header at every width.
16. **v5.2.0** — reveal animations hid `[data-reveal]` before JavaScript ran and the `.no-js` fallback class was never printed, so a blocked script left cards invisible. Rules are now `.js`-scoped.
17. **v5.2.0** — `.page-hero__aside` carried a top margin and `--split` used `align-items: end`, which pushed the facts panel down and out of alignment with the copy; both corrected.
18. **v5.2.0** — `about.php` / `pricing.php` emitted `.step-grid` straight into the page wrapper with no `.section` or `.container`, so the grid had no gutters.
19. **v5.2.0** — split sections put the same `id` on the wrapper and the heading (duplicate IDs on 17 templates).
20. **v5.2.0** — `.footer-hours` declared `display` twice and used `--c-muted-soft` on the navy footer (4.75:1 on ice, not on navy); now `-muted-dark`.
21. **v5.2.0** — schema referenced `assets/img/og-cover.jpg` and `logo.png`, neither of which existed; `logo.png` is generated from the brand mark and the OG path corrected.
22. **v6.0.0** — removed helpers still referenced by `schema.php` (`b4u_breadcrumb_items`) were restored as data-only functions after the trim; undefined-call scan is clean.
23. **v6.0.0** — `b4u_page_hero()` was used by `index.php`, `page.php` and `search.php`; all six root templates were rewritten inline so the helper could be deleted safely.
24. **v6.0.0** — the FAQ schema block depended on `inc/content.php`; the block and the file are gone, so there is no orphaned include.
25. **v6.0.0** — pattern library removed with its registration call, because the section library is now inline per template.
26. **v6.1.0** — the phone scene's quick-reply chips were positioned with a broken prefix sum (`sum(list[:i])`), so all three chips stacked at the same x and their labels collided. Positions are now explicit. Found by rendering the scene, not by reading it.
27. **v6.1.0** — the gauge arc swept through the bottom of the circle (wrong sweep direction for a top semicircle), drawing a broken hook. Rebuilt on the 180°→360° arc with a matching needle.
28. **v6.1.0** — the campaign scene's fourth KPI card overlapped the attribution column by 140px. KPI cards narrowed to 112px on a 122px pitch.
29. **v6.1.0** — the funnel carried floating percentages parked at the frame edge, detached from their rows. Removed; the shape and numbers carry the argument.
30. **v6.1.0** — the content calendar was a random heat field, not a calendar. Rebuilt as 12 weeks × 5 slots with a fixed plan and a legend.
31. **v6.1.0** — `.step` inherited the hairline grid's background, so the whole steps strip painted in rule colour. Cards now fill.
32. **v6.1.0** — the network scene's outer nodes were bare dots with labels sitting on their own connector curves; nodes are now chips and the dot marks the chip's inner edge.
33. **v6.1.0** — the stack scene printed each layer name twice (inside the slab and in the right hand annotation). Annotations now describe only.
34. **v6.1.0** — portrait scenes in the hero (phone, 380×680) would have run 1,070px tall in a 600px column. `.hero-poster__art--portrait` caps them at 340px.
35. `--c-muted-soft` was `#6d8098` — 3.83:1 on the ice background, below AA for the small labels it is used on. Changed to `#5e7186` (4.75:1 on ice, 5.02:1 on white) with a scoped override to `#a8b8cd` (9.27:1) inside navy surfaces.

## 4. Accessibility engineering already in the code (to be verified above)

Skip link · one `main` landmark per page · `aria-current="page"` on the active nav item · mega menu with `aria-expanded`/`aria-controls`, arrow-key roving, Esc and focus-out close, no desktop trap · mobile drawer with focus trap, Esc, back-button close and scroll lock · FAQ as native `<details>` · form labels, `aria-describedby` errors, `aria-live` status region · 44 × 44 minimum targets in the header and mobile bar · visible 3px focus ring on every interactive element · `prefers-reduced-motion` overrides in all four animation modules · measured contrast: `#26374a` on `#f5f9ff` 11.5:1, `#52657c` 5.66:1, `#5e7186` 4.75:1, white on `#2563eb` 5.17:1, `#eaf1fb` on `#0b1220` 16.5:1, `#a8b8cd` on navy 9.3:1.

## 5. Honest limitations

* No Lighthouse, axe, WAVE, screenshot or keyboard evidence exists yet — those need a running WordPress instance with the theme and plugin installed.
* Figures inside the CRM illustration (1042, 68, 4.2%, pipeline counts, bar heights) are labelled illustrative in the markup; they are not claims.
* No price, client name, testimonial, award or ranking is invented anywhere. Plans say "Custom quote".

## 6. Sign-off

Static work: **pass**. Runtime work: **open** — run section 2 before launch and replace this paragraph with the measured numbers.
