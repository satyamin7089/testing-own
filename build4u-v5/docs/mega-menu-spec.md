# Mega menu specification (v5.1)

## Shape

Half the screen, never more. The panel is anchored to the right edge of the header:

```css
.mega { width: min(660px, calc(50vw - var(--s-4))); border-radius: var(--radius-xl); }
```

At 1024px wide that is 496px; at 1440px it is 660px. It never spans the viewport, never covers the hero copy, and **never scrolls internally** — the content is eight links and five service rows, roughly 470px tall.

## Structure

| Column | Width | Contents |
|--------|-------|----------|
| Services | ~57% | Five services: icon, name, one-line benefit, arrow. Plus "All services". |
| More | ~43% | **Solutions:** CRM & integrations, Custom development, Ecosystem, Technology, Work, Pricing. **Resources:** Journal, About, Contact. |
| Footer bar | full | "Free presence review" button + WhatsApp link |

No tab panes, no preview switching. Every row is `<a href>`, so hover, keyboard, middle-click and "open in new tab" all behave normally — there is no state to switch, and no second click.

## Interaction

| Trigger | Behaviour |
|---------|-----------|
| Pointer over trigger | Opens after 110ms intent delay |
| Pointer leaves trigger/panel | Closes after 240ms grace |
| Click / Enter / Space | Toggles; on open, focus moves to the first link |
| ArrowDown on trigger | Opens and focuses the first link |
| Esc | Closes; focus returns to the trigger if focus was inside |
| Tab past the last link | Closes (focus-out, no trap) |
| Outside pointerdown | Closes |
| Click on any link | Closes immediately, navigation proceeds |

`aria-expanded` on the trigger, `aria-controls="mega-services"`, `aria-hidden` on the panel, `role` left as plain divs — it is a disclosure, not a tabset.

## Motion

180ms lift + fade on `cubic-bezier(.22,.61,.36,1)`, `transform-origin: top right`, 8px rise and 0.985 scale. Under `prefers-reduced-motion: reduce` there is no transform and no transition.

## Header behaviour

Transparent over the hero, `.is-stuck` frosted state after 24px, hide on scroll down / reveal on scroll up with a 4px threshold inside a single `requestAnimationFrame`, and the panel stays open while scrolling inside it.

## Mobile drawer

Separate component, below 1025px: full-screen panel, `aria-modal`, focus trap, Esc, backdrop click, back-button close (`pushState`/`popstate`), scroll lock on `<html>`, 44px minimum targets, service accordion, and a close button in the top corner. Resizing to desktop closes it and releases the scroll lock.
