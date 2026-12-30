PROMPT E-1230-A (D-112): donor WhatsApp text in English

Owner rule D-112 (30 Dec 2026, permanent): every message that goes to a donor (WhatsApp, e-mail, SMS, Messenger, alert buttons) is in simple English. Read CLAUDE.md and docs/fiqh/decisions.md D-112 first.

Problem: wp-content/plugins/daan-alerts/daan-alerts.php, function daan_al_unpaid_wa_url() (about line 857) builds a Roman Hindi text for the WhatsApp button of the "Someone tried to donate" alert.

1. Back up the live file (server ~/backups-daan/e1230a/ and PC d:\claude\daan-backups\e1230a-2026-12-30\). Check that live = repo before the change.
2. Replace only $text with:
"Hello <first name>, this is Daan Foundation. You started a donation of ₹<amount> for <cause> on our website, but the payment was not completed. If you would like to complete it, here is the link: <order link>"
new line: "If you had any difficulty, please tell us here and we will help."
new line: "Thank you,"
new line: "Daan Foundation"
Keep the same name, amount, cause and link code. If there is no first name, write "Hello," and not "Hello Donor,". Remove "ji" and the Hindi tagline.
3. Search daan-alerts, daan-order-tools, upi-qr-payment and the theme for any other donor-facing WhatsApp, e-mail or SMS text in Hindi or Roman Hindi. Change nothing else; list what you find. Team-only alerts, website pages, articles and social posts are not part of this task.
4. php -l, deploy, md5 live = repo. Test by building the URL for one on-hold test order and decoding it. Send nothing to a real donor.
5. Desk check (QUICK-CHECK), log.md, commit by path, push to backup main. Report in 5 lines with the rollback command.
