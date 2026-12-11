# Design tokens — V6 “Ledger”

V6 is a deliberate break from the V5 look. V5 was soft: ice-white cards, rounded
corners, glassy gradients, floating orbs. V6 is a **studio ledger**: bone paper,
ink slabs, one copper accent, hairline rules, monospace indices and a
grid you can see. Nothing is rounded, nothing is glassy, nothing floats without
a line around it.

## Palette

| Token | Value | Use |
|-------|-------|-----|
| `--c-ink` | `#0e1411` | Dark slabs, primary buttons, diagrams |
| `--c-ink-2` | `#17201b` | Dark section panels |
| `--c-ink-3` | `#24312a` | Hover state on dark plates |
| `--c-bone` | `#f4f1e9` | Page canvas |
| `--c-bone-2` | `#eae4d7` | Inputs, insets |
| `--c-paper` | `#fffcf6` | Cards, plates, forms |
| `--c-copper` | `#b45f2b` | The only accent: indices, arrows, rules |
| `--c-copper-soft` | `#f2dccd` | Accent on ink |
| `--c-sage` | `#5f7c6b` | Secondary, rarely used |
| `--c-text` | `#222b25` | Body |
| `--c-text-soft` | `#55635a` | Secondary body |
| `--c-text-mute` | `#6d7a71` | Labels, captions |
| `--c-on-ink` | `#f4f1e9` | Text on ink |
| `--c-on-ink-soft` | `#c3c9bf` | Secondary text on ink |
| `--c-on-ink-mute` | `#97a096` | Labels on ink |

Hairlines: `--c-line` (`rgba(14,20,17,.14)`), `--c-line-2` (`.24`), `--c-line-strong` (`.4`), and `--c-line-ink` / `--c-line-ink-2` for dark slabs.

## Type

Two families, both IBM Plex, both self-hosted:

| Role | Family | Weights | Files |
|------|--------|---------|-------|
| Display, headings, body | IBM Plex Sans | 400 / 500 / 600 / 700 | 4 × WOFF2 |
| Labels, indices, numbers, table heads | IBM Plex Mono | 400 / 500 | 2 × WOFF2 |

* Headings use weight **500**, tracking `-0.035em`, line-height `0.98`–`1.05`.
* `--fs-display` `clamp(2.75rem, 1rem + 6.4vw, 6rem)` (hero).
* `--fs-h1` `clamp(2.25rem, 1.2rem + 4vw, 4.25rem)` (inner banners).
* `--fs-h2` `clamp(1.875rem, 1.1rem + 2.6vw, 3.25rem)` (section heads).
* Body 17px / 1.7. Labels are 11px mono, uppercase, `0.16em` tracking.
* Preloaded: Sans 600, Sans 400, Mono 400. Total 121 KB for six files.

## Space and structure

* Space scale `--s-1`…`--s-10` (4 → 120px), `--gutter` `clamp(20px, 4vw, 56px)`.
* `--container` 1240px; `--container-narrow` 760px.
* Section rhythm `--section-y` `clamp(64px, 7vw, 120px)`.
* Radii: `--radius: 2px`, `--radius-lg: 3px`. Nothing is pill-shaped except tags.
* Header height 78px (68px under 900px), sticky, one hairline under it.

## The visible grid

Two grid textures, both pure CSS:

* `.hero::before` and `.page-hero::after` — vertical hairlines every 25% plus horizontal lines, masked so they fade out. This is what makes the page read as a drawing sheet.
* `.grid-veil` — the same texture inside ink sections at 5% opacity, radial mask from the top-left.

## Artwork

All artwork is inline SVG or CSS. No raster images anywhere in the design.

| Where | How |
|-------|-----|
| Homepage hero | CRM pipeline board: SVG with four stages, nine enquiry cards, mono labels, “avg first reply 09 min” |
| Service loop | SVG orbit: five stations around a hairlined core, `FIG. 01 — THE LOOP` |
| Stack | SVG layered rows with numbered bands, `FIG. 02` |
| Enquiry path | SVG five-box flow with copper arrows, `FIG. 03` |
| Case chart | SVG bars + line with mono caption, `FIG. 04` |
| Module grid | SVG 3×3 hairlines, `FIG. 05` |
| Tile texture | CSS gradients + masked grids |

Figures are captioned like drawings (`FIG. 04 — ILLUSTRATIVE SHAPE, NOT A CLIENT RESULT`) because that is the honest register: the diagrams explain a system, they are not client results.

## Motion

* Reveals: 14px rise, 520ms, only when `.js` is present and only once per element.
* Hover: 200ms, colour and 3px shifts. No parallax, no scroll hijack.
* Reduced motion: all transitions and reveals collapse to instant.
