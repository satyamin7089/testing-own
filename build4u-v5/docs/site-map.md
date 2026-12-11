# Build4U — site map (v6.1)

19 templates, 15 canonical URLs plus WordPress archives. Every URL is reachable from the header, the footer or a contextual link, and no page is a dead end.

| # | Page | Slug | Template file | Primary CTA | Schema |
|---|------|------|---------------|-------------|--------|
| 1 | Home | `/` | `templates/home.php` (front page) | Let's Build Something | Organization, WebSite, FAQPage, LocalBusiness |
| 2 | Services hub | `/services/` | `templates/services.php` | Get a free review | BreadcrumbList, ItemList |
| 3 | Website4U | `/services/website4u/` | `templates/service-website4u.php` | Discuss your website | Service, FAQPage, BreadcrumbList |
| 4 | WhatsApp4U | `/services/whatsapp4u/` | `templates/service-whatsapp4u.php` | Plan WhatsApp setup | Service, FAQPage |
| 5 | SEO4U | `/services/seo4u/` | `templates/service-seo4u.php` | Request an SEO review | Service, FAQPage |
| 6 | SMO4U | `/services/smo4u/` | `templates/service-smo4u.php` | Talk about social | Service, FAQPage |
| 7 | Marketing4U (email) | `/services/marketing4u/` | `templates/service-marketing4u.php` | Map a campaign | Service, FAQPage |
| 8 | CRM & Integrations | `/crm-integrations/` | `templates/crm-integrations.php` | Connect my forms | Service, FAQPage |
| 9 | Custom Development | `/custom-development/` | `templates/custom-development.php` | Scope custom work | Service, FAQPage |
| 10 | Ecosystem | `/ecosystem/` | `templates/ecosystem.php` | Book a walkthrough | WebPage |
| 11 | Technology | `/technology/` | `templates/technology.php` | Review the stack | WebPage |
| 12 | Work | `/work/` | `templates/work.php` | Start a project | CollectionPage |
| 13 | Pricing | `/pricing/` | `templates/pricing.php` | Get a quote | FAQPage |
| 14 | About | `/about/` | `templates/about.php` | Meet the team | AboutPage, Organization |
| 15 | Contact | `/contact/` | `templates/contact.php` | Send the brief | ContactPage, LocalBusiness |
| 16 | Journal index | `/blog/` | `templates/blog.php` | Read the journal | Blog |
| 17 | Journal post | `/blog/{slug}/` | `single.php`, `template-parts/card-post.php` | Talk to us | Article, BreadcrumbList |
| 18 | Privacy Policy | `/privacy-policy/` | `templates/privacy-policy.php` | Contact us | WebPage |
| 19 | Terms | `/terms/` | `templates/terms.php` | Contact us | WebPage |
| 20 | Thank you | `/thank-you/` | `templates/thank-you.php` | Back to the journal | WebPage (noindex) |
| 21 | Search | `/?s=` | `search.php` | Refine the query | noindex |
| 22 | 404 | — | `404.php` | Go home | noindex |

## Navigation

Header (sticky, transparent over the hero then frosted after 24px):

`Home · Services ▾ · CRM & Integrations · Ecosystem · Technology · Work · About · Contact` + `Get a Consultation`

Utility bar above the header (desktop only): phone, email, "Owned and operated by ASRSBot Technology", WhatsApp link.

Footer: five columns — brand + owner line, Services, Company, Resources, Contact; plus the legal row and the mobile sticky action bar (Call / WhatsApp / Review).

## URL preservation

Legacy URLs from earlier versions are 301-mapped in `inc/seo.php` (`b4u_legacy_redirects()`), covering `/digital-marketing/` → `/services/`, `/seo/` → `/services/seo4u/`, `/website-design/` → `/services/website4u/`, `/whatsapp/` → `/services/whatsapp4u/`, `/social-media/` → `/services/smo4u/` and `/email-marketing/` → `/services/marketing4u/`.

## Internal linking rules

1. Every service page links to two sibling services and to one CRM or Work page.
2. Every journal post links to one parent service and one commercial page.
3. The footer repeats the five services on every page, so no page is more than two clicks from a conversion path.
4. No page links to a page that does not exist in the page map (`b4u_page_map()` is the single source of URL truth).


## Installation (v5.2.0)

Activating the theme runs `inc/installer.php`:

1. Creates all 19 pages from `b4u_install_pages()`, parents first (`Services` before its five children).
2. Assigns each page its template via `_wp_page_template`.
3. Sets the front page (`Home`), the posts page (`Journal`) and the WordPress privacy page.
4. Builds a `Primary navigation` menu when the site has none and assigns the location.
5. Sets `/%postname%/` permalinks if none are set, then flushes rewrites.

It is idempotent: an existing page with the same slug is reused and its content is never touched. Re-run it from **Appearance → Themes → Install demo pages**.

## Sections per template (v6.1)

| Template | Sections |
|----------|----------|
| `home.php` | 13 |
| `services.php` | 12 |
| each `service-*.php` (5) | 12 |
| `crm-integrations.php`, `custom-development.php`, `ecosystem.php`, `technology.php` | 12 |
| `about.php` | 11 |
| `pricing.php`, `work.php`, `contact.php`, `blog.php`, `thank-you.php`, `privacy-policy.php`, `terms.php` | 10 |

Every section is written inline in its template — no content arrays, no section
helpers, no block patterns — and every section carries at least one inline SVG
scene. Section rhythm alternates ink and paper automatically: each rendered
section takes the opposite tone of the one before it, except bands that are
always ink (diagram, scope, CTA) or always paper (quote).

### Scenes per template

| Template | Scenes |
|----------|--------|
| `home.php` | pipeline, ticker, orbit, browser, phone, phone (case), SERP (case), campaign (case), dot matrix ×2 |
| `services.php` | orbit (hero), funnel, tags |
| `service-website4u.php` | browser (hero), funnel, gauge |
| `service-whatsapp4u.php` | phone (hero), funnel, gauge |
| `service-seo4u.php` | SERP (hero), funnel, gauge |
| `service-smo4u.php` | calendar (hero), funnel, gauge |
| `service-marketing4u.php` | campaign (hero), funnel, gauge |
| `crm-integrations.php` | network (hero), funnel, tags |
| `custom-development.php` | code (hero), funnel, tags |
| `ecosystem.php` | network (hero), funnel, tags |
| `technology.php` | radar (hero), gauge, tags |
| `about.php` | stack (hero), network |
| `work.php` | grid (hero), phone / SERP / campaign for the three cases |
| `pricing.php` | chart (hero) |
| `contact.php` | phone (hero), flow, tags |
| `blog.php` | calendar (hero), calendar (system) |
| `thank-you.php` | flow |
| `privacy-policy.php` | code (hero), code (rights) |
| `terms.php` | radar (hero), flow |
