E-1230-H: remove zakat from daanfoundation.in (owner order, 30 Dec 2026)

The owner confirms by pasting this: permanent deletion of the 8 items in A, and removal of zakat from the pages in B. Daan Foundation takes no zakat and does not want the topic on the site. This replaces E-1230-G (do not run it) and overrides D-077 part B, D-082b and the URL rule for the items below only. Record it in docs/fiqh/decisions.md under the next free D number.

0. BACKUP FIRST
Full database, plus WXR export, Elementor data and meta of every item in A and B, .htaccess and changed theme files: server ~/backups-daan/e1230h/ and PC d:\claude\daan-backups\e1230h-2026-12-30\. Check that the files open. Write rollback.sh. No backup = no deletion.

A. DELETE PERMANENTLY (check ID and slug match before each one; if not, stop)
page 5833 /zakat/ | page 6786 /zakat-calculator/ | post 6919 /zakat-distribution-drive-2027/ | post 7447 /how-to-give-zakat-online-india-upi/ | post 7448 /lillah-sadaqah-zakat-me-farq/ | post 7435 /can-zakat-be-given-as-ration-kit/ | post 6767 /islamic-charity-ngo-zakat-iftar-india/ | product 5921 (zakat)
- Before deleting product 5921: if any order contains it, make it private instead, so order history stays whole, and report that.
- Do not delete images: other pages may use them.
- Then delete product category 44 and tags 58, 71, 80 (terms only, never the other posts that carry them).
- .htaccess: these 7 URLs answer 410 Gone, with and without the slash, and also /product/zakat/. Every old redirect that ended at one of them (zakat-2, the long old article URL and others) also gives 410. No redirect to home. All other rules stay.

B. KEEP THE PAGE, REMOVE ZAKAT FROM IT (slug and published date stay)
- 6768 (Fidyah article), 6555 (Ramadan 2026 archive), /sadaqah/, /zakat-al-fitr/ 6795, 7437 (Fitrana 2027), draft 7988, and page 5856 (Elementor data; say which page it is).
- Remove sentences, FAQs, table rows, links, image alt texts and schema about zakat. Name for 6795: "Fitrana" only, also in 7437.
- Take the word zakat out of the visible titles, SEO titles, meta descriptions and focus keywords of these pages. Change nothing else in them. Save old | new.
- No empty heading, question without answer or broken paragraph may remain. Never alter Qur'an, hadith or fatwa words: if such a quotation contains zakat, leave it and report it.
- Remove links to the A pages everywhere: articles (including /feeding-the-poor-daily-life-inside-a-community-kitchen/, /meals-with-dignity-how-we-maintain-hygiene-and-respect-at-daan-foundation/, /ration-kit-distribution-volunteers/), menus, theme, product suggestions, stepper, calculator template, sitemap.
- Alt text of images 5656, 6392, 6430, 6431, 6432, 6918: remove zakat; say only what the photo shows.
- Theme and plugin: remove visible zakat text. Code that BLOCKS a zakat cause at checkout and the guard stay. Update the guard's page list so it does not expect the deleted pages.

DO NOT TOUCH: /kaffarah/, product 6812, both kaffara articles, Terms, orders, donor data, bank interest pages. If zakat appears there, only report it.

C. CHECK LIVE (375 and 1366; block Google Analytics; purge the cache first)
- 7 URLs + /product/zakat/ = 410. Every remaining sitemap URL = 200. The A pages are not in the sitemap. 0 internal links to them.
- Scan all sitemap URLs: 0 "zakat" in visible text, title, meta, schema and alt. List every exception (slugs of 6768 and 6795 are expected).
- Home, /donate/, one product and checkout load normally; no PHP errors.
- Desk: RULES.md and QUICK-CHECK.md for changed text.

REPORT in simple Roman Hinglish, max 25 lines: what was deleted; what was changed (old | new titles); exceptions; backup path; rollback line; "Desk: score X/10, checklist Y"; commit ID. Log it, commit by explicit path, push to backup main.
