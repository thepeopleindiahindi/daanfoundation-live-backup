# E-1226-T: old design back, new content kept (owner, 26 Dec, D-104a)

Owner: the new content, stories and the removal of repeats are APPROVED. The new design is NOT: too few photos, and the colour theme changed.
Goal: the OLD look (colours, fonts, photo sections, dark blocks with photos under/behind them, hero, cards) with the NEW content.

1. Do not touch the live site until step 4. Work behind a preview switch (like dv2_preview).
2. Start from the old design (tag pre-design-v2 / switch daan_design_v2 off). Into the old templates bring only the approved content of E-1226-Q/P/R:
   - all new text (hero lines, cause cards text, Why Trust Us, Our Impact numbers, Stories, blog block text, footer text incl. "India" under logo, no "Health")
   - repeats removed: each thing once (one donate block per cause, no second impact strip, no double blog/gallery); the old 10 sections become fewer ONLY by removing repeats, not by removing photo sections
   - keep: old colours and theme tokens, old fonts/sizes (but keep E1-E7 readability: body text not below 14px, Terms 17-18px), every old photo and photo background (dark sections with photos stay), old card style
   - WhatsApp button above the donate bar, and "On this page" links on trust pages, stay (these are fixes, not looks)
3. Preview link + screenshots old-live | new-preview at 1366 and 375 for home, /our-impact/, footer. List: which old sections stayed, which repeats were removed, every place where content differs from now-live.
4. Stop and wait for the owner's "haan" in the execution window. Then: switch, cache clear, plain-URL check 1366/375, 176 URLs open, titles/meta/canonical same, checkout 1 kit = ₹1,586, guard 1.
5. Rollback: keep both ways ready (back to v2 live, or to pre-design-v2) and write the commands in docs/drafts/ROLLBACK-DESIGN-V2.md.
Backup first (server ~/backups-daan/e1226t, PC d:\claude\daan-backups\e1226t-2026-12-26). Desk: full review (big design change). Log + push.
