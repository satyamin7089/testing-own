# Design tokens — Build4U 6.1 "Poster"

The lockstep reference for colour, type, spacing, geometry and the graphic
vocabulary. If a value is not in this file, it does not belong in the theme.

---

## 1. Idea

6.0 was a ledger: bone paper, hairlines, restraint. 6.1 is the poster version of
the same business — ink canvas, one hot signal, and a **drawing in every
section** instead of a paragraph.

Three rules hold it together:

1. **Every section carries a figure.** Not decoration: a pipeline, a funnel, a
   SERP, a calendar, a gauge. If a section has no argument to draw, it does not
   ship.
2. **Graphics are geometry, never pictures.** All artwork is inline SVG built
   from lines, bars, arcs and type. No rasters, no icon libraries, no
   illustrations downloaded from anywhere.
3. **One accent does the shouting.** Vermilion for signal. Acid lime marks live
   data only (SLA, online, newsletter). Everything else is ink and bone.

## 2. Palette

| Token | Value | Role |
| --- | --- | --- |
| `--ink` | `#0b0b0c` | Page canvas |
| `--ink-1` | `#101014` | CTA band, deep panels |
| `--ink-2` | `#16161c` | Cards, scene plates |
| `--ink-3` | `#1e1e26` | Nested chips, skeleton bars |
| `--ink-4` | `#262630` | Tracks, rails |
| `--paper` | `#f2efe6` | Bright sections |
| `--paper-1` | `#e9e4d6` | Table heads, secondary fills |
| `--paper-2` | `#dcd5c2` | Hairlines on paper |
| `--paper-card` | `#fffdf7` | Cards on paper |
| `--accent` | `#ff4a17` | Signal: labels, links, primary buttons |
| `--accent-2` | `#ff8a5c` | Hover |
| `--accent-deep` | `#d4360a` | Text-safe accent on paper |
| `--lime` | `#d6f24b` | Live data only |
| `--on` | `#f4f1e9` | Text on ink |
| `--on-2` | `#a9a9b3` | Secondary on ink |
| `--on-3` | `#75757f` | Tertiary on ink |
| `--tx` | `#0d0d10` | Text on paper |
| `--tx-2` | `#3e3e46` | Secondary on paper |
| `--tx-3` | `#6b6b75` | Tertiary on paper |

**Tone scoping.** `.section` sets the ink foreground set; `.section--paper` swaps
it for the paper set. Components read `--fg`, `--fg-2`, `--fg-3`, `--rule`,
`--card`, `--card-fg`, so no component needs a paper variant. Panels and figure
plates stay ink on both tones — that is what makes them read as printed plates.

## 3. Type

IBM Plex Sans 400/500/600/700, IBM Plex Mono 400/500 — self-hosted WOFF2, latin
subset, preloaded: Sans 600, Sans 400, Mono 400.

| Token | Value | Use |
| --- | --- | --- |
| `--fs-display` | `clamp(2.6rem, 5.8vw, 4.9rem)` | Homepage hero, CTA title |
| `--fs-h1` | `clamp(2.15rem, 3.6vw, 3.4rem)` | Page hero title |
| `--fs-h2` | `clamp(1.8rem, 2.8vw, 2.7rem)` | Section titles |
| `--fs-h3` | `clamp(1.12rem, 1.4vw, 1.32rem)` | Tile headings |
| `--fs-body` | `1.0625rem` / 1.62 | Body |
| `--fs-lead` | `clamp(1.06rem, 1.25vw, 1.22rem)` | Hero and section leads |
| `--fs-label` | `0.6875rem` | Mono labels, `.16em` tracking |

Display weight 700, tracking `-0.055em`, line-height 0.9. Section titles weight
600, tracking `-0.04em`. Mono labels are uppercase, `0.18em`–`0.2em` tracking,
never larger than 11px except the rail numerals.

## 4. Geometry

| Token | Value |
| --- | --- |
| `--container` | `1300px` |
| `--gutter` | `clamp(18px, 4.2vw, 48px)` |
| `--radius` | `2px` |
| `--section-y` | `clamp(60px, 7vw, 112px)` |
| `--header-h` | `72px` / 62px under 900 |
| `--utility-h` | `34px` / 0 under 900 |

**Hairline grids.** Repeated items (bento tiles, figures, steps, prices, cases,
case results) are built with `gap: 1px; background: var(--rule)` on a solid card
fill. That gives a true 1px rule at any zoom, no border doubling, and collapses
cleanly to one column.

## 5. Section vocabulary

| Block | Class root | What it draws |
| --- | --- | --- |
| Hero poster | `.hero-poster` | Eyebrow, display title, lead, actions, framed figure, 4-cell rail |
| Ticker | `.ticker` | Duplicated mono strip, CSS translate, pauses on hover |
| Figures | `.figures` | Four numerals, each with an accent sparkline |
| Bento | `.bento` | Tiles with mini-scene art; first tile is the accent plate |
| Split | `.split--7-5 / 6-6 / 5-7` | Copy + sticky aside (panel) |
| Panel | `.panel` | Ink slab, numbered rows, accent top rule |
| Steps | `.steps` | Four numbered stages on a hairline grid |
| Rows | `.rows` | Index, title, body, arrow; accent wash on hover |
| Timeline | `.timeline` | Year rail + body |
| Cases | `.cases` | Art plate + results strip, sides alternate |
| Prices | `.prices` | Three plates, middle inverted |
| Quote | `.quote` | Oversized mark, balance-set text |
| FAQ | `.faq` | Native `<details>`, plus/minus drawn in CSS |
| CTA | `.cta` | Dot-matrix field, poster title, stacked actions |
| Table | `.table` | Mono head, hairline rows, accent hover |
| Scope | `.scope` | Copy + capability ring built from the pill list |
| Showcase | `.showcase` | Copy + large device plate, mirrorable |
| Diagram | `.diagram` | Copy + legend + full scene |

## 6. The scenes

All live in `templates/*.php` as literal SVG — no PHP functions, no JS.

| Scene | ViewBox | Used on |
| --- | --- | --- |
| Pipeline board | 660×470 | Home hero, CRM |
| Orbit (5 → 1) | 680×600 | Home diagram, Services hero |
| Stack (4 layers) | 680×540 | About hero |
| Enquiry path | 720×340 | Contact, thank-you, terms |
| Growth chart | 640×420 | Pricing hero |
| Page system | 640×440 | Work hero |
| Browser plate | 760×520 | Home showcase, Website4U |
| Phone thread | 380×680 | Home showcase, WhatsApp4U, Contact |
| Funnel | 680×470 | Services, service pages |
| Network (12 systems) | 700×520 | CRM, Ecosystem |
| Radar | 580×500 | Technology |
| Gauge | 520×400 | Technology, service pages |
| Content calendar | 680×400 | Journal, SMO4U |
| SERP | 700×470 | SEO4U, work case |
| Campaign room | 700×460 | Marketing4U, work case |
| Code editor | 700×460 | Custom development, privacy |
| Dot matrix | 640×320 | CTA band, FAQ |
| Capability ring | 680×600 | Scope bands (built from the pill list) |
| Mini plates | 240×120 | Bento tiles, six variants |

Scene rules: ink `#14141a` or `#0b0b0c` background, 1px strokes at 14–28%
opacity, accent for the one thing that matters, mono 6–9px labels, no gradients
except the single radial glow and the chart fill. Text inside SVG never exceeds
11px and is never used for copy that must be read on a phone.

## 7. Motion

- Reveals: `[data-reveal]` → `.is-visible`, 14px rise, 0.7s, once.
- Ticker: 46s linear loop, duplicated track, mobile-safe.
- Hover: 3–4px arrow travel, card fill shift, tile art scale 1.04.
- Everything is disabled under `prefers-reduced-motion`.

## 8. Files

```
assets/css/tokens.css       palette, type, geometry
assets/css/base.css         fonts, reset, typography, header, footer, forms, WP templates
assets/css/graphics.css     scene plates, corner ticks, grid fields, ticker, reveal
assets/css/components.css   the 20 blocks above
assets/css/mega-menu.css    half-screen services panel
assets/css/pages/*.css      thirteen per-template layers
```
