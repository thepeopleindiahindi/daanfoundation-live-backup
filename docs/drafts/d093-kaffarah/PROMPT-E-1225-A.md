E-1225-A (D-093): Kaffarah (Qasam) segment on the EXISTING pages. Final prompt, 2026-12-25

Read first: CLAUDE.md; docs/fiqh/decisions.md D-093 (all of it), plus D-001, D-039a, D-046, D-048, D-058, D-073, D-082, D-083; psychology-desk/RULES.md; draft docs/drafts/d093-kaffarah/index.html (page + 12 clauses; artifact https://claude.ai/artifact/Ww6jBJdeC16v2nGh4rongL).
Run this only when SSH works (Hostinger ticket #32583099). Backup first: server ~/backups-daan/e1225a + PC d:\claude\daan-backups\e1225a-<date>.

STEP 1: PLAN, SENT TO THE OWNER. Nothing goes live before "haan".
Send in one report: the final body text of /kaffarah/, the product 6812 text, the /kaffarah-terms/ page, the mails, the footer link, and the Desk full review (score /10, record in psychology-desk/reviews/).

STEP 2: BUILD (after "haan")
A. URLs: NO new kaffarah URL except /kaffarah-terms/. Delete nothing, redirect nothing, change no slug.
B. /kaffarah/ (top kaffarah page in GSC: 183 clicks): replace ONLY the page body with the D-093 content. Keep the Rank Math title, meta description, canonical, schema type and URL exactly as they are. Content:
   - "After more enquiry, more study and full research, Daan Foundation has decided:" (no madrasa or Mufti name);
   - 10 needy people × 2 full meals each = 20 meals; home-style food → good-quality chicken biryani; each person gets both meals (together is fine); never 20 people × 1 meal;
   - not related to the Community Kitchen (the kitchen gives one meal a day; kaffarah needs two);
   - ₹120 per meal × 20 = ₹2,400 per kaffarah; quantity = number of kaffarahs;
   - set day Sunday; orders up to Friday 11:59 pm IST → the coming Sunday; Saturday orders → the Sunday after;
   - links only to Darul Uloom Deoband 28891 and 45668; NO mention of Fidya anywhere; no other causes, cards, "other ways to give" or cross-sell on this page;
   - a Donate box on the page (to product 6812) and a link to /kaffarah-terms/.
C. Product 6812 /product/fidyah-kaffarah/: keep the URL and the Rank Math title/meta. The visible name becomes "Kaffarah (Qasam)"; price ₹120 × 20 = ₹2,400 per unit (server-side check; tampered amount rejected); the same body as /kaffarah/ in short; no Fidya; no other causes. Lift the D-073 hold (daan_ot_fk_paused, and the D-048 purchase lock for 6812 only) at go-live. Keep one setting that closes it again.
D. New page /kaffarah-terms/: Part A = the 13 clauses (clause 1 = "Our agreement with you", word for word from the draft) from the draft (₹120/₹2,400); Part B = the General Terms, rendered live from page 693 (no copy-paste). noindex, not in the sitemap, not in the menu. Linked only from /kaffarah/, product 6812, the Kaffarah checkout terms line and the Kaffarah mails. The General Terms page 693 gets NOTHING about Kaffarah.
E. Hidden segment: Kaffarah must NOT appear on home, the main or Donate menu, /donate/ or its cause list, the donation widgets, "other ways to give", other causes' mails or thank-you pages. The cart holds the Kaffarah product alone (it cannot be mixed with other causes). NO footer link on the main site (owner 2026-12-25, own-section model).
F. Order tools: the cause name "Kaffarah (Qasam)" in the sheet and the Telegram alert; every order shows "Sunday due: <date>" from the cut-off (IST); an admin list "This Sunday: N kaffarahs = N×20 meals = N×10 people".
G. Mails (neutral layout, no shop words): on order: amount, Sunday date, "2 full meals to each of 10 people", link to /kaffarah-terms/. After the team marks it done: "Your kaffarah meals were given on <date>." No names or photos of recipients.
I. Site search: add one plain search box (search icon in the header, opening a small field; on mobile in the menu). On the site's search (?s=), if the normalised text contains any keyword in docs/drafts/d093-kaffarah/search-keywords.md (all scripts and spellings, with the notes there), go straight to /kaffarah/ (302). Other searches work as normal, but Kaffarah items are left out of normal results and suggestions, so the segment stays hidden. Search results pages stay noindex. Keep only a count of searches that matched the rule (no personal data).
H. Do not touch: article 6946 /kaffara-for-broken-oath-qasam/, 6978, 6768, /fidya/, product 5922, the Community Kitchen, or any title/meta (D-082). If old text there now looks wrong, report it in one line; do not change it.

L. Own-section model (owner 2026-12-25): a kaffarah header/footer template (same logo and name; menu: How it works · Articles · About · Contact · Terms; footer: registration line + one small "Daan Foundation home" link) on /kaffarah/, product 6812, /kaffarah-terms/, all kaffarah articles, and the kaffarah cart/checkout/thank-you. About/Contact/Privacy: link to the main pages (one-way out is allowed). Kaffarah articles: excluded from the main blog lists, categories, RSS, related posts and normal search results; kept in the sitemap; each links to /kaffarah/ and /kaffarah/ lists them. No URL changes, no redirects (backlinks must not break).
M. Article 6946: add ONE line only, near the end: "Want to give your kaffarah? Daan Foundation gives 2 full meals to each of 10 needy people → /kaffarah/". Nothing else in 6946 changes (owner OK 2026-12-25, D-082 exception for this line).
K. Articles: upload docs/drafts/d093-kaffarah/ to ~/d093-kaffarah, run import-kaffarah.php with KF_MODE=dry, show the owner the list, then KF_MODE=apply (10 articles as DRAFT + /kaffarah-terms/). Publish only after the owner says yes and a Desk check is done. Before that, check each article's focus keyword against KEYWORD-MAP.md and the live Rank Math focus keywords (clash = stop), then add the 10 keywords to KEYWORD-MAP.md. Use kaffarah-page-body.html for the /kaffarah/ body (B).
J. After go-live, hand over to the Kaffarah SEO segment: docs/drafts/d093-kaffarah/SEO-SEGMENT-KAFFARAH.md (SEO window).

STEP 3: CHECK, LOG
Mail-block tests: a Friday-night order → the coming Sunday; a Saturday order → the Sunday after; quantity 2 = ₹4,800; tampered amount rejected; cart mixing blocked. Kaffarah absent from home/menu/donate/widgets (count 0). /kaffarah/ title/meta/canonical are byte-identical to before. /kaffarah-terms/ is noindex. 375/768/1366: overflow 0, JS error 0, guard 0. Lint clean, md5 live = repo, cache purged, no real order, test orders deleted (say whether a TEST row reached the sheet).
decisions.md (under D-093 "Live"), log.md, commit + push backup main.
Report: what was done, live links, checks, "Desk: score X/10, checklist Y".

## Step N (owner, 2026-12-25, D-093b): "Kaffarah ada ho gaya" message every Sunday night
- Who gets it: every kaffarah order (product 6812) whose payment is confirmed by Friday night (the D-093 cut-off) and that falls in this Sunday's batch.
- When: every Sunday at 9:00 PM IST, sent automatically from the order tools. Use a scheduled job, not a person sending it. Each order gets its message only once; mark the order with meta `_kf_delivered_on`.
- Gate (truth rule): it goes out only after a staff member presses one admin button, "Is Itwar ka kaffarah bat gaya", by 8:30 PM.
  - If the button has not been pressed by then, NO message goes out. The owner gets a Telegram alert, and the batch goes out at the next 9 PM run after the button is pressed.
  - The site never says "ada ho gaya" before the food has really been given out.
- Text (Hindi + English, email; no amount in $, India-only). Draft:
  "Assalamu alaikum. Aapka kaffarah (order #{id}) aaj Itwar {date} ko ada kar diya gaya: {n×10} zaroorat-mand logon ko 2-2 waqt ka khana ({n×20} diet, chicken biryani) diya gaya. Allah qubool farmaye."
  For n kaffarahs in one order, multiply.
- The order status becomes Completed, with an order note giving the date.
- Desk check of the text before going live (QUICK-CHECK).
- Test: mail-block on. Use 2 test orders: one placed before the cut-off (gets the message on Sunday) and one placed on Saturday (gets it the Sunday after). Also test that nothing goes out when the button is not pressed.

## Step O (owner, 2026-12-25, D-093c): Saturday-morning kaffarah count on Telegram
- In the existing ~9 AM Telegram morning message, on SATURDAY only, add one block for tomorrow's Sunday batch:
  "Kal Itwar {date} kaffarah: {k} order paid ({n} kaffarah) = {n×10} log, {n×20} diet (chicken biryani). Payment baaki: {p} order."
  k = orders in this batch whose payment is confirmed. n = the sum of their quantities. p = orders in the batch that are still unpaid.
- Batch: orders from the last cut-off up to Friday 23:59 IST (same rule as D-093, Q5).
- Saturday ~10 PM IST: one short "final count" line, because payments can still be confirmed during Saturday. Only send it if the number changed since the morning.
- If there are no orders, the line still goes: "Kal kaffarah: 0 order".
- Only counts and order numbers. No donor names, phone numbers or emails in Telegram.
- Test with mail-block on and 2 test orders (1 paid, 1 unpaid). Run the job by hand, check the text, then trash the orders.
