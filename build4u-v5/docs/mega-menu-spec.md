# Mega menu — V6

## Shape

Half the screen, centred under the header, no inner scroll.

```css
.mega {
  position: absolute;
  top: calc(100% + 1px);
  left: 50%;
  width: min(720px, calc(50vw + 60px));
  transform: translate(-50%, -6px);
}
```

The panel is centred on the header container (`.site-header__inner` is the
positioning context), so it opens directly under the navigation instead of
flying to the right edge. At 1440px it is 720px wide; at 1024px it is ~572px.

## Structure

| Region | Contents |
|--------|----------|
| Services column (60%) | Five services — icon, name, one-line benefit, hover arrow — plus “All services” |
| More column (40%) | **Solutions:** CRM & Integrations, Custom development, Ecosystem, Technology, Work, Pricing. **Resources:** Journal, About, Contact |
| Foot bar | “Free presence review” button + WhatsApp link |

No tab panes, no preview switching, no scroll container. Every row is an `<a>`.
Labels are 9px monospace, uppercase; the panel background is paper with hairline
dividers and a 1px border, matching the ledger language.

## Interaction

| Trigger | Behaviour |
|---------|-----------|
| Pointer over trigger | Opens after 110ms intent |
| Pointer leaves | Closes after 240ms grace |
| Click / Enter / Space | Toggles; focus moves to the first link |
| ArrowDown | Opens and focuses the first link |
| Esc | Closes, focus returns to the trigger |
| Tab past the last link | Closes (focus-out, no trap) |
| Outside pointerdown | Closes |
| Any link click | Closes, navigation proceeds |

`aria-expanded` on the trigger, `aria-controls="mega-services"`, `aria-hidden`
on the panel. 160ms fade + 6px lift, `prefers-reduced-motion` respected.

## Mobile

Below 1025px the panel is hidden and the drawer takes over: right-hand panel
`min(460px, 100%)`, hairline sections, focus trap, Esc, backdrop click,
back-button close, scroll lock, 44px targets, full contact block in the footer.
