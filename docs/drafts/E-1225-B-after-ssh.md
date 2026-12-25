# E-1225-B — SSH wapas aaya: ruke hue saare kaam (execution window)

SSH is working again on the new server. Do the work below in this order. Report to the owner after each part.

## Rules for every part
- Backup first: server ~/backups-daan/<task>, PC d:\claude\daan-backups\<task-date>.
- Before any live change, give the owner a short plan and wait for "haan".
- D-082 (old content stays), D-046 (India only), URL rule (no redirect, delete or slug change without the owner), no 80G claim.
- Do not change the words of the Qur'an, hadith or fatwas.
- Never put a password or donor data in chat, the log or git.
- After every part: update log.md, commit by path, push to `backup` main (never to origin).
- Every report ends with "Desk: score X/10, checklist Y" (D-083).

## Connection (new server, after the Hostinger migration of 24 Dec)
- Host: `srv1493.main-hosting.eu` (not the old 91.108.107.19), port 65002, user u772581407. Login details are in D:/claude/qubanueasy/.env.
- Site path: `~/domains/daanfoundation.in/public_html`. WP 7.2. `wp` is on PATH. CLI PHP is 8.2.37; web PHP is 8.3 (D-090).
- The new server already serves the live site, so every change here is a live change.
- Hostinger's IP redirect finishes in about 3 days. Use the hostname, not the IP.

## Part 1: checks after the move (read-only, except cron if needed)
1. md5 of the theme `daan-custom` and the plugins `daan-order-tools`, `upi-qr-payment` and `daan-alerts`, live against the repo. Report any file that differs; do not overwrite it.
2. Cron:
   - wp-config.php has DISABLE_WP_CRON. Check whether hPanel → Cron Jobs still has the job that runs wp-cron (on the new server, `crontab` is not available as a command).
   - If the job is missing, set the same job again in hPanel. The owner clicks the button.
   - Then check that `daan_ot_hourly`, `upq_hold_watch_job`, `daan_hourly_cleanup` and the action_scheduler jobs actually run (their "last run" moves forward).
3. Mail: test through the mail-block, so no mail is sent to a donor. Confirm that wp_mail/SMTP works on the new server.
4. Check that `~/backups-daan` and the old backups are all there.
5. SSL: certificate valid at https://daanfoundation.in/, plus its expiry date.
6. Telegram alert (daan-alerts): one test, with the mail-block on.

## Part 2: E-1224-A (D-092) easy UPI payment — finish the deploy
- The code is built on the PC and not committed: `wp-content/plugins/upi-qr-payment/upi-qr-payment.php`. It adds a trust line above the QR, 3 steps, a "Save QR to gallery" button on mobile only, and the `easy_pay` setting (default on).
- Backup already taken: d:\claude\daan-backups\e1224a-2026-12-24. Take a fresh server backup now.
- Run lint with PHP 8.2 and 8.3 on the server, then deploy.
- Test order with the mail-block on, at 375 and 1366 width. The old flow (QR + UTR) must keep working as before; this only adds to it.
- Delete the test order and check md5 live = repo.
- Commit, then report.

## Part 3: E-1225-A (D-093) Kaffarah (Qasam) segment
- Full prompt: `docs/drafts/d093-kaffarah/PROMPT-E-1225-A.md` (steps A–M). Decision: `docs/fiqh/decisions.md` D-093.
- The owner has made every decision. Price ₹120 × 20 = ₹2,400. Sunday lunch; orders up to Friday night count for that Sunday. No new URL: /kaffarah/ and product 6812 stay, and their title and meta do not change. The only new page is /kaffarah-terms/ (noindex). No Fidya anywhere. Not on the main dashboard or the main Terms.
- Give the owner the plan first, then build step by step.
- 20 articles (`docs/drafts/d093-kaffarah/articles/`, `manifest.json`, `import-kaffarah.php`):
  - Import them as DRAFTS only, with `KF_MODE=dry` first and then `apply`. Do not publish.
  - Publishing comes later: 2–3 a week, after the Desk check and the Mufti check. The points flagged for the Mufti are in the README.
- Article 6946: add only the one line linking to /kaffarah/ (step M).

## Part 4: reminders only (do nothing now)
- 30 Dec: if nothing has broken, delete the 3 plugins that were turned off: upi-qr-code-payment-for-woocommerce, variation-swatches-woo, white-label-cms (D-090).
- The FTP login in my-sweet-page-09/.env was refused. SSH is enough, so do not ask for FTP.

Desk check: Part 2 and Part 3 are new donor-facing text. Run the matching checklist; Part 3 needs a full review in psychology-desk/reviews/.
