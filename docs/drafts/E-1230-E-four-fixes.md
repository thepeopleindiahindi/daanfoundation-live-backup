E-1230-E. Execution window. The four points from E-1230-D Part 1. Read CLAUDE.md first. By pasting this, the owner says yes to all of it, including going live.

BACKUP FIRST: ~/backups-daan/e1230e/ and d:\claude\daan-backups\e1230e-2026-12-30\ (the plugin file and every post row you change). Check live = repo before.

A. GREETING (D-110b)
plugins/upi-qr-payment/upi-qr-payment.php, "We could not find your payment" mail, get_content_html() and get_content_plain(): use daan_mail_greeting( $this->object ) in both places (escaped in HTML), with today's "Dear <name>," / "Dear Donor," as fallback if the function does not exist. Nothing else in the mail changes.
Test with mail and Telegram blocked, HTML and plain: kaffarah, iftar, ration kit, and one without a first name. Kaffarah and iftar start "Assalamu alaikum", the others "Dear". Send nothing.

B. TRANSLATOR (D-099, E-1226-L): dropped by the owner. Build nothing. In docs/fiqh/decisions.md write under D-099: "Dropped by the owner, 2026-12-30. Not built."

C. "24/7" in post 6767 (/islamic-charity-ngo-zakat-iftar-india/)
Old: "Whether it is an Eid gift charity for orphans or a large-scale Ramadan food packs delivery, our team is on the ground 24/7."
Remove this one sentence. If the paragraph is then empty, remove the paragraph; otherwise keep the rest.

D. DONOR STATES
Our completed donations do include donors from Uttar Pradesh, Maharashtra, Telangana, Karnataka, Tamil Nadu, Kerala and Gujarat (checked in the orders on 30 December, totals only). There is no record for "regularly", "choose us for zakat" or volunteers from those states.
1. Post 6768 (fidyah for a sick person). Old: "Many donors from Uttar Pradesh, Maharashtra, Telangana, Karnataka, Tamil Nadu, and even Kerala choose us for zakat donation in Amroha and beyond."
   New: "People from many states in India, including Uttar Pradesh, Maharashtra, Telangana, Karnataka, Tamil Nadu and Kerala, have donated to Daan Foundation."
2. Post 6919 (/zakat-distribution-drive-2027/). Old: "Donors from Uttar Pradesh, Maharashtra, Telangana, and Karnataka regularly contribute to zakat donation in Amroha."
   New: "People from many states in India, including Uttar Pradesh, Maharashtra, Telangana and Karnataka, have donated to Daan Foundation."
3. Post 6967 (/where-does-your-iftar-donation-go/). Old: "Donors from Kerala, Bengaluru, and Maharashtra support our iftar work in Amroha, trusting that a donation routed through an established Amroha-based NGO is easier to verify than an informal local collection."
   New: "People from many states in India, including Kerala, Karnataka and Maharashtra, have donated to Daan Foundation."
4. /reliable-ramadan-iftar-donation-websites/ and /donate-iftar-safely-upi/ make the same kind of claim. Do not change them; put the exact sentences and a suggested new line in the report.
5. /communal-kitchen-vs-community-kitchen/ (7614): checked by the thinking window on 30 December, the visible text has no old "Amroha" sentence; only the footer address and registration line. Look once more; if it is clean, correct the note in docs/handover/E-1230-D-final-check.md. Change nothing there.

RULES FOR C AND D: exact match, exactly one hit each; if the text differs, stop for that line and report it. Also change the same sentence if it is in FAQ schema. No change to title, slug, meta, focus keyword, "Published on", Qur'an/hadith/fatwa words or any other sentence. Do not touch the old-kaffarah-donors mail draft (another job).

CHECK: php -l; md5 live = repo; the four articles 200, one H1, valid JSON-LD, old sentences 0, new sentences 1; title and meta the same as before; purge the page cache. Block Google Analytics. Trash TEST orders. Run independent checks in parallel.
Update log.md and decisions.md, commit by explicit path, push to backup main, never origin.
Report in simple Roman Hinglish, max 20 lines, in one copy box: what changed, checked how, the two sentences from D4, rollback command, Desk line (QUICK-CHECK).
