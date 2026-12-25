# E-1226-F: mobile fixes on /kaffarah/ + text alignment site-wide (owner, 25 Dec, D-093o)

Owner (mobile view): the donate card is at the bottom, but on every other page it sits at the top. Cards sit inside cards (white box > orange box > box). Try justified text on every page; keep it where it looks good, use left where the gaps look bad.

Checked by the thinking window at 375px (live, read-only):
- The donate form on /kaffarah/ is at y=11,499 of a 14,117px page. Cause: the `lg:grid lg:grid-cols-3` layout puts the sidebar AFTER `lg:col-span-2` on mobile.
- Every `section.kf-sec` is a card (24px padding + border + bg) inside a 16px container. Inside it sit more boxes (`.kf-facts`, `details`, `.daan-related`, `.kf-hindi-btn`). The text column is only 277–295px wide.
- Justify test: at 295px the gaps are big ("who   are   eligible   to   receive"). At 343px (sections flattened) there are still visible gaps. On desktop the column is wide and justify looks clean.

## 1. Donate card on top (mobile, < 1024px)
- On /kaffarah/ show the donate card (Number of kaffarahs + Total + "Give Kaffarah") right after the hero / first facts line, the same way the other donation pages do. Check how /community-kitchen/ or the product pages do it, and use the same pattern (CSS `order` or the same template part). No second form, no duplicate IDs; the form must still submit.
- Desktop (≥1024px): no change; the sidebar stays on the right.

## 2. No card inside a card (mobile, < 768px)
- `.kf-sec` on mobile: no border, no background, no shadow, padding 0 (just spacing between sections). The inner boxes (`.kf-facts`, the Terms `details`, `.daan-related`) stay as the ONLY box.
- Scan the whole site at 375px for the same thing: any box with a border/background/shadow that has 2 or more such boxed ancestors. Fix it the same way (the outer one goes flat on mobile). The footer UPI card (`.footer-bank > .upi-card`) is also on the list. List each page + element before/after.
- Desktop: no change.

## 3. Text alignment, site-wide (pages + posts + products, body `p` and `li`)
- Desktop/tablet (≥768px): `text-align: justify` for body text in the content column only (not headings, buttons, cards with 1–2 lines, tables, the footer, the header).
- Mobile (<768px): `text-align: left` (owner rule: where the gaps look bad, left).
- Hindi/Urdu text: same rule.
- Take screenshots at 375 and 1366 of: home, /kaffarah/, /community-kitchen/, one English article, one Hinglish article, a product page. If justify on desktop shows big gaps anywhere, keep left there and say which page.

## Rules
- Backup first (server ~/backups-daan/e1226f, PC d:\claude\daan-backups\e1226f-2026-12-25).
- CSS/layout only: no text, title, meta, URL or schema changes (D-082 untouched).
- Clear the cache, check the plain URL, give before/after screenshots at 375 and 1366, and check that the /kaffarah/ checkout still works (add 1 → cart ₹2,400, then empty the cart).
- Guard count unchanged (1).
- Log + commit + push.
Desk check: design checklist (no new text).
