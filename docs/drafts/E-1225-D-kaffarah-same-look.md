# E-1225-D: Kaffarah pages in the normal Daan Foundation look (D-093f), URGENT

## Owner feedback, 25 Dec
The live /kaffarah/ page does not look like part of Daan Foundation. Its theme, design and colours are different, and that confuses donors. Make it match the main site fully.

## What is wrong (screenshots by the thinking window, 1280px)
- The kaffarah header is a small plain white bar with the text links "How it works / About / Contact / Terms".
  - The main site has the full header: logo plus "Daan — insaan se insaan tak", the menus, the search icon and the orange "Donate Now" button.
- There is no hero. The main pages (for example /community-kitchen/) have an orange banner with a big white title, a subtitle, a button and a photo.
- The text block and its fonts look like a plain document page, not like the site's sections.

## What to do
1. Use the normal theme `header.php` and `footer.php` on all of these:
   - /kaffarah/ (6790)
   - /kaffarah-terms/ (7978)
   - product 6812 and its cart/checkout
   - kaffarah-articles posts

   Remove the separate kaffarah header and footer template. The normal header's "Donate Now" button and menus stay as they are. Kaffarah still must NOT be added to the menu, the home page, /donate/ or the footer links (D-093 rule unchanged).
2. Build /kaffarah/ with the same blocks as /community-kitchen/:
   - The hero is the same orange banner. Title "Kaffarah (Qasam)", one-line subtitle, the button "Give Kaffarah" (jumps to the donate box), and a real food photo that follows the photo rule: no faces, from the photo store.
   - Then the sections in the site's normal alternating style:
     1. How it works
     2. When your kaffarah is given (the week strip)
     3. Whose kaffarah is it?
     4. Guidance we follow
     5. Terms link
   - Use the site's donate-box style (as on /community-kitchen/) for the ₹2,400 box, with the colours and buttons from `.github/copilot-instructions.md`.
3. Give /kaffarah-terms/ and product 6812 the normal page/product look of the site.
4. Change NO text. Keep every word, number, link and the Saturday line. Do not touch title, meta, canonical or URL (check that 6790 is byte-identical).
5. Keep the kaffarah-only logic as it is: separate cart, ₹2,400 check, Sunday date, search redirect and the guard exception.

## Tests
- Compare /kaffarah/ with /community-kitchen/ side by side at 375, 768 and 1366. They must use the same header, footer, hero style, fonts and button colours.
- Overflow 0, JS errors 0, guard alerts unchanged (1).
- Test cart 1 → ₹2,400 and checkout open.
- Purge the cache and check the plain URL.
- Send the owner screenshots of /kaffarah/ at 375 and 1366.

Backup first. This is a design change to a live page: show the owner a preview link (preview cookie) before switching, then take the owner's "haan" and go live. Desk: design checklist. Log + push.

## Addition D-093g (owner, 25 Dec): more content + Terms on the same page
- First section (top, right after the donate box intro): "Our promise to you, in short" (10 key points from the Terms).
- Insert the new sections from `docs/drafts/d093-kaffarah/kaffarah-page-more-sections.html` into /kaffarah/:
  - Before "When your kaffarah is given": "What is the kaffarah of an oath?", "Why 20 meals", "Why chicken biryani / ₹120", "Why it is kept apart from our Community Kitchen" and "Who receives the meals".
  - After "Guidance we follow": "Common questions".
- At the end of /kaffarah/, add a "Kaffarah Terms" section. Give it one line ("These are the terms for kaffarah meals…") and a tap-to-open box with all 13 Part A clauses. The link to /kaffarah-terms/ (Part A + General Terms, noindex) stays for checkout.
- Existing text stays word for word. Title, meta and URL are unchanged.
- Preview for the owner: kaffarah-full-preview.html (owner-approved content).
- Desk: full review (big content change). Mufti list: the "both meals together, tamlik" and "staff may receive" lines.

## E-1225-E (owner, 25 Dec, D-093h): rewrite the /kaffarah/ body with v3
- The owner named this page. Replace the whole /kaffarah/ body text with `docs/drafts/d093-kaffarah/kaffarah-page-v3.html`. Keep the design, hero, donate box and the Kaffarah Terms box at the end. Title, meta, canonical and URL stay byte-identical.
- "chicken biryani" → "non-veg biryani" on every kaffarah item: /kaffarah/, /kaffarah-terms/ (Part A), product 6812 text, cart/checkout notes, the order mail, the Step N mail, the Step O Telegram line, and the 20 drafts.
  - Exception: the Rank Math meta of 6812, unless it contains "chicken" (it does not).
- Terms Part A, clause 1: change the heading "Our agreement with you" to "Our role as your representative". In the text, "This is the agreement between you and Daan Foundation." becomes "This is how Daan Foundation acts on your behalf." Make no other Terms changes.
- Before going live, open Deoband fatwas 28891 and 45668 in a normal browser (the site shows a bot check, which you must not bypass). Check which fatwa states "one person for ten days" and "two meals, morning and evening". If a link points to the wrong one, move it to the right fatwa, and tell the owner. Fatwa words are never quoted or changed.
- Desk review: psychology-desk/reviews/2026-12-25-kaffarah-page-v3.md (9/10).
- Preview cookie first, with screenshots at 375 and 1366 to the owner, then go live after the owner's "haan". Purge the cache. The guard should still show 1 alert.

## Addition (owner, 25 Dec, D-093i): one donate button style
- On the live /kaffarah/ page, the donate-box "Give Kaffarah" button is green (rgb 4,120,87). Everywhere else on the site the donate buttons are orange: header "Donate Now" and /donate/ "Continue" are rgb(194,65,12), Tailwind orange-700.
- Make every kaffarah donate/action button use exactly the site's donate button style: the same classes, colour, hover, radius and font as the /donate/ "Continue" button. This covers /kaffarah/, product 6812, the kaffarah cart and checkout notes.
- Check the computed colour by script on /kaffarah/, 6812, /community-kitchen/ and /donate/. All must be rgb(194,65,12) or the site's own hover colour. Check at 375 and 1366, and confirm contrast stays 4.5:1 or better.
