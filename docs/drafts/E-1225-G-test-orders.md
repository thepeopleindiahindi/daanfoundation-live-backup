# E-1225-G: in-house test orders (D-095a update, PERMANENT)

Owner rule: orders placed with these emails are our own system tests. They are never real donations and are never paid.
- daanfoundationindia@gmail.com
- qurbanieasy@gmail.com
- arksuri@gmail.com
- thepeoplehindi@gmail.com

An order is a TEST order if ANY of these is true:
1. the billing email, case-insensitive and trimmed, is one of the 4 above;
2. the billing name or company is "Daan Foundation" (any case or spacing);
3. the name or email contains "test".

## Build
- One shared function, `daan_is_test_order( $order )`, with the 4 emails in a constant `DAAN_TEST_EMAILS`. Use it in:
  - the MIS (counts, CSV, Telegram, new/repeat donors, previous-month comparison);
  - the Saturday kaffarah count (D-093c);
  - the Step N job;
  - any other donation report or count.
- Mark these orders: add order meta `_daan_test_order = yes` and an order note, "Test order (in-house email/name) – not a donation".
- Auto-clean: a daily job moves TEST orders that are older than 3 days to the WooCommerce **trash**. This is trash, not a permanent delete, so an order can be restored for 30 days. Never trash an order that has a real payment record. Skip any order with a UTR or a transaction id, and alert the owner on Telegram instead.
- Before switching on the auto-clean:
  - list every existing order the rule would catch: order no, date, status, ₹ (show the email masked);
  - wait for the owner's "haan";
  - then trash them.
- Re-run the November MIS with mail blocked, show the count, then send it once to the Foundation Gmail with no Telegram.
- Lint 8.2/8.3, check md5, backup first, update the log and push.

Desk: internal, n/a.
