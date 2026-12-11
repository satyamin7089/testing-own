# CRM lead flow

Visitors never see a CRM vendor's interface. Every form on the site is theme markup; the CRM is reached server-to-server.

```
Visitor
  │  fills a theme-styled form (contact, service pages, CTA bands, footer)
  ▼
assets/js/forms.js  ── validates inline, adds honeypot + time trap + attribution
  │  POST /wp-json/b4u/v1/lead   (JSON, X-WP-Nonce)
  ▼
build4u-core → b4u_core_rest_lead()
  ├─ nonce check (wp_verify_nonce 'wp_rest')        → 403 on failure
  ├─ honeypot filled?                               → silent 200, dropped
  ├─ submitted < 2s after render?                   → 422
  ├─ per-IP rate limit (10 / hour, hashed IP)       → 429
  ├─ sanitize → validate (name, email, phone, consent)
  ├─ queue entry (id ld_YYYYmmddHHMMSS_xxxxxx)
  ▼
b4u_core_deliver()  ── wp_remote_post, 12s timeout, Authorization: Bearer …
  ├─ 2xx  → queue entry removed, last_sync updated
  ├─ 4xx/5xx/timeout → entry stays queued, next retry 30s → 1m → 2m → 4m … (max 30m)
  └─ email copy to the team on every submission (can be switched off)
  ▼
Browser receives { ok, queued, delivered, message }
  ├─ delivered → inline success panel, optional redirect to /thank-you/
  └─ queued    → "Saved… will be delivered automatically" (same success tone)
```

## No-JavaScript fallback

`inc/template-hooks.php` handles a normal POST: `admin_post_nopriv_b4u_lead`. It applies the same sanitisation and validation, then calls `b4u_core_capture_lead()` when the plugin is active, or stores the lead in `b4u_lead_fallback_queue` and emails the team when it is not. The visitor is redirected to `/thank-you/?status=sent|queued|invalid|rate`, and `b4u_thank_you_status()` renders the matching state.

## Field map

Internal key → default remote key (editable in **Build4U Core → Field mapping**):

| Internal | Remote | Notes |
|----------|--------|-------|
| `name` | `name` | required, ≥2 characters |
| `company` | `company` | optional |
| `email` | `email` | required, `is_email()` |
| `phone` | `phone` | required, ≥8 digits |
| `website` | `website` | optional, `esc_url_raw` |
| `service_interest` | `service_interest` | from the select field |
| `requirement` | `requirement` | textarea, sanitised |
| `preferred_contact` | `preferred_contact` | Email / Phone / WhatsApp |
| `page_url` | `page_url` | page the form was on |
| `referrer` | `referrer` | document.referrer |
| `utm` | `utm` | object: source, medium, campaign, term, content |
| `gclid` | `gclid` | Google click id when present |
| `consent` | `consent` | boolean, mandatory |
| `consent_at` | `consent_at` | UTC timestamp of the consent |
| `submitted_at` | `submitted_at` | UTC timestamp, set server-side |
| `ip_hash` | *(not sent)* | stored locally only, for rate limiting |
| `user_agent` | *(not sent)* | stored locally only |

Payload envelope: `{ event: "lead.created", lead_id, fields: {…}, site, plugin }`, `Content-Type: application/json`, `X-Build4U-Lead: <lead_id>`.

## Admin screen

`wp-admin → Build4U Core`:

* Connection state (configured / not configured), queued count, last successful sync, last error.
* Fields for webhook URL, bearer token, notify email and thank-you URL.
* Field-mapping editor (`internal=remote` per line, `#` comments).
* Queue table: lead id, name + email, attempts, next retry time, last error, **Replay now**.
* Demo content import.

## Failure behaviour

| Failure | Result |
|---------|--------|
| CRM unreachable / timeout | Lead stays queued, retried with backoff, email already sent |
| CRM returns 500 | Same |
| CRM returns 401 | Same, error surfaces in the admin screen |
| Plugin deactivated | Theme fallback stores the lead and emails it |
| Cron never runs | Queue survives in the options table; replay is manual |
| Duplicate submission | Two entries; no silent de-duplication (deliberate — never guess intent) |

## Data protection

Only a hashed IP is retained. Consent and its timestamp travel with the payload. Failed payloads contain personal data, so the queue is capped at 300 entries and is deleted on plugin uninstall.
