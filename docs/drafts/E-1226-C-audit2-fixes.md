# E-1226-C: audit 2 fixes (owner, 25 Dec, D-093l)

Backup first (.htaccess and the plugin). Update the log, push, and add a "Desk:" line to the report.

1. Redirects (owner order, URL rule satisfied): change the existing 301 targets so each goes in one hop.
   - /fidya-and-kaffara/ (page 5849): currently → /fidya/; change to → /kaffarah/
   - /product/fidya-and-kaffara/ (5922): currently → /; change to → /kaffarah/
   Test both with curl: one 301, and the target returns 200. Check that no other rule chains through them. Add them to the D-036 list in decisions.md.
2. Leave every other closed-cause product redirect exactly as it is (→ home). The owner said so.
3. Update the plugin woo-checkout-field-editor-pro from 2.2.2 to 2.2.3. Before and after, run one test donation (in-house email, so it is auto-trashed): the /donate/ form, the checkout fields, the India rules (D-046: state, PIN, mobile 6–9) and the UPI box. If anything breaks, roll back.
4. Write PHP errors to a private log for 7 days: WP_DEBUG_LOG goes to a path outside public_html, and WP_DEBUG_DISPLAY stays false. Reminder for 1 Jan 2027: read the log, report the errors to the owner, then switch logging off.
5. Request re-indexing: nothing new, because the redirects pass their value on by themselves.
