# E-1225-C — Monthly closing MIS (D-095), execution window

Run this after E-1225-A step 2 is finished. Follow the usual rules: backup first, plan → owner "haan" → build, mail-block for tests, lint on 8.2 and 8.3, md5 live = repo, log + push, and a "Desk:" line in the report.

## What the owner wants
On the 1st of every month, around 9:00 AM IST, send the closing of the previous month, covering every donation whose payment was received in that month. The kaffarah orders are included. The Saturday kaffarah count (D-093c) stays separate and unchanged.

## Which orders count
- Payment received in the month means the order status is Completed (payment confirmed) and the date paid (or date completed) falls between the 1st 00:00 and the last day 23:59 IST.
- Not counted: trashed orders, test orders (name TEST or an admin test), on-hold or unpaid orders, cancelled orders, refunded orders.
- Listed separately, as counts only:
  - still on-hold or unpaid from that month;
  - cancelled;
  - refunded.

## 1) Email to DAAN_OT_ALERT_TO (the owner's own address)
- Subject: `Monthly closing – December 2026 – daanfoundation.in`
- Body:
  - Total paid donations (count) and total ₹.
  - A table per cause: count, ₹.
  - A kaffarah block: orders, kaffarah (quantity), people (×10), diets (×20), ₹.
  - Payment-method split: UPI QR, Razorpay, other.
  - New donors against repeat donors (count).
  - Compared with the previous month: count and ₹, with the change as ±%.
  - Counts for on-hold, cancelled and refunded.
- Attachment CSV `daan-mis-2026-12.csv`, one row per paid order. Columns:
  - order no, date paid (IST), cause, qty, amount ₹, payment method, UTR or transaction ref, donor name, state.
  - No phone, no email and no address, to keep the file lean. The owner opens an order in WP Admin if needed.
- The CSV is built in memory, attached, then deleted. Do not keep a copy in uploads or any public folder.

## 2) Telegram (the owner's group)
- Summary only, without names, phone numbers or email addresses:
  "Dec 2026 closing: {N} paid donations, ₹{total}. Kaffarah: {k} order / {n} kaffarah ({n×10} log, {n×20} diet). On-hold/unpaid {h}, cancelled {c}. Full list e-mail me."

## Schedule and safety
- A WP-Cron single job for the 1st of each month at 09:00 IST. It reschedules itself for the next month. Server cron already calls wp-cron every 15 minutes.
- It runs only once per month: save option `daan_mis_last = YYYY-MM` and skip if that month is already done.
- If the mail fails, send a Telegram alert and retry hourly that day.
- Manual run: `wp eval 'daan_mis_run("2026-12", true);'` sends to the admin address only, for tests and for any re-send.

## Test before the 1st of January
- Run it manually for 2026-11 (a full month) with the mail-block on. Show the owner the email HTML, the first 5 CSV rows with names masked in the report, and the Telegram text.
- Check that the totals match WP Admin → Orders filtered to Completed in November.
- Then run it once for real for 2026-11, to the owner's address only, so the owner can see the format.
- The first scheduled run is 1 January 2027, 09:00 IST, for December 2026.

Desk check: internal report (not public); QUICK-CHECK for the email and Telegram wording.

## Addition (owner, 25 Dec, D-095b): Telegram "MIS sent" notice
- Every time the MIS mail is actually sent (scheduled or manual re-send), post to the owner's Telegram group, after a successful wp_mail and never before:
  "📊 MIS sent: {Mon YYYY} closing, Foundation Gmail me dekhein. {N} donations, ₹{total}. Kaffarah: {k} order / {n} kaffarah. On-hold/unpaid {h}, cancelled {c}."
  This replaces the earlier summary line, so there is one message, not two.
- If the mail fails, post instead: "⚠️ MIS mail NOT sent ({Mon YYYY}), dobara koshish har ghante." Then the hourly retry, and an "MIS sent" notice when it succeeds.
- Now, once: post the notice for the November 2026 MIS that was already mailed (40 donations, ₹44,546).
- No names, phone numbers or emails. Test with Telegram blocked first and show the text.
