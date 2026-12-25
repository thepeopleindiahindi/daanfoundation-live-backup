# Pending prompts (owner, 25 Dec): send only after the current task is done, ONE at a time

3. E-1226-H: why ₹2,400 vs ₹60 kitchen (D-093r): docs/drafts/E-1226-H-why-2400-faq.md

1. E-1226-E part 2: roza kaffarah line + publish drafts 5, 18, 19 (D-093p)
```
E-1226-E part 2: roze ke kaffare (60 log) ki line 6978 (body, list, schema), 6767, 6768 aur teen theme files (seo-fixes 6978 schema, page-content "Roza todne" FAQ + upar wala paragraph, content-fixes 6768 FAQ) me "two full meals at two separate times of the day" ko badlo: "two full meals each, feeding them two times, each time until they are full". Roze wali line me "both meals may be given together" MAT jodo (uska link sirf qasam ke liye hai). 60 log, 60 roze, Qur'an/fatwa ke shabd waise hi. Backup pehle, before/after table, final scan me "two separate times" 0. Uske baad drafts 5, 18, 19 publish karo (Desk QUICK-CHECK + meta check), aur unke URL do taaki owner indexing request kare.
```

2. E-1226-G: Iftar product roza-kaffarah note (D-093q)
```
E-1226-G chalao: docs/drafts/E-1226-G-iftar-roza-kaffarah-note.md padho. /product/ramadan-iftar/ par 3 line ka note (roza kaffarah hum nahi lete; 60 roze; khana sirf jo roza na rakh sake; qasam -> /kaffarah/). Pehle fatwa 2598/18726 khol kar shabd milao. Guard chhoot sirf is note ke liye. Title/meta nahi chhedna. Backup pehle, screenshots 375/1366, checkout test.
```

(E-1226-F done, 00cfee8.)

## For the ARTICLE (programming) window — owner 25 Dec
Articles 7996 (#18 pay-kaffarah-on-behalf-of-someone, 805 words) and 7997 (#19 kaffarah-one-person-ten-days, 891 words) must reach 900+ words (D-094), deeper, no filler. Keep D-093d/j/n (no "write their name", no deceased) and the fatwa links. Then Desk QUICK-CHECK + publish; give the URLs for indexing.

## E-1226-J fix (owner 25 Dec, D-097b): write ±2% clearly
Everywhere the kit text says "the weight may vary by up to 2%" (Terms 28.2, product 7357 terms note, d046/d074, policy 28, 7966 body + FAQ schema "Haan, 2% tak", desk rules): change to "the weight may be up to 2% more or less (±2%)". Hinglish: "Haan, ±2% tak (2% kam ya zyada)". Keep the next line "We make every effort to make sure the weight is never less." Scan: 0 "up to 2%" without ±. Backup, cache, log + push.
- EXTENDED (owner 25 Dec, D-097c, PERMANENT): not only the ration kit. EVERYWHERE the site states a weight (ration kit, lihaf, blanket, meal/food portion, any item; pages, products, Terms, policies, mails, published articles incl. SEO articles, FAQ schema), add the ±2% note once per page/section near the weight: "Weight may be up to 2% more or less (±2%)." (Hinglish: "Wazan ±2% tak kam ya zyada ho sakta hai.") Don't change the weight numbers themselves; titles/meta only if they state a weight (add nothing there if it does not fit; list them). List every place (ID/URL, old -> new). Add the rule to psychology-desk RULES/checklists so new content does it too.

## D-097d fix (owner 25 Dec): lihaf ±5%
On every place the lihaf weight is stated (Terms 40E, lihaf product, /winter-appeal/, lihaf/razai articles + FAQ schema, kit-like lists): the note becomes "Weight may be up to 5% more or less (±5%)." (Hinglish/Hindi same meaning). Keep the old 40E "somewhat more or less ... not a defect" paragraph. Blanket, ration kit and the rest stay ±2%. Update the desk RULES line (lihaf exception). Scan: lihaf places show ±5%, none ±2%. Backup, cache, log + push.

## Kit list fix (owner 25 Dec, D-097e): garam masala line
In the ration kit list (setting behind daan_kit_items_text, and wherever the list is written out: product, /ration-kit-distribution-india/, articles, FAQ schema): the garam masala line that says "100 g (jeera 60 g, baaki 40 g)" or similar -> just "Garam Masala — 100 g". No breakdown. The total weight stays the same (check it still shows about 20 kg). Scan: 0 "jeera 60". Backup, cache, log + push.

## D-100 fix (owner 25 Dec, PERMANENT): the site is secular; Islamic words only on Ramadan and kaffarah pages
Owner: Daan Foundation's site is secular, not communal. Words like sadaqah/sadqa, zakat, kaffarah, fidya, fitrana, Allah, Islamic/Qur'an/hadith references may appear ONLY on (a) the Ramadan/iftar pages (/ramadan/, /product/ramadan-iftar/, iftar appeal) and (b) the kaffarah segment (/kaffarah/, /kaffarah-terms/, product 6812, kaffarah articles). Nowhere else.
1. REMOVE the line "Kitchen meals are sadaqah, not kaffarah. For an oath kaffarah, see Pay kaffarah in India." from /community-kitchen/ and the kitchen product (E-1226-H, D-093r part 3), and its guard exception. Nothing replaces it.
2. Scan every other published PAGE, PRODUCT, the home page, header/footer/menu, /donate/ form (non-kaffarah causes), /appeals/, Terms (non-kaffarah sections), mails, and the E-1226-K new text, for those words. List each hit (URL, sentence). Fix the ones the E-1226-K / E-1226-H work added today; list the older ones for the owner (do not change them yet).
3. SEO articles are not changed by this fix; just give a count of articles outside the Ramadan/kaffarah topics that use these words.
4. Add the rule to psychology-desk/RULES.md and the guard (D-047): an alert if these words appear on a page outside the allowed set.
Backup, cache, plain URL check, log + push.

## D-101 fix (owner 25 Dec, PERMANENT): no Ramadan mention with the Community Kitchen
Owner: never write that the kitchen closes/opens in Ramadan or runs "outside Ramadan". That was only an explanation for us, not for donors. In the 30 days of Ramadan the owner will manually mark the kitchen "not accepted"; nothing else is shown.
1. Everywhere the Community Kitchen is described (/community-kitchen/, kitchen product 5925, home cards/box, /appeals/ kitchen card, /donate/ cause text, where-most-needed + general donation text, /about/, /kaffarah/ "Why ₹2,400" + "kept apart from our Community Kitchen" sections, ration pages that mention the kitchen, mails, E-1226-K new text, entity/llms text, FAQ schema, SEO articles too — D-082 lifted for this): remove "outside Ramadan", "every day outside Ramadan", "the kitchen is closed in Ramadan", "in Ramadan we serve iftar instead" and any similar Ramadan link. Write simply: "every day" / "100–120 people every day". Remove the kitchen FAQ "What happens in Ramadan?".
2. The iftar/Ramadan pages keep their own Ramadan text (iftar 200–300 people a day) but must not say the kitchen closes.
3. Terms: if a Terms clause says the kitchen pauses in Ramadan, LIST it for the owner (legal text), do not change it.
4. Change psychology-desk RULES 3 ("kitchen 'every day' must say 'outside Ramadan'") to the new rule: "Never link the Community Kitchen to Ramadan." Update the guard if it checks this.
5. Scan: 0 "outside Ramadan" and 0 kitchen+Ramadan sentences outside the Ramadan/iftar pages. Before/after list. Backup, cache, log + push.
- D-101a (owner, same day): kitchen and Ramadan iftar are TWO SEPARATE segments. Never in one sentence or one block, never compared, never "instead". Where a page lists our work (general donation, where-most-needed, /about/, home, /appeals/, /donate/, E-1226-K text): give each its own line, no Ramadan link ("Community Kitchen: a hot meal for 100–120 people every day." / on Ramadan pages only: "Iftar: around 300 people a day in Ramadan."). Do not mention the kitchen on the iftar pages, nor iftar on the kitchen pages.
- D-101b: the iftar count "200–300 people a day" -> "around 300 people a day" (desk wording; owner's figure 300 ±10%). On the Ramadan/iftar pages, home Ramadan card and iftar articles (D-082 lifted for this number).
