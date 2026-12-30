E-1230-D. Execution window. Final check of all prompts, plus the 1 January work. Read CLAUDE.md and the last entries of log.md first. This replaces Part 2 of E-1230-B.

STEP 0: run "date" (IST). Before 1 January 2027 do only Part 1. On or after 1 January 2027, 9:30 AM, do only Part 2.

PART 1: TODAY. READ-ONLY. Change nothing on the live site.
1. Make one table of every prompt E-1226-A to E-1230-C in docs/drafts: prompt | live / not live / replaced | proof seen today (page, option, code or cron) | anything left open. Take the claim from log.md, but check the live site yourself; do not copy "live" from the log. E-1227-F was replaced by E-1227-G.
2. Check in detail:
   - daan-order-tools, daan-alerts and theme PHP and CSS: live = repo (md5, ignore line endings).
   - Home, /kaffarah/, /donate/, /fidya/, /ramadan/, /rashan-kit-daan/, /product/sponsor-a-family/, /terms-conditions/, /kaffarah-terms/: 200, one H1, valid JSON-LD, no JS error, no sideways scroll at 375 and 1366. /whatsapp: 302 to WhatsApp.
   - Options: daan_home_g=yes, daan_photos=new, daan_kf_ownform=yes.
   - Cron: daan_kf_10am 10:00, daan_kf_830pm 20:30, daan_kf_9pm 21:00, daan_kf_10pm 22:00, daan_mis_monthly 1 January 09:00 IST; nothing late.
   - Kaffarah batch for Sunday 3 January: order numbers and quantities only, no mail sent yet.
   - Donor texts in code: no Hindi or Roman Hindi except the brand line (D-112); greetings follow D-110 and D-110b.
3. If something is broken or missing: do not fix it. Write what, where, and a one-line suggested fix for the owner's yes.

PART 2: ON OR AFTER 1 JANUARY 2027, 9:30 AM. By pasting this, the owner says yes to steps A and C.
A. Monthly date update (D-102): follow docs/drafts/MONTHLY-DATE-UPDATE.md exactly. Back up every row and file first. Set visible "Last updated"/"Updated" dates and the matching schema dateModified to that day. Never change "Published on", datePublished, order, event, Ramadan, fatwa or report dates. No text, title, slug or meta change. List outdated things; do not fix them. Purge the page cache and scan until no visible "Last updated" date is older than that day.
B. PHP error log: read ~/logs-private/php-errors.log. Group by message, file and line, with count and last date. Keep real errors apart from notices and MCP discovery lines. No donor data in the report, log.md or git. Fix nothing.
C. After B is written down: back up wp-config.php outside public_html, set WP_DEBUG and WP_DEBUG_LOG to false, keep WP_DEBUG_DISPLAY false, php -l, then check /, /donate/, /kaffarah/, /checkout/ (302 with an empty cart is normal) and the login page. Keep the log file.
D. Monthly closing (D-095): did the 1 January 09:00 run happen (option daan_mis_last = 2026-12), and did the e-mail and Telegram message go out? If not, report why; do not send it again.

RULES
Never send a mail, Telegram or WhatsApp message to a donor. Never print secrets or donor data. Block Google Analytics in browser tests. No change to /kaffarah/ text before 8 January; only its date may change in Part 2 A. Run independent checks in parallel.
Update log.md, commit by explicit path, push to backup main, never origin.
FINAL REPORT in simple Roman Hinglish, in one copy box, max 25 lines: (1) done and checked, (2) problems found, with suggested fix, (3) not done and why, (4) what the owner has to do, (5) rollback commands if anything changed. Desk line: "n/a (check only)" for Part 1, "n/a (dates only)" for Part 2.
