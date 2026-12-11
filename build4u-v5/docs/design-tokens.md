# Build4U — design tokens

`assets/css/tokens.css` is the single source of truth. `theme.json` mirrors the same values so the editor and the front end cannot drift.

## Colour

| Token | Value | Role |
|-------|-------|------|
| `--c-ice-50` | `#f5f9ff` | Page background |
| `--c-ice-100` | `#eaf2fe` | Tinted sections, chips |
| `--c-ice-200` | `#dbe7fb` | Deepest ice tint |
| `--c-navy-900` | `#0b1220` | Body text, dark bands |
| `--c-navy-800` | `#0f1b2d` | Dark band gradient stop |
| `--c-blue-600` | `#2563eb` | Primary action, links |
| `--c-blue-700` | `#1d4ed8` | Hover, emphasis text on light |
| `--c-cyan-500` | `#06b6d4` | Accent, gradient end |
| `--c-text` | `#26374a` | Running copy |
| `--c-muted` | `#52657c` | Secondary copy |
| `--c-success` | `#047857` | Success state |
| `--c-danger` | `#b42318` | Error state |

Ratio target: roughly 70% light surfaces, 30% dark (engine band, CRM hero panel, quote panel, technology analytics band, CTA band, footer).

Elevation is ambient, never a hard 1px rule: `--shadow-soft`, `--shadow-raised`, `--shadow-floating`, plus `--glow-blue` for focus-adjacent emphasis. The only hairline in the system is `--c-line` used as an inset divider inside lists, never as a card border.

## Type

* **IBM Plex Sans only** — display, headings, body and UI. Four weights (400/500/600/700), all self-hosted WOFF2, `font-display: swap`.
* `--fs-display` → `--fs-h4` are `clamp()`; body copy is 17px with `--fs-lead` for intros.
* Technical figures use the system monospace stack (`--font-mono`) — no extra font request.
* Two fonts preload (`plex-600`, `plex-400`); 100 KB of font files total.

## Artwork

Three generated brand visuals, abstract only (no photography, no devices, no people), each in three widths:

| File | Used on | Size |
|------|---------|------|
| `hero-glass-{600,860,1180}.webp` | Homepage hero (`fetchpriority="high"`) | 26 / 45 / 72 KB |
| `orbs-{520,760,1120}.webp` | Featured service card | 12 / 21 / 35 KB |
| `mesh-{720,1080,1600}.webp` | Every page banner, the "system" band and closing bands | 6 / 14 / 35 KB |

They carry the palette directly, so the hero has real visual weight without a single stock image or mockup.

## Space, radius, motion

* Spacing scale: 4, 8, 12, 16, 24, 32, 48, 64, 96, 128 (`--s-1` … `--s-10`), section rhythm via `--section-y`.
* Radius: 12 (`--radius-sm`), 16 (`--radius-md`), 24 (`--radius-lg`), 32 (`--radius-xl`), pill.
* Grid: 12 columns, max 1240px, gutters through one `--gutter` variable (24 / 20 / 16).
* Breakpoints: 480, 768, 860, 1024, 1200 — plus 960 for the sticky split (measured, disabled below).
* Motion: `--dur-fast` 120ms, `--dur` 180ms, `--dur-slow` 320ms, all with `cubic-bezier(.22,.61,.36,1)`. Every transform/opacity animation is disabled inside `@media (prefers-reduced-motion: reduce)`.

## Icons

One inline sprite in `b4u_sprite()`, printed once in the footer. 39 symbols on a 24×24 viewBox, `stroke-width: 1.75`, `stroke: currentColor`, `fill: none`. Call sites use `b4u_icon( $name, $class, $label )`, where an empty label means decorative (`aria-hidden`).
