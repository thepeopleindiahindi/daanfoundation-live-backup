# E-1226-Q: home page simplification + small design fixes (PLAN for owner approval, 25 Dec, thinking window)
Status: WAITING for the owner's approval. Do not run until the owner says "haan" (whole plan or named parts).

## Home today (live, desktop 1280; top y, height)
1. Hero slider "18 essentials for one family's kitchen" (89, 523) - buttons: Donate a Ration Kit (₹1,586), Community Kitchen
2. "Make a Donation" + "Choose How to Help" (611, 789) - 4 cause cards + donate box (₹500/1000/2500/5000, Continue to Donate)
3. "Current Campaigns" (1401, 1275) - 4 cards again, each "Donate"
4. "Our Impact" (2675, 740) - numbers
5. "Current Appeals" (3415, 494) - Winter + Ration again (Donate a Blanket / Lihaf / Ration Kit)
6. "Serving Humanity With Compassion Since 2020" (3909, 624) - about text
7. "How Your Donations Are Changing Lives" (4534, 795) - shows FAQ articles, not stories
8. "Latest News" (5329, 795) - 3 articles
9. "Our Work in Action" (6124, 1134) - photo gallery (some faces)
10. "Make a Difference Today" (7258, 538) - Donate Now
=> The same causes are shown 3 times (2, 3, 5) with 3 looks; 6 donate areas; ~9,250 px desktop / ~10,800 px mobile.

## New home (7 sections)
1. HERO - keep (same slider, same 2 buttons).
2. CHOOSE A CAUSE - ONE section = old 2 + 3 + 5 merged: one row of cause cards, ONE card style (white card, real photo, price from setting, one orange button with the job's name): Ration Kit (₹1,586), Community Kitchen (₹60 a meal), Winter: Blanket ₹385 / Lihaf ₹450 (tag "This winter", only in season), Ramadan Iftar (₹91, only in its season window). Beside/below: the existing donate box (any amount, Where Most Needed) with its trust line. "Current Campaigns" and "Current Appeals" are REMOVED.
3. OUR IMPACT - keep, moved right after the causes. Only true numbers. The kitchen number on its own; the iftar number not in this strip (D-101a, it stays on the Ramadan card/page).
4. WHY TRUST US - old 6 made short: 3 lines (Amroha since 2020, Registered Trust + NGO Darpan, receipt by email, every rupee only for the cause chosen) + link "About us". 
5. STORIES - old 7 fixed: 2-3 short real stories (already on /community-kitchen/, owner-confirmed, no faces), not FAQ articles. If the owner prefers, drop this section.
6. FROM OUR BLOG - old 8 renamed (it is the blog), 3 latest articles.
7. OUR WORK IN ACTION + LAST CALL - old 9 cut to 6 face-free photos (photo rule) + link to more; old 10 kept as one short closing line with ONE button "Donate Now".
Result: 10 -> 7 sections; 6 donate areas -> 3 (hero, choose a cause, closing); about 9,250 -> about 5,000 px desktop (estimate).

## Small design fixes (site-wide)
A. One card style for causes everywhere (white card + orange button); no navy cause cards.
B. Mobile: move the WhatsApp float up so it does not sit on the sticky donate bar.
C. Footer: remove "Future Projects (Planned) - Health (Starting soon)"; group links into 3 short columns (Give / About us / Help); footer QR -> Donate button (already approved, E-1226-P).
D. Long trust pages (/our-work/impact/ ~12,000 px mobile): add "On this page" jump links + collapse long lists (text unchanged).

## Rules
Build behind a preview switch; screenshots 375/1366 before/after; owner "haan" in the execution window before going live. Nothing removed that carries required info (India-only line, Terms notes). Real photos only, no faces of recipients. Backup, cache, log + push.

## OWNER APPROVED (25 Dec): the whole plan (home 10 -> 7 sections + fixes A-D). Build it now.
Also apply D-103 (India-level voice) and D-100/D-101/D-097 rules to every text on the new home.

## ROLLBACK must be one step (owner requirement)
1. Build the new home and fixes A-D as NEW code paths behind ONE switch: option `daan_design_v2` (yes = new, missing/no = old). Do NOT delete or overwrite the old home template, old card CSS, old footer or old WhatsApp position; keep them as they are and branch on the switch.
2. Before switching on: git tag `pre-design-v2` on backup main, and a server backup ~/backups-daan/e1226q (theme folder + the options touched) and PC d:\claude\daan-backups\e1226q-2026-12-25.
3. Write the rollback in ONE command and put it at the top of docs/drafts/ROLLBACK-DESIGN-V2.md:
   `cd ~/domains/daanfoundation.in/public_html && wp --skip-plugins --skip-themes option update daan_design_v2 no && curl -s -X PURGE / LiteSpeed purge-all as we already do`
   (use the exact purge method that works on this server; test it).
   Second level (only if the switch itself fails): restore the theme folder from ~/backups-daan/e1226q (exact commands in the same file).
4. TEST the rollback before going live: switch on in preview -> switch off -> confirm the old home is back byte-same (md5 of the HTML minus nonces) -> switch on again.
5. When the owner says "roll back" / "rollback karo" / "purana design wapas" in the execution window: run step 3's command at once, purge cache, check the plain URL shows the old home at 375 and 1366, report. No questions first.
6. Preview first (preview cookie/key), screenshots 375/1366 old vs new, then live only after the owner's "haan" in the execution window. Checkout test, guard 1, log + push.

## E. Typography and colour (proposed 25 Dec; build ONLY the items the owner approves, behind the same daan_design_v2 switch)
E1. Terms pages: body 17–18px, line-height 1.7, dark slate text (not 15px/1.5).
E2. Text colours: 3 tokens only — dark text #1f2937 (or slate-800), muted text slate-600, brand orange #C2410C; map all greys to these.
E3. One link/heading orange (#C2410C); the green "Related" links on kaffarah pages -> orange like all links.
E4. No body text under 14px (footer legal line may stay 13px); fix /about/ and /donate/.
E5. Bold under ~10% of text per page: remove bold from whole sentences on /donate/, /appeals/, home.
E6. One H1 size for all main pages (48px desktop / 32px mobile).
E7. Home impact strip: remove "We are a small trust..." (D-103).
