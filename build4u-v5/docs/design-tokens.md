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

All artwork is code: inline SVG and CSS gradients. There are no raster images in the design.

| Where | How it is drawn |
|-------|-----------------|
| Homepage hero | Inline SVG (glass panels, orbit rings, dot field, bar mark) inside `.art-frame--vector` |
| Featured service card | CSS: two blurred radial glows, 44px grid mask, two orbit rings (`.bento__*`) |
| Service diagram | `orbit_svg` composition — five nodes on a ring around a gradient core |
| Case studies | Inline SVG charts, flow diagram and module grid |
| Case art | SVG gradient chart / flow / grid variants |
| Dark bands and banners | `--band-mesh`: layered radial + conic gradients with a masked grid (`.band-mesh`) |
| Closing band | Same mesh, plus the type stack |

Why: vector art is a few hundred bytes, scales to any breakpoint without srcset, never blocks LCP, and can be restyled from CSS variables when the palette changes.

