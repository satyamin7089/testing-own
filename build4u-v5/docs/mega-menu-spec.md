# Mega menu specification (v5)

## Structure

Full-width panel, max 1240px, 24px radius, ice tint (`--g-panel`), glow edge via shadow, no 1px border.

| Region | Width | Contents |
|--------|-------|----------|
| Rail | ~34% | 5 services: icon, name, one-line benefit, chevron |
| Preview | ~42% | Abstract SVG, two-sentence benefit, 3 bullets, "Explore X →" |
| Utility | ~24% | Solutions (CRM, Custom Development, Ecosystem, Technology, Work, Pricing) and Resources (Journal, About, Contact) |
| Bottom bar | full | "Free digital presence review" CTA + WhatsApp link |

Markup is rendered once by `b4u_mega_menu()` in `inc/nav.php`; previews are pre-rendered `<div>`s shown/hidden with `hidden` and `aria-hidden`, so there is no layout shift when the panel opens (absolute positioning within a reserved container).

## Keyboard model

| Key | Behaviour |
|-----|-----------|
| Enter / Space on "Services" | Opens the panel, focus moves to the first rail item |
| Arrow Down / Up in the rail | Moves within services, wraps at the ends |
| ArrowRight | Moves focus into the preview pane |
| Esc | Closes the panel, focus returns to the trigger |
| Tab | Leaves the panel (no focus trap on desktop) |
| Hover | 120ms intent delay before opening; 220ms close delay |

`role="button"` on the trigger with `aria-expanded`, `aria-controls`; panel is `role="group"` with `aria-label="Services menu"`. Rail items are real links, so middle-click and "open in new tab" work.

## Motion

180ms lift + fade, `cubic-bezier(.22,.61,.36,1)`. The panel is `visibility: hidden; opacity: 0; transform: translateY(-6px)` when closed and `is-open` reverses it. Under `prefers-reduced-motion: reduce`, both the transform and the transition are removed — it appears instantly.

## Header behaviour

Transparent over the hero, then `.is-stuck` adds the frosted background once `scrollY > 24`. Scroll direction hides the header on the way down and reveals it on the way up, driven by a single `requestAnimationFrame` loop with a 6px threshold (no per-event layout reads).

## Mobile drawer

* Full-screen panel, `aria-modal="true"`, focus trap, `Esc` and the back button (`history.pushState` + `popstate`) both close it.
* Scroll lock via a class on `<html>`; safe-area padding respected (`env(safe-area-inset-bottom)`).
* Accordion for Services; every target is at least 44×44px.
* Footer block: call, WhatsApp, email, address.
