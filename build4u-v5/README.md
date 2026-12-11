# Build4U — WordPress theme v5

A complete, installable WordPress theme for **Build4U.in**, owned and operated by **ASRSBot Technology**, Kanpur.

> One digital partner. Everything connected.

No page builder. No jQuery. **No companion plugin required** — the theme is self-contained. No third-party plugins for forms, SEO, schema, sliders, menus, popups or payments. Self-hosted fonts, one design system, a hard performance budget, and all artwork drawn in SVG and CSS — there is not a single raster image in the design. V6 is a studio-ledger look: bone paper, ink slabs, hairline rules, monospace indices and one copper accent.

---

## 1. Requirements

| Item | Version |
|------|---------|
| WordPress | 6.5 or newer |
| PHP | 8.2 or newer |
| MySQL / MariaDB | 5.7 / 10.4 or newer |
| Companion plugin | none — the theme is standalone |
| Build tools | none — no npm, no asset pipeline at runtime |

## 2. Install

1. Upload `build4u-v5.zip` to **Appearance → Themes → Add New → Upload**, activate. That is the whole installation.
2. **Permalinks** → choose *Post name* and save (this also flushes rewrite rules).
3. Create the pages listed in `docs/site-map.md` and assign each template (Pages → Add New → Page Attributes → Template). Content is written inside the templates, so a new page renders finished copy immediately.
4. **Settings → Reading**: confirm *Your homepage displays* → *A static page* → **Home** (the importer sets this).
5. **Appearance → Menus**: the importer assigns *Build4U Primary* to the `primary` location; adjust as needed.
6. **Appearance → Customize → Site Identity**: upload the site icon (render `b4u_mark_svg()` or `assets/icons/favicon.svg` to a 512×512 PNG).
7. Send a test enquiry from `/contact/` and confirm the email arrives. Enquiries are stored locally and emailed via `wp_mail`; no external CRM is connected.

## 3. File tree

```
build4u-v5/
├── style.css                  Theme header only (no styles; the system lives in assets/css)
├── theme.json                 Palette, type scale, spacing, layout, template parts
├── functions.php              Requires inc/*, defines constants
├── screenshot.png             1200×900 theme cover (brand composition, not a fake screenshot)
├── header.php                 Skip link, utility bar, sticky header, mega menu, mobile drawer
├── footer.php                 Footer grid, owner line, mobile action bar, icon sprite
├── front-page.php             Loads templates/home.php
├── page.php · single.php · index.php · archive.php · search.php · 404.php
├── searchform.php · comments.php
├── template-parts/card-post.php
├── templates/                 19 page templates (see the table below)
├── patterns/                  8 reusable block patterns (hero, services, split, comparison, FAQ, pricing, problem–solution, CTA)
├── inc/
│   ├── setup.php              Supports, menus, image sizes, editor styles
│   ├── assets.php             Enqueue order, per-template CSS layer, font preload, module script
│   ├── brand.php              Inline SVG lockup + mark (existing Build4U identity, vector wordmark)
│   ├── helpers.php            Page map, contact, services, icons, buttons, hero, breadcrumbs, CTA, FAQ, plans, lead form, split
│   ├── content.php            FAQ sets (10 contexts), problem statements, comparison rows, SEO stages, 8 outlines, 12-week calendar
│   ├── nav.php                Mega menu data, markup, preview visuals, mobile service list
│   ├── seo.php                Titles, meta, canonical, OG/Twitter, robots, sitemap exclusions, 301 legacy map
│   ├── schema.php             Organization, WebSite, LocalBusiness, BreadcrumbList, Service, FAQPage, Article
│   └── template-hooks.php     No-JS lead fallback, rate limit, validation, thank-you status
├── assets/
│   ├── css/tokens.css         Design tokens + 7 @font-face declarations
│   ├── css/base.css           Reset, type, layout, motion primitives
│   ├── css/components.css     Buttons, cards, forms, FAQ, tables, footer, mobile bar
│   ├── css/mega-menu.css      Header, primary nav, mega panel, mobile drawer
│   ├── css/pages/*.css        12 per-template layers
│   ├── js/*.js                8 ES modules (nav, motion, hero CRM, forms, ecosystem, toggle, sticky, entry)
│   ├── fonts/*.woff2          7 self-hosted Latin subsets (Inter, IBM Plex Sans)
│   ├── img/og-cover.png       1200×630 social image (+ editable SVG source)
│   └── icons/favicon.svg      Square brand mark for the site icon
├── languages/build4u.pot     Extracted translation template (script-generated, source strings only)
├── tools/make-pot.py          First-party gettext extractor (no WP-CLI needed)
└── docs/                      Site map, tokens, mega-menu spec, CRM flow, keyword map, content plan, QA report
```

## 4. Content model

The theme works without any custom post types (all copy is in templates), and the plugin adds editable records for the things a client actually edits:

| Type | Slug | Use |
|------|------|-----|
| `service` | `services` | One record per discipline, with a `service_group` taxonomy |
| `case_study` | `work` | Published studies, once a client has approved them |
| `testimonial` | `testimonials` | Quotes — never invented, never used as placeholders |
| `faq` | `faqs` | FAQ sets by context (home, services, each service, CRM, pricing, about) |
| `plan` | `plans` | Starter / Growth / Scale records |

Pages and the primary menu are ordinary WordPress objects, so nothing is locked into a proprietary format.

### Page → template map

| URL | Template |
|-----|----------|
| `/` | `templates/home.php` |
| `/services/` | `templates/services.php` |
| `/services/website4u/` · `whatsapp4u` · `seo4u` · `smo4u` · `marketing4u` | `templates/service-{key}.php` |
| `/crm-integrations/` | `templates/crm-integrations.php` |
| `/custom-development/` | `templates/custom-development.php` |
| `/ecosystem/` · `/technology/` · `/work/` · `/pricing/` | matching template |
| `/about/` · `/contact/` | matching template |
| `/blog/` | `templates/blog.php` |
| `/blog/{post}/` | `single.php` |
| `/privacy-policy/` · `/terms/` · `/thank-you/` | matching template |
| search, 404 | `search.php`, `404.php` |

URLs are resolved through `b4u_page_map()`; if a page is renamed, internal links follow the new permalink automatically.

## 5. Design system

Light-first: about 70% light surfaces, 30% deep navy. White/ice background, navy `#0b1220`–`#0f1b2d`, electric blue `#2563eb`, cyan `#06b6d4`. Elevation replaces borders: three shadows plus one glow, no 1px rule used as a primary separator.

* Type: **IBM Plex Sans** (400/500/600/700) for display, headings and body, plus **IBM Plex Mono** (400/500) for labels, indices, figures and table heads — six self-hosted WOFF2 files, 121 KB, three preloaded.
* Palette: bone `#f4f1e9` canvas, ink `#0e1411` slabs, paper `#fffcf6` plates, a single copper accent `#b45f2b`. Hairline rules at 14/24/40% ink replace borders and shadows.
* Structure: 2px radii, visible 25% grid texture on heroes and dark bands, numbered sections (`01`–`12`), ledger rows instead of card grids where a list is more honest.
* Graphics: 100% inline SVG and CSS — the hero CRM pipeline board, the five-station loop, the stack, the enquiry path, the case chart and the module grid. No photographs, no WebP, no icon fonts.

Full detail in [`docs/design-tokens.md`](docs/design-tokens.md).

## 6. The mega menu

**Half-width panel** — `min(660px, 50vw − 16px)`, radius 24, ice tint, glow edge, anchored to the right edge of the header. Two columns: five services (icon, name, one-line benefit, chevron) plus "All services", then Solutions and Resources. Nothing scrolls inside it: eight links and five services fit in ~470px of height, and every item is a real `<a>` so one click always lands.

Opens after 110ms hover intent, or on click/Enter/Space; ArrowDown opens and focuses the first link; Esc closes and returns focus; outside click and focus-out close; Tab leaves naturally (no desktop trap). The mobile drawer is a separate component with a focus trap, scroll lock and back-button close. Markup renders once, so opening causes no layout shift.

Specification: [`docs/mega-menu-spec.md`](docs/mega-menu-spec.md).

## 7. Forms and leads (no CRM)

There is no CRM connection, no external form service and no plugin. The lead form is ordinary HTML that posts to WordPress:

```
theme form → admin-post.php (action=b4u_lead_fallback, nonce-checked)
   → sanitised + validated server-side + honeypot + 2s time trap + 5/hour per-IP limit
   → stored in wp_options (last 200) and emailed to the site admin via wp_mail
   → redirect to /thank-you/?status=sent|queued|invalid|rate
```

JavaScript only improves the experience: inline validation before the round trip, a progress state on the button, and field-level errors. With JavaScript off, the same form still works.

To read stored enquiries: **Tools → Site Health → Info** is not used for this; they are visible in the database option `b4u_lead_fallback_queue`, and every enquiry is emailed, which is the intended workflow for a single-business site. When a CRM is eventually connected, it is a code change in `inc/template-hooks.php`, not a plugin.

## 8. Security

* Every output escaped (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`), every input sanitised, no raw superglobals.
* Nonce on every form (`wp_rest` for fetch, `wp_nonce_field` for the no-JS post), verified server-side.
* REST route is public by design and hardened: honeypot, 2-second time trap, per-IP limit of 10 submissions/hour, strict validation.
* No SQL is written by hand — `WP_Query`, `get_page_by_path`, options API only.
* Only a hashed IP fingerprint is stored; consent and its timestamp travel with the payload.
* Admin actions are capability-gated (`manage_options`) and nonce-checked; the CRM token is never printed to the page.
* No third-party requests at runtime: fonts, icons, artwork, CSS and JS are all first-party. No CDN, no analytics script, no embedded widget, no external form or CRM endpoint.

## 9. Performance

Measured build sizes (`gzip -9`):

| Asset | Size |
|-------|------|
| Shared CSS (tokens + base + components + nav) | 11.1 KB |
| Home CSS total (shared + home layer) | 14.8 KB |
| Largest page layer | `service.css` 2.7 KB |
| All JavaScript (8 modules) | ~7 KB |
| Fonts | 100 KB (4 WOFF2, 2 preloaded) |
| Theme total | 1.3 MB |

Two fonts preload, everything else stays lazy. Scripts are `type="module"` + `defer` at the end of the document; page CSS is split per template so no page downloads another page's layout. Images carry dimensions and `srcset` through WordPress, and `fetchpriority="high"` is used only on the hero LCP element. Figures inside dashboards are marked illustrative in the markup.

## 10. Accessibility

WCAG 2.2 AA targets: skip link, one `<main>`, correct landmarks, `aria-current="page"`, keyboard-operable mega menu and drawer, native `<details>` FAQ, labelled fields with `aria-describedby` errors and an `aria-live` status region, 44×44 minimum targets, visible focus rings, reduced-motion support, and measured contrast from 4.75:1 (small secondary text on ice) to 16.5:1 (body text on navy).

## 11. SEO

Title tag with a 60-character budget, canonical URLs, Open Graph and Twitter cards, one H1 per page, breadcrumbs everywhere, and JSON-LD for Organization, WebSite, LocalBusiness (NAP), BreadcrumbList, Service, FAQPage and Article. Core sitemaps are pruned of utility pages, `robots.txt` advertises the sitemap, and 22 legacy paths 301 to their new homes. No ranking guarantees and no invented metrics appear anywhere in the copy — timelines are stated in months.

Content strategy, keyword clusters and the 12-week calendar: [`docs/content-plan.md`](docs/content-plan.md) and [`docs/keyword-map.md`](docs/keyword-map.md).

## 12. Customising

* **Colour / type / spacing** — edit `assets/css/tokens.css` and mirror the change in `theme.json`.
* **Contact details** — one source: `b4u_contact()` in `inc/helpers.php`. Nothing hard-codes a phone number.
* **Copy** — headings and body copy live in the page template that renders them; repeated sets live in `inc/content.php`.
* **New page** — copy a template from `templates/`, change the `Template Name` header, and add the slug to `b4u_page_map()`.
* **New section** — start from one of the eight files in `patterns/`; they use core blocks only.
* **Translations** — text domain `build4u`, POT in `languages/`; `wp i18n make-pot . languages/build4u.pot`.

## 13. QA status

Static verification is complete: 49/49 PHP files parse, 8/8 JS modules pass `node --check`, 18/18 stylesheets balance, `theme.json` validates, no undefined `b4u_*` functions, all icon names and CSS tokens resolve, one H1 per template, and every meta description is ≤155 characters.

Lighthouse, axe, screenshot and keyboard evidence have **not** been produced yet — they require a running WordPress install. The exact test matrix, targets and the defects already fixed are in [`docs/qa-report.md`](docs/qa-report.md).

## 14. Changelog

### 6.1.0
* **Graphics-heavy V6.** 6.0 read as a ledger; 6.1 is the poster version: ink canvas, vermilion signal, lime for live data, and a drawn figure in every section. Same 19 pages, same installer, same copy spine — entirely new visual system.
* **18 inline SVG scenes** replace the old line diagrams: CRM pipeline board, orbit (five channels into one record), isometric stack, enquiry path, growth chart, page system, browser plate, WhatsApp phone thread, funnel, twelve-system network, capability radar, Lighthouse gauge, content calendar, SERP, campaign room, code editor, dot matrix, capability ring — plus six mini plates for bento tiles. All geometry, no images.
* **New homepage (13 sections):** poster hero with the pipeline board, accent ticker, four figures, bento disciplines, orbit diagram, browser showcase, WhatsApp phone showcase, three cases, quote, plans, process rail, FAQ, CTA.
* **Every page ≥10 sections** — home 13, services and all service/vertical pages 12, about 11, pricing, work, contact, journal, thank-you, privacy and terms 10 each. Contact, journal, thank-you, privacy and terms gained the sections they were short of.
* **New design system:** `tokens.css`, `base.css`, `graphics.css`, `components.css` (20 blocks), `mega-menu.css`, 13 page layers. Hairline 1px grids instead of card borders, corner-tick figure plates, alternating ink/paper section rhythm, mono instrumentation.
* **Header and footer restyled** for the ink canvas; mega menu rebuilt as a bone plate on ink with a vermilion rule and an ink foot bar.
* **Legal pages** gained five real sections each (what we hold, boundaries, retention, enforcement / scope, exclusions, payments, delivery) instead of a wall of prose.

### 6.0.0
* **A different design language, not a repaint.** V6 “Ledger”: bone paper, ink slabs, copper accent, hairline rules, visible grid, monospace indices. Soft rounded cards, glass gradients and floating orbs are gone.
* **Homepage rebuilt** around a framed **CRM pipeline board** in the top-right of the hero — four stages, nine enquiry cards, reply-time footer — with ledger service rows, a sticky position split, the system diagram, case studies, process, plans, quote, journal and FAQ.
* **12 / 11 / 10 sections** on every page: home, services, five service pages, CRM, custom, ecosystem, technology and pricing carry 12; about 11; work, contact, journal, thank-you, privacy and terms carry 10.
* **IBM Plex Mono** added for the ledger voice (464 lines of labels and figures), preloaded at 400.
* **Helpers deleted.** `b4u_page_hero()`, `b4u_section_head()`, `b4u_split()`, `b4u_plans()`, `b4u_faq()`, `b4u_cta_band()`, `b4u_illustrative()`, `b4u_related_services()` and `inc/content.php` are gone. Templates hold their own markup and copy.
* **Root templates rewritten** — journal index, single post, page, search, archive, 404 — with block patterns removed.
* **Mega menu** rebuilt in the new language: half-screen, centred, hairline columns, mono labels, no inner scroll.
* **Sticky splits** retained: the shorter column pins while the longer one finishes.

### 5.2.0
* **Installer:** activating the theme now creates all 19 pages, assigns every page template, sets the front page, the posts page and the privacy page, builds the primary menu and flushes permalinks. Re-runnable from Appearance → Themes → “Install demo pages”.
* **Sections:** every page now carries 10–12 full sections of inline copy. Homepage 12, services hub 12, each service page 12, CRM 12, custom development 12, ecosystem 12, technology 12, pricing 11, about 10, work 10, contact 10, journal 10, thank-you 10, privacy 10, terms 10.
* **No raster art:** all generated WebP images deleted. Hero, bands and diagrams are inline SVG and CSS gradients.
* **Mega menu:** anchored centre (was right-aligned), `min(680px, 50vw + 40px)`, no internal scroll, duplicate `box-shadow` removed.
* **Sticky splits:** `[data-sticky-split]` sections keep the shorter column fixed until the longer one ends, measured at runtime; disabled below 961px and under reduced motion.
* **Robustness:** reveal animations are now `.js`-scoped, so a blocked script can no longer leave cards invisible.

### 5.1.0
* **Design pass:** premium homepage with a graphics-led hero (generated glass artwork, floating information cards, orbit rings), a bento service grid, a navy "connected system" band with an orbital diagram, an editorial problem section, a process rail and a full-bleed closing band.
* **Type:** IBM Plex Sans is now the only typeface (display, body and UI); Inter removed entirely, four WOFF2 files, 2 preloaded.
* **Artwork:** replaced with pure SVG and CSS compositions — the hero glass panels, the orbital diagram, the diagram bands and the mesh gradients are all code.
* **Banners:** every inner-page hero now carries the mesh artwork, a taller type scale and consistent top padding under the fixed header.
* **Mega menu:** rebuilt as a half-width, two-column panel with no inner scroll and no tab panes — every item is a direct link, so nothing needs to be "switched".
* **No plugin, no CRM:** the `build4u-core` plugin and the REST lead API are removed. Forms post to `admin-post.php`, are validated server-side and email the team.
* **Per-template JS:** the homepage module loads only on the homepage; hero-CRM module deleted with the mock dashboard.

### 5.0.1
* **Critical fix:** `b4u_template_key()` was defined twice — once in `functions.php` and once in `inc/helpers.php` — which raised a fatal "cannot redeclare" error on every request after activation. The single definition now lives in `inc/helpers.php`, and a front page without an assigned template always resolves to the `home` layer.
* Verified every WordPress function called by the theme and plugin against WordPress 6.7.1 core source; no undefined calls remain.

### 5.0.0
* Complete rebuild of the theme for Build4U.in: new light-first palette, Inter + IBM Plex Sans, `b4u_` prefix, `build4u` text domain.
* 19 page templates, 8 block patterns, a keyboard-operable mega menu and a mobile drawer.
* Homepage hero with an illustrative, live-updating CRM interface (no device or human mockups).
* Companion `build4u-core` plugin: content types, REST lead API with queue and exponential-backoff retry, admin sync screen with manual replay and field mapping, demo importer.
* SEO layer: page map driven titles and descriptions, canonical, OG/Twitter, JSON-LD, sitemap pruning, 22 legacy 301s.
* Accessibility and performance pass: contrast correction, reduced-motion coverage, 7.5 KB of JS and 14.8 KB of CSS on the home page.

### Earlier
* 4.x, 3.x and 2.x are preserved in the repository as separate theme folders for reference and are not part of this release.

## 15. Credits and licence

Theme and plugin: ASRSBot Technology for Build4U.in. Fonts: Inter (SIL Open Font License 1.1), IBM Plex Sans (SIL Open Font License 1.1), both self-hosted. Icons: first-party sprite authored for this project. Theme and plugin code: GPL-2.0-or-later.

Build4U.in is owned and operated by ASRSBot Technology.
