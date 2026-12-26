# E-1227-B: sizing review, mobile + laptop (owner, 27 Dec)
Owner: the live site (old look + new content, E-1226-T) — check only SIZES against company/industry standards and fix what is off. NO design change, NO colour/theme change, NO text change, NO section added/removed.

## Standards to measure against
| Item | Standard (source) |
|---|---|
| Tap targets (buttons, links in menus, icons, stepper +/-) | at least 44x44 px; never below 24x24 (WCAG 2.2 AA 2.5.8; Apple HIG 44pt; Material 48dp) |
| Space between tap targets | at least 8 px |
| Body text | 16 px on mobile, 16-18 px on laptop; secondary text not below 14 px; line-height 1.5-1.7 |
| Headings | clear steps: H1 mobile 28-34 / laptop 40-48; H2 mobile 22-26 / laptop 30-36; H3 18-22 |
| Line length | 60-80 characters on laptop (max-width of text blocks ~680-760 px) |
| Form fields | height 44-48 px; input font 16 px on mobile (stops iPhone zoom) |
| Buttons | height 44-52 px; same height for buttons of the same kind; full width on mobile where they sit alone |
| Container | max width 1140-1280 px on laptop; side padding 16-20 px mobile, 24-32 px laptop |
| Spacing | 8-px grid (8/16/24/32/48/64); section padding mobile 40-56 px, laptop 64-96 px; same spacing between same-kind sections |
| Cards in one row | same width, same image height (one aspect ratio), buttons aligned at the bottom |
| Images | fixed aspect ratio, width/height set (CLS 0), no stretching or squeezing; hero on mobile not taller than ~70% of the screen before the first button |
| Fixed bars (donate bar, WhatsApp) | do not cover content or each other; bottom bar 56-64 px |
| No horizontal scroll | at 360, 375, 390, 414, 768, 1024, 1366, 1440, 1920 |

## Pages
Home, header + menu (open), footer, /donate/, all product pages incl. /kaffarah/ and 6812 (D-098a), /community-kitchen/, /appeals/, /about/, /our-work/ + /our-work/impact/, /terms-conditions/, one blog article, checkout + thank-you (test, cart emptied).

## Steps
1. Measure (computed sizes in the browser) at 375 and 1366 (spot-check 360 and 1920). Table per page: item | now | standard | OK/FIX. Screenshots of every FIX.
2. Fix only sizes (CSS: font-size, line-height, padding, margin, width/height, gap, max-width, aspect-ratio). Behind a preview switch first. No colour, font family, layout order or text change.
3. Preview + before|after screenshots at 375 and 1366. Stop; owner says "haan" in this window before live.
4. After live: cache clear, plain URL check, 176+ URLs open, title/meta same, checkout 1 kit = ₹1,586, Lighthouse mobile CLS not worse.
Rollback switch + command in docs/drafts/ROLLBACK-DESIGN-V2.md. Backup first. Desk: button-colour-layout checklist. Log + push.
