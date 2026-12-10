# Build4U WordPress theme

Build4U pages are WordPress pages. Each page uses its own page template from `page-templates/`. Each template calls `get_header()` and `get_footer()`, and the shared `header.php` and `footer.php` build the page.

## Install

1. **Appearance → Themes → Add New → Upload Theme**, upload `build4u-theme.zip`, then activate **Build4U**.
2. WordPress must be installed at the domain root, because the Build4U asset paths start with `/assets/`.
3. Remove the static site files from the WordPress root (`index.html`, `about/`, `services/`, `assets/`, etc.). The web server serves those files before WordPress.
4. **Settings → Permalinks** → select **Post name** → **Save Changes**.

## Create the pages

For each page: **Pages → Add New**, set the title and slug, then choose the template in **Page Attributes → Template** and publish.

| Page title | Slug | Parent | Template |
|---|---|---|---|
| Home | (any, e.g. home) | - | Build4U: Home |
| Services | services | - | Build4U: Services |
| Website4U | website4u | Services | Build4U: Service: Website4U |
| WhatsApp4U | whatsapp4u | Services | Build4U: Service: WhatsApp4U |
| SEO4U | seo4u | Services | Build4U: Service: SEO4U |
| SMO4U | smo4u | Services | Build4U: Service: SMO4U |
| Marketing4U | marketing4u | Services | Build4U: Service: Marketing4U |
| Solutions | solutions | - | Build4U: Solutions |
| Case Studies | case-studies | - | Build4U: Case Studies |
| Pricing | pricing | - | Build4U: Pricing |
| Resources | resources | - | Build4U: Resources |
| About | about | - | Build4U: About |
| Contact | contact | - | Build4U: Contact |
| Privacy Policy | privacy-policy | - | Build4U: Privacy Policy |
| Terms | terms | - | Build4U: Terms |

- **Home page:** go to **Settings → Reading → A static page**, and set **Homepage** to the Home page.
- **404 page:** no setup needed. The theme shows the Build4U 404 page automatically.
- **Other pages and posts:** use the simple fallback layout.

## SEO fields (per page)

Every page has a **Build4U SEO** box in the editor:

- **SEO title:** the `<title>` and og/twitter title. Empty means the default title.
- **Meta description:** the description, og and twitter description. Empty means the default.
- **Schema (JSON-LD):** paste one JSON object. It is checked on save, and invalid JSON is not saved. Empty means the default schema of that page.

## Per-page CSS

Each page loads only its own stylesheets. To add styles for one page, edit `css/pages/<key>.css`, for example `css/pages/pricing.css`. It loads after the Build4U page CSS.

## Editing page content

The page markup comes from the Build4U build (`content/<key>.html`). Text and images are not edited in the WordPress admin. Content changes need a new build with `tools/build_theme.py`.

## Files

- `style.css`: theme header and fallback layout styles.
- `functions.php`: setup, and loads `inc/pages.php` and `inc/seo.php`.
- `inc/pages.php`: page data, content and per-page assets.
- `inc/seo.php`: SEO meta box, saving and output.
- `header.php`, `footer.php`: shared head and closing markup.
- `page-templates/*.php`: one template per Build4U page.
- `404.php`: Build4U 404 page.
- `index.php`, `page.php`, `single.php`, `archive.php`, `search.php`: fallback templates.
- `template-parts/content.php`: post summary used in lists.
- `content/`: markup for each page. `data/pages.json`: titles, descriptions, schema and asset lists.
- `css/pages/`: page-only CSS files.
- `assets/`: CSS and JavaScript for the Build4U pages.
