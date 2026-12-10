# Build4U V3 WordPress theme

Version: **3.0.0**. This is a standalone theme in `build4u-v3/`; it does not replace `build4u/` or `build4u-v2/`.

## Install

Copy the `build4u-v3` folder into `wp-content/themes/` and activate **Build4U V3**. On first activation, the theme creates any missing Build4U pages and a primary navigation menu. Existing pages and the configured home page are not replaced. If no static front page is configured, the new Home page becomes the front page. Existing route pages are rendered by their V3 template or the slug-based fallback.

Set **Settings → Permalinks → Post name** and save for clean URLs. Check **Settings → General → Administration Email Address**: the contact form sends enquiries to that WordPress administrator address through `wp_mail()`. Configure reliable site email delivery (for example, the site's existing mail transport) before launch. The form has required fields, native browser validation, a WordPress nonce, sanitization, consent, a honeypot, rate limiting and success/error feedback. Enquiries use the site administrator email by default. To route them to a CRM, open **Appearance → Build4U V3 CRM**, add a public HTTPS webhook and optionally a bearer secret. Delivery is server-to-server; if it is not configured or fails, the site emails the administrator as fallback. The webhook receives a `lead.created` JSON event and should be tested against a staging endpoint before launch.

## Pages and routes

- `/` — Home
- `/services/` — Services overview
- `/services/website4u/`, `/services/whatsapp4u/`, `/services/seo4u/`, `/services/smo4u/`, `/services/marketing4u/` — distinct service pages
- `/solutions/`, `/case-studies/`, `/pricing/`, `/resources/`, `/about/`, `/contact/`
- `/privacy-policy/`, `/terms/`
- WordPress posts, archives, search and 404 use theme fallbacks.

The theme registers matching page templates. The front page is also supported by `front-page.php`. The existing useful URLs are retained. If a page with one of these paths already exists, V3 uses it rather than creating a duplicate.

## Contact details used

- Email: `support@build4u.in`
- Phone: `+91 700 760 7191`
- WhatsApp: `https://wa.me/917007607191`
- Address: MIG-49, Barra-6, Kanpur, Uttar Pradesh 208027, India
- Ownership: Build4U.in is owned by ASRSBot Technology.

## Images and visual direction

Original, separately generated still-life art is stored in `assets/images/`; 640-pixel optimized alternatives are in `assets/images/responsive/`. Inline images use `srcset`, and the homepage switches to its smaller hero background on narrow screens. `assets/images/manifest.json` maps each file to its pages, purpose and intentional omissions. The service imagery is conceptual and is not presented as client work or results. Case Studies explicitly explains that no verified and approved work examples were present in the source materials.

## Maintenance

- `functions.php`, `inc/core.php`, `inc/forms.php`: uniquely prefixed V3 setup, route/template logic, page content and lead handler.
- `templates/`: WordPress page-template entry points.
- `style.css`: complete responsive styles and motion fallbacks.
- `assets/js/v3.js`: mobile navigation, reveal and restrained hero movement.
- `inc/seo.php` adds page/post title and meta-description fields plus canonical, Open Graph, Twitter and organization/service JSON-LD metadata. It skips its frontend tags when common SEO plugins are detected. All theme functions and constants use the `b4v3` / `BUILD4U_V3` prefix.

The privacy and terms copy is a practical starting point, not legal advice. Confirm it against actual hosting, email, data retention, integrations and jurisdiction before publishing.
