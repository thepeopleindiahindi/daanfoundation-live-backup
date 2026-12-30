E-1230-C (D-113). Execution window. New donor e-mail: every Saturday 10:00 AM IST, to the kaffarah donors whose kaffarah is due the next day. Read CLAUDE.md, D-093, D-093b, D-110b and D-112 first. By pasting this, the owner says yes to the text below and to making it live. It must be live before Saturday 2 January 2027, 10:00 AM.

WHO GETS IT
- Only orders in daan_kf_sat_count( tomorrow's Sunday )['paid']: kaffarah, Completed (payment received), due that Sunday, not refunded, not a test order. Reuse this function; do not write a second selection.
- Never: on-hold, unpaid, cancelled or refunded orders, or orders due on a later Sunday.
- One mail per order. Skip orders without a valid e-mail or already marked as given.

WHEN
- Daily WP-Cron event daan_kf_10am at 10:00 IST, built like daan_kf_9pm; it does work only on Saturday and only when daan_kf_live(). Server cron runs every 15 minutes, so it goes between 10:00 and about 10:15.
- Late guard: if the run is late, send only between 10:00 AM and 8:00 PM IST on Saturday. Never on Sunday or later.
- Once only: save order meta _kf_sat_mail = the Sunday date after a successful send, and add an order note. If the order is moved to another Sunday, it may get the mail for the new Sunday. If sending fails, add an order note and try again hourly until 8:00 PM the same Saturday; donors who already got it never get it twice.
- A payment confirmed after the 10:00 run gets no extra Saturday mail: the donor's payment mail already shows the planned Sunday.
- Copy to DAAN_OT_BCC in the same way as daan_kf_send_done().

TEXT (final; plain English; fill the brackets from the order)
Subject: Your kaffarah is scheduled for tomorrow, Sunday (#[order no])

[daan_mail_greeting(): Assalamu alaikum <first name>,]

Thank you for trusting us with your kaffarah. We are writing to let you know that it is scheduled for tomorrow, Sunday, [3 January 2027].

Your kaffarah (box, same style as the order mail):
Reference number: [order no]
Number of kaffarah: [n]
Tomorrow's plan: 2 full meals each for [n x 10] people in need ([n x 20] meals, [daan_kf_food()])

Our team will cook the meals and give them to people in need. You do not need to do anything more.

Once your kaffarah has been given, we will send you another e-mail to confirm it. If weather, supply or any other reason changes the day, we will tell you by e-mail.

If you have a question or need to correct any detail, please reply to this e-mail today, or message us on WhatsApp: [link https://wa.me/ + DAAN_WHATSAPP_NUMBER, link text "WhatsApp us"].

May Allah accept it from you.

[link Kaffarah Terms]
Team Daan Foundation

RULES
- No photo or video promise, no price, no Hindi, no old facts. The mail must not say the kaffarah "has been given".
- "Reply to this e-mail": check that Reply-To goes to a mailbox we read. If it does not, set it to the site's normal contact address for this mail.
- Do not change the Telegram counts (9 AM, 10 PM), the Sunday button, the Sunday 9 PM mail or the order mails.
- /kaffarah/ says "Two mails". Do not touch that page now (no change before 8 January, D-093x). Note in log.md that this line becomes "Three mails" after the 8 January measurement, with the owner's yes.

TEST (mail and Telegram blocked, Google Analytics not loaded)
1. Backup: ~/backups-daan/e1230c/ and d:\claude\daan-backups\e1230c-2026-12-30\. Check live = repo (kaffarah.php now 9523b386).
2. Dry run for Sunday 3 January 2027: list order numbers and quantities only. On 30 December about 13:40 there were 3 orders, 4 kaffarah (#8173, #8205, #8208). Explain any difference.
3. TEST orders with a generic test address: quantity 1 and 2; on-hold; refunded; due the next Sunday; no first name. Clock cases: Friday 10:00 none; Saturday 09:59 none; 10:00 sends; second run sends nothing; failed send is retried; 20:01 none; Sunday none.
4. Existing tests kt, kn, ko pass. Save the daan_kf_* options and the real orders' meta before, and compare after. Trash the TEST orders.
5. View the rendered mail at 375 px and desktop width. php -l, md5 live = repo, / and /kaffarah/ 200, next run of daan_kf_10am is 10:00 IST.
6. Do not send anything to a real donor by hand; the first real send is the Saturday 2 January run. A test copy may go only to DAAN_OT_ALERT_TO.

ROLLBACK: one command in the report that restores kaffarah.php and clears the daan_kf_10am event.
Add the decision as live under D-113 in docs/fiqh/decisions.md, update log.md, commit by explicit path, push to backup main, never origin. Desk check line. Report in simple Roman Hinglish, short, with the final mail text and a picture of it.
