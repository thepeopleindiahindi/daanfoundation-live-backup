E-1230-B. Execution window. Two parts with different dates. Read CLAUDE.md first. By pasting this, the owner says yes to both parts.

PART 1: TODAY (must be live before Sunday 3 January, 9 PM)
The Sunday "kaffarah given" donor e-mail, daan_kf_done_message() in plugins/daan-order-tools/kaffarah.php, still has Roman Hindi (subject and first paragraph). Rule D-112: donor messages are in simple English.
1. Back up the live file (server ~/backups-daan/e1230b/ and d:\claude\daan-backups\e1230b-2026-12-30\). Check live = repo.
2. Make the subject and first paragraph English only. Reuse the English line already in the mail; do not say it twice. No new claims: say only what the code really knows (kaffarah given, date, numbers).
3. Keep: the greeting "Assalamu alaikum <name>," (D-110b), the closing dua, any Qur'an/hadith words, numbers, photos/links, who gets the mail and when.
4. Do not touch the brand line "Daan — insaan se insaan tak" in the mail footer.
5. Test with mail and Telegram blocked: print the mail for one kaffarah order with 1 and one with 2 or more kaffarah; send nothing. Before running kaffarah-kt/-kn/-ko tests, save the real daan_kf_* options and compare them afterwards. Trash the TEST orders.
6. php -l, md5 live = repo, home and /kaffarah/ 200. Show the owner the final subject and text in the report.

PART 2: ONLY ON OR AFTER 1 JANUARY 2027 (if today is earlier, stop after Part 1 and say so)
A. Monthly date update (D-102): follow docs/drafts/MONTHLY-DATE-UPDATE.md exactly. Back up every changed row and file first. Set visible "Last updated"/"Updated" dates and the matching schema dateModified to that day. Never change "Published on", datePublished, order, event, Ramadan, fatwa or report dates. No text, title, slug or meta changes. List outdated things for the owner; do not fix them. Purge the page cache; scan until no visible "Last updated" date is older than that day.
B. PHP error log: read ~/logs-private/php-errors.log on the server. Group by message, file and line, with count and last date. Report real errors separately from notices and from MCP discovery lines. No donor data in the report, log.md or git. Fix nothing without the owner's yes.
C. After B is reported: back up wp-config.php outside public_html, set WP_DEBUG and WP_DEBUG_LOG to false, keep WP_DEBUG_DISPLAY false, php -l, then check /, /donate/, /kaffarah/, /checkout/ (302 with an empty cart is normal) and wp-admin login page. Keep the log file.
D. Monthly closing MIS (D-095): check only whether the 1 January 09:00 run happened (option daan_mis_last) and the e-mail and Telegram message went out. If not, report why; do not send it again without the owner's yes.

FOR BOTH PARTS
Block Google Analytics in browser tests. No SEO change to /kaffarah/ before 8 January. Rollback command in the report. Desk check line. Update log.md, commit by explicit path, push to backup main, never origin.
Report in simple Roman Hinglish, short: what changed, checked how, rollback, what the owner has to do.
