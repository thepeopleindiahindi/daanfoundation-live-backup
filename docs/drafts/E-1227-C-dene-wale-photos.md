# E-1227-C: open the givers' faces, keep recipients hidden, better photo quality (owner, 27 Dec 2026, D-104d)

Copy everything below into the execution window.

---
**Task E-1227-C.** Owner's order (27 Dec): in our photos the person GIVING (our team) must NOT be blurred. Only the person RECEIVING, and children in the queue, stay hidden. Today both are blurred. Also bring the photo quality back and improve light and clarity. This replaces the D-104c line "A-J stay blurred until named" for the givers listed below.

**PREVIEW FIRST. Nothing goes live until I write "haan" in this window.**

## 1. Rebuild from the best original, never from the blurred file
The files now live were blurred on top of already compressed 1000 px copies. Larger clean originals exist:
- git commit `07eb24b`, `public/images/<name>.jpg`: 1600x1200 or 4080x1840. Warning: older commits (`8505664`, `7f48539`) hold OTHER photos under the same names; for every file compare the picture with the live one before use.
- `hero-r27-1536.webp`: git `3007ede`. `hero-p-ck-handover*` and `community-kitchen-rain-queue*`: only in `d:\claude\daan-backups\e1226t-live-2026-12-26\photos-original.tgz` (also has every live file as it was before the blur).
Keep originals out of public_html.

## 2. Who opens and who stays hidden
Numbers = position in the list `B` of `scripts/photo/blur-faces.py` (first box = 0).

| Photo (and every ALIAS / copy of it) | OPEN (giver) | STAY hidden |
|---|---|---|
| campaign-1 | 0, 1, 2 | all others |
| campaign-2 | 0, 1, 2 | all others |
| campaign-3 (= news-1) | 0, 1 | - |
| about-hero | 0, 1 | - |
| hero-1 | 1 | 2; box 0 = ask (person 1 in the sheet) |
| hero-2 (= iftaar-distribution, hero-p-ramadan-iftar*) | 0, 1, 2 | all others |
| food-distribution-ramadan (= hero-p-community-kitchen*) | 0, 1, 3 | all others |
| impact-1 (= impact-story-1) | 0, 1, 2 | - |
| impact-story-2 | 2 | all others; box 0 = ask (4) |
| impact-story-3 (= hero-p-iftar-kit*) | 0, 1 | 2 |
| news-3 | 0, 1 | all others |
| rain (community-kitchen-rain-queue*) | - | all; boxes 1, 2 = ask (2, 3) |
| extra-5 | - | all; box 3 = ask (5) |
| extra-6 | - | all; boxes 6, 15, 18 = ask (6, 7, 8) |
| aid-distribution-elderly (= hero-p-fitrana-kit*), impact-2 (= community-queue), news-2, extra-2 (= extra-1), extra-3, extra-7, ration-kit-front, hero-r27, hero-p-ck-handover | - | all |

- "Ask" people stay hidden until I answer in this window. Sheet: `reports/photo-dene-wale-2026-12-27/kaun-hai-1-se-8.jpg`.
- If any giver looks under 18 to you, do not decide: show me and ask.
- Look for recipients' faces that were missed (for example hero-1: child at the right edge) and hide them too.
- On recipients use a tighter, softer mask: only the face, not the banner, the wall or a giver's face or hands next to it (campaign-1 box 7 and campaign-2 box 6 are wide strips: replace with one small mask per face).

## 3. Quality (natural, never fake)
- Per photo, only where needed: exposure and shadows, white balance, light noise reduction, gentle contrast, light sharpening after resize. No single preset for all.
- Skin colour must stay true. Do NOT use AI upscaling, face restoration, beauty filters, object removal or anything that adds or changes detail.
- Resize once from the original, save once. Main size 1600 px wide (at least the current size), plus the smaller sizes the pages already use. JPG quality about 88, WebP about 84.
- Speed must not suffer: phones must get a small size, not the 1600. Hero image on mobile not heavier than now by more than 15%; report old and new KB.

## 4. Replace every copy
147 files were changed on 26 Dec (old addresses, webp twins, `/images/fb/`, uploads sizes, article photos). Make the same list again and replace ALL, same names and same shape, so no page or article keeps the old blur. No URL, title, meta, alt or text changes. Fix the browser cache (version on the image address or equal), so visitors see the new photo.

## 5. Preview, then stop
- Build in a private folder; make one before/after sheet per photo (left = live now, right = new) at full size, and home + /our-work/ + one product page at 375 and 1366.
- Zoom to 200% on every photo: no recipient or child face readable, every listed giver clear.
- Show me the sheets, the "ask" sheet and the KB table. Stop and wait for "haan".

## 6. After "haan"
Backup of all 147 current files (server + PC, checksums) > replace > purge LiteSpeed > check live at 375 and 1366: home, /about/, /our-work/, /our-work/impact/, /appeals/, all product pages incl. /kaffarah/ and 6812, the 6 articles; no broken image, no layout shift. Kaffarah test 48/48.
Rollback: when I say "rollback photos", put the backup back in one command; write that command in `docs/drafts/ROLLBACK-DESIGN-V2.md`. No rollback may ever bring back open recipient faces.
Update `blur-faces.py` (new lists), D-104d in decisions.md is already written, photo-store INDEX.md, log.md. Commit by path, push to `backup` main. Unblurred originals and face sheets never go into git.

Desk check: photo-video checklist, score /10 in the report.
---
