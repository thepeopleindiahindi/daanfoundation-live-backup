# E-1226-A: kaffarah articles live + link web + CTR fixes (owner, 25 Dec)

Rules for every step: backup first; lint on 8.2 and 8.3; check md5; purge the cache with the method that works; update the log and push; add a "Desk:" line to each report. Check the KEYWORD-MAP before publishing.

## 1. Draft-link filter (before any publish)
- In post content, an internal link to a post that is NOT published (draft, private or trashed) is shown as plain text: keep the text, drop the <a>. It becomes a link again as soon as that post is published. Use a `the_content` filter, so no stored text changes.
- Test: publish one article, check that its links to drafts are plain text and that its links to live posts work.

## 2. A hub block on /kaffarah/
- At the end of the /kaffarah/ body, just before the Kaffarah Terms box, add a "Read more about kaffarah" section. List these, newest first, with title + link:
  - every published post in kaffarah-articles;
  - post 6946 (/kaffara-for-broken-oath-qasam/).
- Use the same card or list style as the site's related-articles block. Kaffarah stays out of the main menu, home and /donate/ (D-093).

## 3. Article fixes, before publishing
- Article 18: take the body again from docs/drafts/d093-kaffarah/articles/18-*.html. Owner's ruling: kaffarah is not taken on behalf of a person who has died (D-093j). The "deceased" line and that table row were changed.
- Articles 1, 2, 14, 15 and 20: add one sentence where the Friday cut-off is mentioned: "The payment must also be confirmed by Saturday night; otherwise the kaffarah goes to the Sunday after."
- All 20: check there is no "chicken", no "morning and evening", no country or foreign-currency word, and that the guard is clean.

## 4. Publish (owner approved; each one has a reference link or the owner's Mufti answer)
- Today, 10: #1 kaffarah-amount-in-india, #2 pay-kaffarah-online-india, #3 kasam-todne-ka-kaffara, #6 kaffarah-in-cash, #8 jhoothi-qasam-ka-kaffara, #13 oath-to-quit-smoking-kaffarah, #14 qasam-ka-kaffara-kitna-hai, #15 kaffarah-food-delivery, #16 kaffarah-with-clothes, #20 when-to-pay-kaffarah.
- Tomorrow, 3: #5 kaffarah-two-meals-at-once, #18 pay-kaffarah-on-behalf-of-someone, #19 kaffarah-one-person-ten-days.
- Stay as drafts (waiting for the Mufti): #4, 7, 9, 10, 11, 12, 17.
- For each one: index,follow; Rank Math title, meta and focus keyword from manifest.json; it appears in the sitemap; plain URL returns 200; the guard is clean; Desk QUICK-CHECK.
- Give the owner the list of the 10 live URLs, for the GSC "Request indexing" step, and tomorrow the list of the 3.

## 5. CTR fixes: the owner named these pages (D-082 exception, 25 Dec)
Change only the Rank Math title and meta. Do not change the slug, focus keyword or body. Save the old values in the backup and the log, and recheck CTR in GSC after 28 days.
| Page | New title | New meta |
|---|---|---|
| /iftar-ki-dua-roza-kholne-ki-dua/ | Iftar Ki Dua Hindi Mein: Roza Kholne Ki Dua (Arabic + Matlab) | Roza kholne ki dua Arabic, Hindi aur English mein, sahih hadith (Abu Dawud 2357) ke saath. Kab aur kaise padhein, aasaan tareeqe se. |
| / (home, query "daan") | Daan Foundation: Daan Karein – Ration Kit & Community Kitchen | Daan karein Amroha ke Daan Foundation ke saath: gareeb parivaron ko ration kit, aur Community Kitchen se roz 100–120 logon ko khana (Ramadan ke alawa). Indian UPI. |
| /what-is-a-community-kitchen-and-how-does-it-work-in-india/ | Community Kitchen Meaning (Hindi & English): How It Works | Community kitchen ka matlab: ek rasoi jo zaroorat-mand logon ke liye muft khana banati hai. Dekhiye Amroha me hamari kitchen kaise roz 100–120 logon ko khilati hai (Ramadan ke alawa). |
- Keep each title under 60 characters and each meta under 160. If one is over, shorten it and tell the owner.
- Desk QUICK-CHECK: the numbers are real; India only; no 80G.
- The home title must keep "Daan Foundation" first, and the Search Console verification hook must not be touched.

## 6. Order source tracking (audit finding)
- Most orders have no source or device saved (WooCommerce order attribution is empty). Find out why: the feature is off, the cache strips its cookies or JS, or the custom checkout/QR flow skips it. Fix it, then place one test order (test email, so it is auto-trashed) and show that source and device are saved.

## 7. Orphan pages (new links only)
- Add 1–2 links to /our-work/empowering-livelihoods/, /our-work/supporting-women/, /water/ and /sood-ka-paisa-kahan-de-bank-interest-ration-kit/. Put them in NEW blocks (for example a "Related" block or the Our Work hub). Do not reword old article text (D-082). If the only good place is old text, ask the owner.
