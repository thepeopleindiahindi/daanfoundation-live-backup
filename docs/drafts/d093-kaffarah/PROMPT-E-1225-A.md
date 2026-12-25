E-1225-A (D-093): a new, separate "Kaffarah (Qasam)" donation, 20 meals × ₹120

Read first: CLAUDE.md, docs/fiqh/decisions.md (D-093 in full, plus D-001, D-039a, D-046, D-048, D-073, D-082, D-083), psychology-desk/RULES.md.
NOTE: SSH is down (Hostinger ticket #32583099). If it is still down, do the read-only work and STEP 1 now, and do the live work once SSH is back (or through WP Admin / File Manager only if that is safe). Do not use a workaround that skips the backup.

STEP 1: PLAN ONLY, SEND TO THE OWNER, WAIT FOR "HAAN"
Give, in one short report:
- the new URL (proposal: /product/kaffarah-qasam/), title, H1, meta and the full page text (Hindi-Roman + English, like the other product pages);
- how the price works: 1 kaffara = 20 diets × ₹120 = ₹2,400. Quantity = number of kaffaras (2 → ₹4,800). The server checks the amount;
- the mail text (order received, and "your kaffara was given on Sunday <date>");
- the Desk score (full review: new donation page).
Nothing goes live before the owner says "haan".

STEP 2: BUILD (after "haan")
1. New WooCommerce product, separate from everything else. Do NOT touch product 6812 /product/fidyah-kaffarah/, 5922, /kaffarah/, /fidya/, posts 6946/6978/6768 or the Community Kitchen (D-082, D-073, URL rule).
2. The page must say, in simple words:
   - "After more enquiry, more study and full research, Daan Foundation has decided:" (no madrasa or Mufti name anywhere);
   - kaffara of a broken oath = food for 10 needy people, 2 full meals each, of the kind we normally eat at home → good-quality chicken biryani;
   - this has nothing to do with our Community Kitchen (the kitchen gives one meal a day; kaffara needs 2 meals);
   - every Sunday at lunch we cook and deliver the food to the homes of poor and needy people; each person gets both meals (2 diets) together; one kaffara = 10 people, never 20 people with 1 meal each;
   - when your kaffara is given: orders up to Friday night → the coming Sunday; Saturday orders → the Sunday after (at most 8 days);
   - links ONLY to Darul Uloom Deoband: https://darulifta-deoband.com/home/en/oaths-vows/28891 and https://darulifta-deoband.com/home/en/oaths-vows/45668 (no other outside link);
   - no general line about any community's food habits; no Qur'an/hadith words changed (only the meaning of 5:89 if used, from a Bhartiya source, D-027 style); no 80G; India only (D-046 checkout rules stay).
3. Order tools: a new cause "Kaffarah (Qasam)" in daan-order-tools, separate from the kitchen. Every order shows "Sunday due: <date>", worked out from the cut-off above (IST). In the sheet / Telegram alert the cause name is shown. A plain admin list "Kaffarah due this Sunday: N kaffaras = N×20 diets = N×10 people" so the team knows how much to cook.
4. Mails: on order: amount, the Sunday date, "2 meals to each of 10 people". After the team marks it done: "Your kaffara was given on Sunday <date>". Use the existing neutral mail layout; no shop words.
5. One setting switches the product off (hold), like daan_ot_fk_paused.

STEP 3: CHECK, LOG
- Backup first (server ~/backups-daan/e1225a + PC d:\claude\daan-backups\e1225a-2026-12-25).
- Test with mail-block: Friday-night order → coming Sunday; Saturday order → the Sunday after; quantity 2 = ₹4,800; tampered amount rejected; 375/768/1366 overflow 0, JS error 0, guard 0; lint clean; md5 live = repo; cache purged.
- Do not place a real order. Delete test orders, and say if a TEST row reached the sheet.
- decisions.md (under D-093 "Live"), log.md, commit + push backup main.
Report: what was done, live link, checks, Desk: score X/10, checklist Y.
