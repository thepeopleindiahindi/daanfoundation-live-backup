# E-1226-T: what stayed, what went, what differs (preview, 26 December 2026)

## Old sections that stayed (old look)
| Now | Old section it comes from |
|---|---|
| Hero | Hero, unchanged |
| Choose a Cause + Or Give Any Amount | Current Appeals cards (dark, photo behind) + Make a Donation box |
| Our Impact | What We Can Count (dark, photo cards) |
| Why Trust Us | It Began With 15 Days in 2020 (large photo + badge) |
| Stories | dark photo section |
| From Our Blog | From Our Blog photo cards |
| Our Work in Action | gallery: all 11 old photos + 6 newer ones |
| Someone will eat because of you | orange band over a photo |

## Repeats removed
Choose How to Help (icon cards), What We Are Doing Now, the second list of articles (Before You Give), separate Current Appeals, the iftar number and "6+" in the impact strip.

## Where the content differs from now-live (v2)
| Place | Live | Preview |
|---|---|---|
| Home, gallery | 6 photos | 17 photos; line "Photos from our own work." |
| Home, Why Trust Us | no photo | about-hero photo, badge "2020 Serving Since" |
| Home, cause cards | text after price | price after text (same words) |
| Home, impact | "going, year after year" | label "Year After Year", line "we have kept going" |
| Home, blog | no photo; longer excerpt | old photos; excerpt 16 words |
| Footer, every page | Amroha, Uttar Pradesh | India |
| /about/ | Health (starting soon): line, tag and goal | removed |
| /appeals/ | Health (Starting soon) card | removed |

Titles, meta descriptions, canonicals and JSON-LD: same on 176 pages. Text of the other 173 pages: same.
Not touched, not in the order: "Health (starting soon)" in inc/page-content.php, seen on /our-work/impact/ (other pages that use this file may show it too).

## Changes after the owner's review (26 December 2026; preview only)
- Faces: 28 photos have a copy with blurred faces in /images/fb/ (script scripts/photo/blur-faces.py). The preview shows the copies on the home page and all pages/products; the originals are unchanged. This part replaces the "11 old photos + 6" gallery row above.
- Home gallery: 6 photos. The other 10 are on /our-work/#photos, section "More Photos From Our Work".
- /our-work/impact/: "Health (starting soon)" removed; the line is now "Planned for the future: marriage support".
- "Health ... starting soon" still on: /our-work/annual-report/, /our-work/donation-is-trust/, /our-work/history/.
- Articles with unblurred photos (not touched, D-082): /how-to-check-an-ngo-before-you-donate/, /inside-amroha-community-kitchen/, /ration-kit-list-price/, /whats-inside-iftar-kit/, /where-does-your-iftar-donation-go/, /behind-the-scenes-how-we-cook-1000-meals-a-day/.
- People to confirm as team (A-J): reports/e1226t-preview/team-kaun-hai.jpg (local only, not in git).

## LIVE, 26 December 2026
- Design T on for everyone. Blurred copies now sit at the old photo addresses too (and in the .jpg.webp twins), so no design or rollback shows the faces.
- Articles: photos only, in the 6 ordered ones; also /communal-kitchen-vs-community-kitchen/ and /community-kitchen-meaning-in-hindi/, which use a copy of the same iftar photo.
- "Health ... starting soon" removed from impact, annual-report, donation-is-trust and history (in the text source, so in every design). /about/ and /appeals/: removed in design T only; a rollback would show it again there.
- Files with open faces still on the server but not used by any page or theme file (not touched): images/hero-mobile*, hero-new-banner.webp, hero-slide-1/2/3.jpg, hero-lihaf-winter-*.webp, community-kitchen-amroha-serving*.webp, hero-p-ration-kit*.webp, uploads/2026/08/zakat-distribution-drive-community-kitchen*.jpg. Uploads from 2024 were not checked one by one. Their direct addresses still open.

## Moved out of the website folder, 26 December 2026 (owner haan)
Now in ~/backups-daan/unblurred-photos-2026-12-26 (private, same sub-folders; to restore, move back). Each address gives 404.
- images/community-kitchen-amroha-serving-480.webp
- images/community-kitchen-amroha-serving-640.webp
- images/community-kitchen-amroha-serving.webp
- images/hero-lihaf-winter-1000.webp
- images/hero-lihaf-winter-480.webp
- images/hero-lihaf-winter-800.webp
- images/hero-mobile-828.webp
- images/hero-mobile.jpg
- images/hero-mobile.jpg.webp
- images/hero-mobile.webp
- images/hero-new-banner.webp
- images/hero-p-ration-kit-480.webp
- images/hero-p-ration-kit-640.webp
- images/hero-p-ration-kit.webp
- images/hero-slide-1.jpg
- images/hero-slide-2.jpg
- images/hero-slide-2.jpg.webp
- images/hero-slide-3.jpg
- images/hero-slide-3.jpg.webp
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-100x100.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1024x768.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1024x768.jpg.webp
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-100x100.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-1024x768.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-1024x768.jpg.webp
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-150x150.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-1536x1152.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-1536x1152.jpg.webp
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-300x225.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-300x300.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-150x150.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1536x1152.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1536x1152.jpg.webp
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-600x450.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1-768x576.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-1.jpg.webp
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-300x225.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-300x300.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-600x450.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen-768x576.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen.jpg
- wp-content/uploads/2026/08/zakat-distribution-drive-community-kitchen.jpg.webp
