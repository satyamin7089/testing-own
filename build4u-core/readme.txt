=== Build4U Core ===
Contributors: asrsbot
Requires at least: 6.5
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Companion plugin for the Build4U theme: content model, REST lead API with queue and retry, CRM sync admin and demo content.

== Description ==

Build4U Core provides everything the theme deliberately does not put in a theme:

* Content types: service, case_study, testimonial, faq, plan (+ service_group taxonomy).
* `POST /wp-json/b4u/v1/lead` — nonce-verified, rate-limited, honeypot and time-trap protected.
* A local queue with exponential-backoff retry, so a CRM outage loses no leads.
* Server-to-server delivery to a CRM webhook with a bearer token and a configurable field map.
* An admin screen at **Build4U Core**: connection status, last sync, failed payloads, manual replay, field mapping.
* Demo content import (admin button or `wp build4u seed`).

No third-party services, libraries or CDNs are required.

== Installation ==

1. Upload the `build4u-core` folder to `/wp-content/plugins/` and activate.
2. Go to **Build4U Core**, enter your CRM webhook URL and bearer token.
3. Keep "Email a copy of every enquiry" enabled until a live lead is confirmed in the CRM.
4. Click **Import demo content** to create the page set, menu and drafts.

== Security notes ==

* The REST route is intentionally public (visitors submit it) but requires a valid `wp_rest` nonce, honours honeypot and time traps, and limits each IP to 10 submissions per hour.
* Only a hashed IP fingerprint is stored; raw addresses are never written.
* The bearer token is stored in the options table. Restrict database access accordingly, and scope the token to lead creation only.
* Failed payloads stay in the queue and are never discarded automatically.

== Changelog ==

= 1.0.0 =
* Initial release: CPTs, lead API, queue/retry, admin sync screen, demo importer.
