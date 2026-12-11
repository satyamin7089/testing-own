# Build4U — WordPress theme v5

A complete, installable WordPress theme for **Build4U.in**, owned and operated by **ASRSBot Technology**, Kanpur.

> One digital partner. Everything connected.

No page builder. No jQuery. No third-party plugins for forms, SEO, schema, sliders, menus, popups or payments. Self-hosted fonts, one design system, a hard performance budget, and a lead pipeline that keeps working when the CRM does not.

---

## 1. Requirements

| Item | Version |
|------|---------|
| WordPress | 6.5 or newer |
| PHP | 8.2 or newer |
| MySQL / MariaDB | 5.7 / 10.4 or newer |
| Companion plugin | `build4u-core` 1.0.0 (included in the release ZIP) |
| Build tools | none — no npm, no asset pipeline at runtime |

## 2. Install

1. Upload `build4u-v5.zip` to **Appearance → Themes → Add New → Upload**, activate.
2. Upload `build4u-core.zip` to **Plugins → Add New → Upload**, activate.
3. **Permalinks** → choose *Post name* and save (this also flushes rewrite rules).
4. **Build4U Core → Import demo content** (or `wp build4u seed`). This creates the 15 pages with the correct templates, the primary menu, the five services, three plans, FAQ records and three blog drafts. Existing content is never overwritten.
5. **Settings → Reading**: confirm *Your homepage displays* → *A static page* → **Home** (the importer sets this).
6. **Appearance → Menus**: the importer assigns *Build4U Primary* to the `primary` location; adjust as needed.
7. **Appearance → Customize → Site Identity**: upload the site icon (render `b4u_mark_svg()` or `assets/icons/favicon.svg` to a 512×512 PNG).
8. Optional: **Build4U Core** → paste the CRM webhook URL and bearer token. Until then, enquiries are queued and emailed, so nothing is lost.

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

* Type: **Inter** for display and headings, **IBM Plex Sans** for body, both self-hosted (400/500/600/700 where used), `clamp()` scale from `--fs-h4` to `--fs-display`.
* Layout: 12 columns, max 1240px, one `--gutter` (24 / 20 / 16), spacing on the 4–128 scale only, radii 12/16/24/32 + pill.
* Breakpoints: 480, 768, 860, 1024, 1200. The sticky split column is measured and disabled below 961px.
* Icon system: one inline sprite, 39 symbols, 24×24 viewBox, `stroke: currentColor`.
* Motion: 120/180/320ms on `cubic-bezier(.22,.61,.36,1)`, transform and opacity only, all of it removed under `prefers-reduced-motion: reduce`.

Full detail in [`docs/design-tokens.md`](docs/design-tokens.md).

## 6. The mega menu

Full-width panel, max 1240px, radius 24, ice tint, glow edge. Rail (~34%) with the five services, preview (~42%) with an abstract SVG and benefit copy, utility column (~24%) with Solutions and Resources, and a bottom bar carrying the free review CTA and WhatsApp link. 120ms hover intent, click/Enter/Space to open, Esc and focus-out to close, arrow keys inside the rail, ArrowRight into the preview, never a focus trap on desktop; the mobile drawer is a different component with a trap, scroll lock and back-button close. Markup is rendered once, so opening the panel causes no layout shift.

Specification: [`docs/mega-menu-spec.md`](docs/mega-menu-spec.md).

## 7. Lead flow and the CRM field map

```
theme form (vanilla JS) → POST /wp-json/b4u/v1/lead → nonce + honeypot + time trap + rate limit
   → queue entry → wp_remote_post to the CRM webhook (Bearer token)
       → 2xx: removed from queue, last_sync updated
       → failure: stays queued, retries 30s → 1m → 2m … capped at 30 minutes, forever
```

Field map (editable in **Build4U Core → Field mapping**, one `internal=remote` per line):

```
name=name
company=company
email=email
phone=phone
website=website
service_interest=service_interest
requirement=requirement
preferred_contact=preferred_contact
page_url=page_url
referrer=referrer
gclid=gclid
consent=consent
consent_at=consent_at
submitted_at=submitted_at
utm=utm
```

Envelope: `{ event: "lead.created", lead_id, fields: {...}, site, plugin }`. The visitor never sees a CRM vendor's interface, badge, iframe or "Powered by" line, and nothing redirects away from the page.

Diagram and failure matrix: [`docs/crm-lead-flow.md`](docs/crm-lead-flow.md).

## 8. Security

* Every output escaped (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`), every input sanitised, no raw superglobals.
* Nonce on every form (`wp_rest` for fetch, `wp_nonce_field` for the no-JS post), verified server-side.
* REST route is public by design and hardened: honeypot, 2-second time trap, per-IP limit of 10 submissions/hour, strict validation.
* No SQL is written by hand — `WP_Query`, `get_page_by_path`, options API only.
* Only a hashed IP fingerprint is stored; consent and its timestamp travel with the payload.
* Admin actions are capability-gated (`manage_options`) and nonce-checked; the CRM token is never printed to the page.
* No third-party requests at runtime: fonts, icons, CSS and JS are all first-party. No CDN, no analytics script, no embedded widget.

## 9. Performance

Measured build sizes (`gzip -9`):

| Asset | Size |
|-------|------|
| Shared CSS (tokens + base + components + nav) | 11.1 KB |
| Home CSS total (shared + home layer) | 14.8 KB |
| Largest page layer | `service.css` 2.7 KB |
| All JavaScript (8 modules) | 7.5 KB |
| Fonts | 168 KB (7 WOFF2, 2 preloaded) |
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

Static verification is complete: 49/49 PHP files parse, 8/8 JS modules pass `node --check`, 17/17 stylesheets balance, `theme.json` validates, no undefined `b4u_*` functions, all icon names and CSS tokens resolve, one H1 per template, and every meta description is ≤155 characters.

Lighthouse, axe, screenshot and keyboard evidence have **not** been produced yet — they require a running WordPress install. The exact test matrix, targets and the defects already fixed are in [`docs/qa-report.md`](docs/qa-report.md).

## 14. Changelog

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
