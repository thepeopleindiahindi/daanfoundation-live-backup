E-1230-F. Execution window. Read CLAUDE.md first. By pasting this, the owner says yes to Part A going live. Part B is a list only: change nothing live in Part B.

PART A: DONOR LINE IN TWO ARTICLES (live)
Backup: ~/backups-daan/e1230f/ and d:\claude\daan-backups\e1230f-2026-12-30\ (both post rows).
New sentence for both: "People from many states in India, including Uttar Pradesh, Kerala, Karnataka, Telangana and Gujarat, have donated to Daan Foundation."
1. /reliable-ramadan-iftar-donation-websites/, replace: "Over the years, donors and volunteers connected with these Ramadan drives have come from regions as varied as Kerala, Bengaluru and other parts of Karnataka, Hyderabad and Telangana, and Gujarat, alongside continued support from within Uttar Pradesh itself."
2. /donate-iftar-safely-upi/, replace: "Donors and volunteers have come from places as varied as Kerala, Bengaluru and elsewhere in Karnataka, Hyderabad and Telangana, and Gujarat, alongside steady support from within Uttar Pradesh."
Exact match, exactly one hit each; otherwise stop for that line and report. The same sentence in FAQ schema changes too. No change to title, slug, meta, focus keyword, "Published on" or any other sentence.
Check: both pages 200, one H1, valid JSON-LD, old sentence 0, new sentence 1, the text around it still reads well; purge the page cache.

PART B: HOW WE SAY ZAKAT IS HANDLED (list for the owner, nothing live)
Reason: Terms 20.1 says every contribution is a general donation and we do not receive, record or allocate donations under any religious head. Some pages still promise the opposite. D-077 part B was closed by the owner on 21 December, so these pages stay untouched until he says yes to the list.
1. On /zakat/, /how-to-give-zakat-online-india-upi/ (7447), /lillah-sadaqah-zakat-me-farq/ (7448) and /zakat-distribution-drive-2027/ (6919), find every sentence, visible or in schema, that says how Daan Foundation keeps, separates or spends zakat or sadaqah ("separate account", "only to eligible Muslims", "never used for staff...", "funded from Sadaqah"). Search the rest of the site for the same claims and add what you find. docs/fiqh/d077-list-2026-12-21.md is a starting point; check it against the live pages.
2. Write docs/drafts/E-1230-F-zakat-old-new.md: page | old sentence | new sentence. The new text must agree with Terms 20.1, promise nothing about separate accounts or eligibility, and not say "we do not accept zakat" (D-060). Where a plain removal is enough, write "remove".
3. Do not change general explanations of zakat, Qur'an, hadith or fatwa words, titles, slugs or metas. If a title or meta makes such a promise, only list it.

BOTH: block Google Analytics, send nothing. Update log.md, commit by explicit path, push to backup main, never origin.
Report in simple Roman Hinglish, in one copy box: Part A result and rollback command; Part B number of sentences per page and the full old | new list. Desk line (QUICK-CHECK).
