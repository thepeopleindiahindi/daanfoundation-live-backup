E-0102-A: stop the late "Someone tried to donate" Telegram message (owner order, 2 Jan 2027, replaces D-088)

WHY
The donation card comes to Telegram at once when a donor presses Continue on /donate/. A second message, "Someone tried to donate", waits 20 minutes and then for the 15-minute server cron: it came 21 to 35 minutes after the donation was started. It is also often wrong: 7 of the 10 sent since 22 December were for donors whose payment was later accepted, because the site cannot see the bank. Owner: on time, or not at all. The card is the on-time message, so the second one goes.

0. BACKUP
wp-content/plugins/daan-alerts/daan-alerts.php: ~/backups-daan/e0102a/ and d:\claude\daan-backups\e0102a-2027-01-02\, with rollback.sh. Compare live and repo first (equal on 2 January).

A. CHANGE (only daan-alerts.php)
1. No order schedules "daan_al_unpaid" any more. Remove the waiting "daan_al_unpaid" actions. Keep the callback as an empty function, so that one left over does no harm.
2. In the donation card, for status "Payment pending" only, the last line changes from "Payment pending" to "Payment pending: check the bank before you accept". daan_al_status() itself stays unchanged, because the Google Sheet and the WhatsApp text use it. All other lines, icons and buttons stay.
3. WhatsApp links in old "tried to donate" messages must keep working until they expire: leave the /wa route and its page. Old order meta and notes stay.

DO NOT TOUCH: the card's buttons, "Not received" and its mail, the 24-hour cancel, the 9 AM summary, /pending, /today, the Google Sheet, donor mails.

B. CHECK
1. One test order on /donate/ with the name "Daan Foundation": the card arrives within seconds (write down both times), with the new line; no "daan_al_unpaid" action exists for it, and after 40 minutes no second message has come. Then cancel it.
2. Accept / Not received / Cancel still change the card as before (use the test order where possible, no real donation).
3. Count of pending "daan_al_unpaid" actions = 0. No new lines in the PHP error log. Live = repo.
4. Search the site and the plugin for other texts that promise the 20-minute alert; report them.

REPORT in simple Roman Hinglish, max 10 lines: what changed, seconds until the card came, second message yes/no, rollback line, "Desk: score X/10, checklist QUICK-CHECK", commit ID. Mark D-121 LIVE in docs/fiqh/decisions.md, log it, commit by explicit path, push to backup main.
