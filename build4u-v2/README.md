# Build4U v2 WordPress theme

Build4U v2 is a standalone WordPress theme inspired by the visual system in the existing Build4U site. It uses a dark navy canvas, bright cyan accents, a consistent Plus Jakarta Sans / Sora / Space Grotesk type system, a 3D-inspired motion system, global header and footer, and separate CSS and JavaScript for every page template. Typography uses fixed pixel sizes with explicit responsive breakpoints and does not use `rem` or `clamp()`. Each core page has at least ten content sections, excluding the shared header and footer. The theme includes two original illustrative 3D image sections and a preset-response chat demo. It does not depend on a page-builder, form, SEO, CRM or ecommerce plugin.

## Install

1. Zip the `build4u-v2` folder, then upload it from **Appearance → Themes → Add New → Upload Theme**, or copy the folder into `wp-content/themes/`.
2. Activate **Build4U v2**.
3. On a fresh WordPress site, activation creates the Home, Services, service, Solutions, Case Studies, Pricing, Resources, About, Contact, Privacy Policy and Terms pages; assigns the matching templates; sets Home as the front page if no front page is set; and creates a primary navigation menu if one is not already assigned.
4. Open **Appearance → Build4U CRM** to connect a CRM endpoint.
5. Set **Settings → Permalinks → Post name** and save for clean service URLs.

Existing pages, menus and a configured front page are not replaced. If a page already exists, check its assigned template under **Page → Template** after activation.

## CRM connection

The contact form is part of the theme and stays on your branded website. It posts to the site's own WordPress handler; when a CRM webhook is configured, the handler sends a JSON request from the server to the CRM. The visitor is never redirected to a hosted CRM form and the CRM secret is never placed in browser JavaScript.

In **Appearance → Build4U CRM**, provide an HTTPS URL for an endpoint you control. An optional bearer token is sent in the `Authorization` header; when set, the same secret signs the payload with an `X-Build4U-Signature` HMAC. The receiver should authenticate the request, validate the data and return a 2xx response only after the lead is safely accepted. If a CRM connection is not set up or delivery fails, the theme emails the site's WordPress admin address as a fallback.

The event is `lead.created`. Its JSON object contains `source`, `submitted_at`, and a `lead` object with `name`, `business`, `email`, `phone`, `service`, `form_context`, `preference`, `message`, `page`, `consent` and `consent_at`. Test this with a staging CRM endpoint before launch. Keep the endpoint and token private, use HTTPS, and collect only fields your process needs.

The floating quick-chat demo answers common topic questions with preset, in-browser replies. It does not contact a live agent, send chat text to a server or save chat history; the contact form remains the route for a real enquiry.

## SEO and content

The theme outputs a page title, a theme-default description, canonical URL, Open Graph metadata and Organization / Service JSON-LD without an SEO plugin. Pages and posts include a **Build4U Search Preview** editor box for a custom SEO title and meta description. Write for real search intent: research queries, map them to useful pages, publish accurate supporting content and review results over time. The theme makes no ranking guarantee.

The SEO copy is deliberately honest: organic visibility requires ongoing research and work; it is not a guaranteed 15-day or one-month result. Use the theme's templates as a starting point and adjust local service details, contact information and claims to match the business.

## E-commerce and custom functionality

A payment gateway does not automatically require WooCommerce. Where the gateway and the business requirements allow, a focused custom checkout can connect to the provider directly. WooCommerce or another commerce platform can still be the right choice for a catalogue, inventory, tax, shipping, subscriptions or established order workflows. Choose the smallest maintainable solution that meets the actual requirements; confirm payment-provider terms, security and compliance before launch.

The theme has no runtime dependency on a third-party plugin. That does not mean every plugin is unsafe: plugin risk depends on code quality, maintenance and configuration. Custom development can avoid carrying unused features, but it also needs disciplined review, testing, updates and security practices.

## Theme structure

- `functions.php` and `inc/`: setup, page templates, native lead handler, CRM settings, SEO metadata and page-specific extended sections.
- `templates/`: complete page templates, each selected by its own WordPress template entry.
- `header.php` and `footer.php`: global navigation, shared announcement, footer, quick-chat demo and document shell.
- `assets/css/global.css`: shared design tokens, typography, header, footer and form styling.
- `assets/css/pages/`: one page stylesheet per template.
- `assets/css/experience.css`: fixed-size type scale, responsive refinements, light-theme contrast, 3D surfaces and motion components.
- `assets/images/`: two compressed illustrative 3D images used in homepage feature sections.
- `assets/js/global.js`: shared navigation, theme switch, scroll reveals, 3D pointer tilt, reading progress and quick-chat interactions.
- `assets/js/pages/`: one page script per template.

No visual breadcrumb trail is used in page banners. Every inner-page banner uses the same layout, type scale, action placement and visual panel so headings can change without changing the banner system.
