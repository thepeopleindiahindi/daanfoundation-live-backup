# E-1226-D: logo in Google results, complete and centred (owner, 25 Dec, D-091b)

## Problem (owner screenshot of the Google result, 25 Dec)
Google shows the site icon inside a small CIRCLE. Our favicon is transparent, and the "d" mark fills 65% of the width and **82% of the height**. Inside the circle the top of the stem and the bottom of the hand get cut, the mark looks off-centre, and on Google's grey circle the transparent background looks cheap.

## Fix
New icon files are ready in `docs/drafts/favicon-google/`. They use the same logo, unchanged, on a **solid white square**, with the mark at **72% height**, centred, so the whole mark fits inside the circle. See compare2.png (NOW / 0.66 / 0.72; 0.72 was chosen).
- g-48.png, g-96.png, g-144.png, g-192.png, g-512.png. Google wants a multiple of 48 px.
- g-32.png, g-favicon.ico (16/32/48), g-apple-180.png.

## Steps
1. Backup the current icon files and header code (server ~/backups-daan/e1226d, PC d:\claude\daan-backups\e1226d-2026-12-25).
2. Put the files at the web root:
   - /favicon.ico
   - /favicon-32.png
   - /favicon-48.png
   - /favicon-96.png
   - /favicon-144.png
   - /favicon-192.png
   - /favicon-512.png
   - /apple-touch-icon.png
3. Head tags, with the new cache key `?v=20261225g`:
   - `<link rel="icon" href="/favicon.ico" sizes="48x48">`
   - `<link rel="icon" type="image/png" sizes="192x192" href="/favicon-192.png">` (and 48, 96, 144, 512)
   - apple-touch-icon 180

   Keep them on every page: main site, kaffarah segment, checkout. Remove any older duplicate icon tags. Run the guard and check that the GSC verification hook is untouched.
4. In the manifest, keep the "maskable" icons. Swap the "any" icons for the new white ones, so the browser tab looks the same in dark mode. This also solves the dark-mode issue from D-091.
5. Purge the cache. Check that every icon URL returns 200 with an image content-type, and that /favicon.ico is not blocked by robots.txt.
6. Check the browser tab in light and dark mode at 1366, and the home-screen icon on mobile.
7. Ask the owner to "Request indexing" for the home page in GSC. Google refreshes the favicon on its own schedule, usually within a few days to a few weeks.

Desk: design QUICK-CHECK. The logo itself is unchanged (D-091); only the background and padding change.

## Also in this prompt, D-093m (owner, 25 Dec): Hindi section on /kaffarah/
- Insert `docs/drafts/d093-kaffarah/kaffarah-hindi-section.html` just before the Kaffarah Terms box on /kaffarah/. Keep `lang="hi"` on the wrapper. The button jumps to the donate box. If the box has no `#kf-donate` anchor, add one; use the site's orange donate button style (D-093i).
- Do not change the title, meta or URL. Do not add hreflang (this is one page with two languages).
- Check: the Devanagari text renders at 375 and 1366 (font fallback works), nothing spills off the side, the button scrolls to the box, and the guard is clean (no foreign words; India-only appears once).
- Desk QUICK-CHECK, and a Desk line in the report.
- After going live, the owner requests indexing for /kaffarah/ in GSC. The old title is still cached in Google.
