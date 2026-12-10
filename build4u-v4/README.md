# Build4U V4 WordPress theme

Version: **4.0.0**. This is a standalone theme in `build4u-v4/`; it does not replace `build4u/`, `build4u-v2/` or `build4u-v3/`. V4 keeps the established Build4U brand kit exactly — deep navy `#070b14`, ink `#03070e`, surfaces `#0d1524` / `#111c30`, text `#ffffff` / `#cbd5e1` / `#94a3b8`, cyan `#00d2ff` / `#0284c7`, the bar-chart logo mark, Plus Jakarta Sans (body), Sora (display), Space Grotesk (mono labels) and Fraunces (editorial accent), plus the dark/light theme system — and elevates the execution into a premium, animated agency experience.

## Install

1. Zip the `build4u-v4` folder, then upload it from **Appearance → Themes → Add New → Upload Theme**, or copy the folder into `wp-content/themes/`.
2. Activate **Build4U V4**.
3. On a fresh WordPress site, activation creates the Home, Services, service, Solutions, Case Studies, Pricing, Resources, About, Contact, Privacy Policy and Terms pages; assigns the matching templates; sets Home as the front page if no front page is set; and creates a primary navigation menu if one is not already assigned.
4. Open **Appearance → Build4U V4 CRM** to connect a CRM endpoint.
5. Set **Settings → Permalinks → Post name** and save for clean service URLs.

Existing pages, menus and a configured front page are not replaced. If a page already exists, check its assigned template under **Page → Template** after activation.

## Pages and routes

- `/` — Home (cinematic hero, marquee, services with imagery, honest proof standard, process, two image stories, FAQ, CTA band)
- `/services/` — Services overview (image hero, filterable service cards with imagery, connection visual)
- `/services/website4u/`, `/services/whatsapp4u/`, `/services/seo4u/`, `/services/smo4u/`, `/services/marketing4u/` — distinct service pages, each with its own image hero, problem/deliverables, page-specific interactive (payment-flow toggle, chat demo, SEO phase picker, social calendar, journey toggle), related services and CTA band
- `/solutions/` — Solutions (image hero, filterable solution cards)
- `/case-studies/` — Case Studies (honest proof standard; no invented clients, testimonials, awards, results or metrics)
- `/pricing/` — Pricing (scope-based guidance, no invented prices)
- `/resources/` — Resources (interactive digital-presence checklist with live count, practical field notes)
- `/about/` — About (image hero, principles, method, technology principle, Kanpur location)
- `/contact/` — Contact (WhatsApp / call / email channels, enquiry form, expectations)
- `/privacy-policy/`, `/terms/` — Legal pages (text-focused, no forced imagery)
- WordPress posts, archives, search and 404 use theme fallbacks.

The theme registers matching page templates (`Build4U V4: …`). The front page is also supported by `front-page.php`. If a page with one of these paths already exists, V4 uses it rather than creating a duplicate.

## Contact details used (from the project)

- Email: `support@build4u.in`
- Phone: `+91 700 760 7191`
- WhatsApp: `https://wa.me/917007607191`
- Address: MIG-49, Barra-6, Kanpur, Uttar Pradesh 208027, India
- Ownership: Build4U.in is owned by ASRSBot Technology.

No other phone, email, WhatsApp or form destinations are used. No client names, testimonials, awards, results, metrics or guarantees are invented.

## CRM connection and forms

The contact form is part of the theme and stays on your branded website. It posts to the site's own WordPress handler; when a CRM webhook is configured, the handler sends a JSON request from the server to the CRM. The visitor is never redirected to a hosted CRM form and the CRM secret is never placed in browser JavaScript.

In **Appearance → Build4U V4 CRM**, provide an HTTPS URL for an endpoint you control. An optional bearer token is sent in the `Authorization` header; when set, the same secret signs the payload with an `X-Build4U-Signature` HMAC. The receiver should authenticate the request, validate the data and return a 2xx response only after the lead is safely accepted. If a CRM connection is not set up or delivery fails, the theme emails the site's WordPress administrator address as a fallback.

The event is `lead.created`. Its JSON object contains `source`, `submitted_at`, and a `lead` object with `name`, `business`, `email`, `phone`, `service`, `form_context`, `preference`, `message`, `page`, `consent` and `consent_at`. Test this with a staging CRM endpoint before launch. Keep the endpoint and token private, use HTTPS, and collect only fields your process needs.

Forms include required fields, native browser validation, a WordPress nonce, sanitization, consent, a honeypot, a minimum-submit-time check, rate limiting and success/error feedback. The floating quick-chat demo answers common topic questions with preset, in-browser replies. It does not contact a live agent, send chat text to a server or save chat history; the contact form remains the route for a real enquiry.

## SEO and content

The theme outputs a page title, a theme-default description, canonical URL, Open Graph metadata and Organization / Service JSON-LD without an SEO plugin. Pages and posts include a **Build4U V4 Search Preview** editor box for a custom SEO title and meta description. The SEO copy is deliberately honest: organic visibility requires ongoing research and work; it is not a guaranteed 15-day or one-month result. The theme makes no ranking guarantee.

## Images and visual direction

Original, separately generated still-life/conceptual art is stored in `assets/images/`; 640-pixel optimized alternatives are in `assets/images/responsive/`. Inline images use `srcset` via `b4v4_image()`, and the homepage hero uses its smaller variant on narrow screens. `assets/images/manifest.json` maps each file to its pages, purpose and intentional omissions. Service imagery is conceptual and is not presented as client work or results. Case Studies explicitly explains that no verified and approved work examples were present in the source materials.

## Motion and accessibility

V4 uses purposeful motion: a signature hero entrance with slow image drift, layered ambient glows, a services marquee, scroll reveals with stagger, pointer tilt on image cards, subtle parallax, hover lifts and a button shine sweep. Motion respects `prefers-reduced-motion`, works with keyboard focus states, and avoids heavy dependencies. The light theme preserves contrast; the mobile action bar (Call / WhatsApp / Enquire) keeps contact one tap away.

## Theme structure

- `functions.php` and `inc/`: uniquely prefixed V4 setup, page templates, native lead handler, CRM settings, SEO metadata and page-specific extended sections (`b4v4_` / `BUILD4U_V4`).
- `templates/`: complete page templates, each selected by its own WordPress template entry.
- `header.php` and `footer.php`: global navigation, shared announcement, footer, quick-chat demo, mobile action bar and document shell.
- `assets/css/global.css`: shared design tokens, typography, header, footer and form styling (brand kit source of truth).
- `assets/css/pages/`: one page stylesheet per template.
- `assets/css/experience.css`: fixed-size type scale, responsive refinements, light-theme contrast and the V4 premium motion/imagery layer.
- `assets/images/`: original V4 artwork (see `manifest.json`).
- `assets/js/global.js`: shared navigation, theme switch, scroll reveals, 3D pointer tilt, reading progress, quick-chat, parallax, marquee and form polish.
- `assets/js/pages/`: one page script per template.

No visual breadcrumb trail is used in page banners. Inner-page heroes share a concise base structure for navigation clarity; below-hero narratives, visual rhythm and feature layouts are tailored to each template. The homepage uses a separate cinematic art direction.

The privacy and terms copy is a practical starting point, not legal advice. Confirm it against actual hosting, email, data retention, integrations and jurisdiction before publishing.
