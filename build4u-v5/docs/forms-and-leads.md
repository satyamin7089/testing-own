# Forms and leads

There is no CRM, no external form service and no plugin. A single code path handles every enquiry.

```
Form (theme markup, native <form>)
  │  action = admin-post.php · hidden action=b4u_lead_fallback · nonce
  ▼
b4u_handle_lead_fallback()            inc/template-hooks.php
  ├─ nonce check                        → redirect /thank-you/?status=error
  ├─ honeypot field (company_url)       → silent redirect, nothing stored
  ├─ time trap (< 2s from render)       → status=error
  ├─ per-IP limit, 5 per hour           → status=rate
  ├─ sanitise + validate                → status=invalid
  ├─ store: option b4u_lead_fallback_queue (last 200 entries)
  └─ email: wp_mail to admin_email      → status=sent
  ▼
/thank-you/  →  b4u_thank_you_status() renders sent | queued | invalid | rate | error
```

JavaScript (`assets/js/forms.js`) only improves the first step: inline validation before the round trip, `aria-invalid` on the failing field, an `aria-live` status line, a disabled button while submitting, and a honeypot check. It never posts anything itself, so the native form remains the single source of truth and works with JavaScript disabled or behind any cache.

## Fields

`name` (required, ≥2 chars) · `company` · `email` (required, valid) · `phone` (required, ≥8 digits) · `website` · `service` · `message` · `preference` (Email / Call / WhatsApp) · `consent` (required checkbox) · `page_url` · `form_context` (which form) · `form_started_at` (time trap) · `company_url` (honeypot).

## Why no CRM

Build4U sells CRM integration as a service, but this website does not need the plumbing: one business, a handful of enquiries a day, and a team that reads email. Storing the last 200 submissions plus an email per enquiry means nothing is lost, with zero moving parts and nothing to break on a Sunday.

If a CRM is connected later, it belongs at the end of `b4u_handle_lead_fallback()` — one function, one place, no plugin.

## Reading stored enquiries

```sql
SELECT option_value FROM wp_options WHERE option_name = 'b4u_lead_fallback_queue';
```

Or add a small admin page later; the data is a plain array of sanitised payloads.
