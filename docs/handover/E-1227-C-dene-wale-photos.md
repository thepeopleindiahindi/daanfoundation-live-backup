# E-1227-C: givers' faces open, better photos (27 Dec 2026) - PREVIEW, nothing live
Rule: D-104d. Script: scripts/photo/blur-faces.py (`python blur-faces.py SRC OUT [open=1,2,y3]`; SRC = private work folder with git/, pre/, live/, list147.txt; it is outside the repo because it holds open faces).

- Built again from the clean originals (git 07eb24b; for r27, rain and ck the private photos-original.tgz). Light, shadows, contrast and sharpness set per photo; no AI, nothing added or removed. r27 (artwork) only got its mask.
- All 147 changed copies rebuilt, same names and shape. New: 75 small copies in /images/fb/ (-480, -800, -1200.webp).
- Open: adult givers. Hidden: receivers, children, the 8 "ask" people (1-8) and the young-looking giver in 10 photos (y1-y10) until the owner answers.
- Also hidden now: faces the old blur had missed (hero-1 right edge, far queues in impact-1, impact-2, hero-2, food, extra-3).
- Sheets, ask sheets and page screenshots: reports/photo-dene-wale-2026-12-27/ (local only, never in git).

## After the owner's "haan"
1. Backup of the 147 live files (server + PC, sha256). 2. Upload the 147 + 75. 3. Theme, inc/design-v2.php daan_dt_faces(): add `?v=2` to /images/fb/ addresses (rain queue `?b=2`), srcset 480/800/1200/1600 for `<img src="/images/fb/X.jpg">` that has none, and hero-1 background -> hero-1-800.webp. 4. Purge, check live, "rollback photos" command in ROLLBACK-DESIGN-V2.md (goes back to today's blurred files, never to open receiver faces).

## Weight, photos of this job per page at 375 (2x screen)
Home 1110 -> 1031 KB, /our-work/ 1046 -> 893 KB, /product/ramadan-iftar/ 114 -> 122 KB. Page heights and overflow unchanged, no broken image.

| Photo | Size (px) | Abhi phone ko (KB) | Naya phone ko, 800px (KB) | Naya badi copy (KB) |
|---|---|---|---|---|
| about-hero | 1600x1200 → 1600x1200 | 142 | 83 | 187 |
| aid-distribution-elderly | 1000x750 → 1600x1200 | 109 | 122 | 313 |
| campaign-1 | 1000x750 → 1600x1200 | 189 | 185 | 513 |
| campaign-2 | 1000x750 → 1600x1200 | 160 | 154 | 413 |
| campaign-3 | 1600x1200 → 1600x1200 | 142 | 83 | 187 |
| news-1 | 1600x1200 → 1600x1200 | 142 | 83 | 187 |
| extra-1 | 1600x722 → 1600x722 | 136 | 66 | 163 |
| extra-2 | 1600x722 → 1600x722 | 136 | 66 | 163 |
| extra-3 | 1600x722 → 1600x722 | 122 | 58 | 167 |
| extra-5 | 1600x722 → 1600x722 | 119 | 50 | 192 |
| extra-6 | 1600x722 → 1600x722 | 84 | 46 | 127 |
| extra-7 | 1600x722 → 1600x722 | 133 | 61 | 202 |
| food-distribution-ramadan | 1000x750 → 1600x1200 | 155 | 149 | 409 |
| hero-1 | 1000x750 → 1600x1200 | 129 | 137 | 373 |
| hero-2 | 1000x750 → 1600x1200 | 132 | 142 | 384 |
| iftaar-distribution | 1000x750 → 1600x1200 | 132 | 142 | 384 |
| impact-1 | 1000x750 → 1600x1200 | 159 | 151 | 408 |
| impact-story-1 | 1000x750 → 1600x1200 | 159 | 151 | 408 |
| community-queue | 1000x750 → 1600x1200 | 196 | 187 | 596 |
| impact-2 | 1000x750 → 1600x1200 | 199 | 187 | 596 |
| impact-story-2 | 1000x750 → 1600x1200 | 109 | 125 | 325 |
| impact-story-3 | 1600x1200 → 1600x1200 | 140 | 83 | 184 |
| news-2 | 1000x750 → 1600x1200 | 86 | 92 | 260 |
| news-3 | 1000x750 → 1600x1200 | 120 | 128 | 322 |
| ration-kit-front | 1600x722 → 1600x722 | 142 | 64 | 186 |

| Product/pehli photo | Abhi KB | Naya KB | Farq |
|---|---|---|---|
| hero-p-ck-handover-480.webp | 20 | 22 | +10% |
| hero-p-ck-handover-640.webp | 29 | 31 | +7% |
| hero-p-ck-handover.webp | 39 | 39 | +0% |
| hero-p-community-kitchen-480.webp | 43 | 47 | +9% |
| hero-p-community-kitchen-640.webp | 67 | 71 | +6% |
| hero-p-community-kitchen.webp | 94 | 105 | +12% |
| hero-p-fitrana-kit-480.webp | 35 | 39 | +11% |
| hero-p-fitrana-kit-640.webp | 51 | 55 | +8% |
| hero-p-fitrana-kit.webp | 83 | 84 | +1% |
| hero-p-iftar-kit-480.webp | 30 | 32 | +7% |
| hero-p-iftar-kit-640.webp | 41 | 47 | +15% |
| hero-p-iftar-kit.webp | 62 | 66 | +6% |
| hero-p-ramadan-iftar-480.webp | 34 | 39 | +15% |
| hero-p-ramadan-iftar-640.webp | 54 | 60 | +11% |
| hero-p-ramadan-iftar.webp | 75 | 85 | +13% |
| hero-r27-1024.webp | 75 | 76 | +1% |
| hero-r27-1536.webp | 127 | 129 | +2% |
| hero-r27-480.webp | 28 | 29 | +4% |
| hero-r27-768.webp | 51 | 54 | +6% |
| community-kitchen-rain-queue-1024x768.webp | 77 | 88 | +14% |
| community-kitchen-rain-queue-150x150.webp | 5 | 7 | +40% |
| community-kitchen-rain-queue-300x225.webp | 12 | 16 | +33% |
| community-kitchen-rain-queue-768x576.webp | 52 | 62 | +19% |
| community-kitchen-rain-queue.webp | 103 | 103 | +0% |
