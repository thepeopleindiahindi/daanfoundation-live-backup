E-1228-A: greeting in two ready messages (D-110, owner's permanent rule, 28 Dec 2026)

Rule: never "Namaste" or "Assalamu alaikum" to anyone; only Hi / Hello / Good morning, or no greeting. Read D-110 in docs/fiqh/decisions.md first (git pull from backup).

Change only these two places:
1. wp-content/plugins/daan-alerts/daan-alerts.php, function daan_al_unpaid_wa_url():
   'Namaste ' . $name . ' ji, Daan Foundation se ...'  ->  'Hello ' . $name . ' ji, Daan Foundation se ...'
2. wp-content/plugins/daan-order-tools/kaffarah.php, function daan_kf_done_message(), $hi:
   'Assalamu alaikum. Aapka kaffarah ...'  ->  'Aapka kaffarah ...'  (no greeting: the mail already starts with "Dear <name>,")
   Everything else in that message stays, including the closing dua.

Steps:
- Check that the live files are the same as the repo (md5). If not, stop and tell the owner.
- Search the live theme, our own plugins (daan-*), mu-plugins, WooCommerce mail settings and saved templates for namaste, namaskar, assalam, salam alaikum, नमस्ते, नमस्कार, अस्सलाम. Report anything else you find as a list. Do not change articles, pages, or Qur'an/hadith/fatwa words.
- Backup of both files on the server and the PC, php -l, upload, md5 again.
- Test without sending: print the output of both functions for one existing order, no real mail or WhatsApp to a donor, no donor data in the report. Kaffarah tests as before.
- Desk: QUICK-CHECK. log.md, commit by path, push to backup main.

Report in simple Roman Hinglish: old line, new line, test result, anything else found, rollback line.
