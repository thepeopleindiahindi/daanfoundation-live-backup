# E-1225-F: MIS exclusion rule (D-095a, PERMANENT)

1. In `daan-order-tools/mis.php`, leave out every order where:
   - the billing first name, last name, company or email contains "test" (case-insensitive); or
   - the billing full name or the company, after trimming and collapsing spaces, equals "daan foundation" (case-insensitive).

   These orders are not counted, not listed in the CSV, not shown in the Telegram summary, not used in the new/repeat donor count and not used in the previous-month comparison. Do not add a line that mentions them.
2. Apply the same rule to the Saturday kaffarah count (D-093c) and the Step N job.
3. Re-run November 2026 with the mail-block on. Expected: #7518 and #7505 are gone, and the total is 41 orders, ₹44,547. Confirm with a separate count and show the result.
4. Then send the corrected November MIS once to DAAN_OT_ALERT_TO, with no Telegram.
5. Run lint on 8.2 and 8.3, check md5 live = repo, update the log and push.

Desk: internal report, n/a.
