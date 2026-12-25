# E-1226-I: kaffarah uses OUR donate form, not the WooCommerce checkout (owner, 25 Dec, URGENT, D-093t)

Owner: the kaffarah section opens the ready-made WordPress/WooCommerce form. We don't need it. Use the form we built. Add an optional "special note / instructions" box so the payer can tell us something.

Found by the thinking window (read-only):
- Other causes: the sidebar card "Make a Donation" (cause, [−] n [+], Total, Donate Now) -> /donate/ (page-donate.php, our own form: donor details, state, UPI QR; ajax `daan_place_order`; supports ?cause= &qty= and fixed causes).
- Kaffarah: /kaffarah/ card `form.kf-form` (plain "Number of kaffarahs" input) posts to /product/fidyah-kaffarah/ (6812) -> Woo cart -> /checkout/ (Woo form with order_comments etc.).

## Build
1. "Give Kaffarah" (on /kaffarah/, product 6812, the Hindi section button and any kaffarah CTA) -> `/donate/?cause=<kaffarah cause key>&qty=N`. Our [−] n [+] stepper + "Total ₹2,400 · 20 meals" on the /kaffarah/ card, in the same look as the other cards (orange button, D-093i).
2. /donate/ with the kaffarah cause: fixed ₹2,400 × qty (server-side price, no tampering, the same max as now), the kaffarah-terms consent (link /kaffarah-terms/), and the "Sunday" line. Kaffarah stays OFF the general /donate/ cause list (separate segment, D-093); it is reachable only by the link. No mixing with other causes in one order (same rule as now).
3. New optional box, shown for kaffarah: label "Anything you want to tell us? (optional)", placeholder "For example: a question, or a request about your order". Max 300 characters, plain text (strip HTML/links), saved as the order's customer note; shown in wp-admin, in the order mail to staff and in the donor's copy. NOT in Telegram, the Saturday count, the MIS or any report (privacy). No "on behalf of / name of person" wording (D-093d).
4. Every D-093 rule must work exactly the same for orders made through `daan_place_order`: cause/category for the kaffarah counts, Friday 11:59 PM / Saturday-payment cut-offs and the Sunday date in mails, Step N (Sunday 9 PM "ada ho gaya", staff button), Step O, Saturday 9 AM/10 PM Telegram count, MIS kaffarah line, test-order rule D-095a, order attribution. Rerun the earlier 48 kaffarah tests + new ones (note saved, note >300 cut, HTML stripped, qty tamper, mixing rejected).
5. Safety net: a direct add-to-cart of 6812 or /checkout/ holding 6812 -> redirect to /donate/?cause=...&qty=same. Product URL 6812 stays (no slug/URL change).

## Rules
- Build behind a preview switch first; the owner says "haan" IN THE EXECUTION WINDOW before ON.
- Backup first (server ~/backups-daan/e1226i, PC d:\claude\daan-backups\e1226i-2026-12-25). Desk QUICK-CHECK on the new label text. Screenshots 375/1366 (mobile: card on top, no card in card). Guard stays 1. Test orders use in-house emails (auto-excluded). Log + commit + push.
