E-1231-A: full donor address on both donation forms (owner order, 31 Dec 2026, D-119)

GOAL
Daan Foundation must hold the full address of every donor. Two forms take donations and both must ask for the same address: (1) our own form on /donate/ (page-donate.php, handler for "daan_place_order" in inc/snippets.php), (2) the WooCommerce checkout (fields come from the Checkout Field Editor plugin "thwcfd", inc/d046.php and daan-order-tools). Live code first: compare live and repo before editing.

WHAT IS THERE NOW (checked 31 Dec)
- /donate/: first name, last name, email, mobile, PAN (optional), city, state, PIN. No house, street, landmark or district.
- Checkout: the same plus one box "House number and street name". No separate street, landmark or district.

0. BACKUP
Changed files and the thwcfd options: server ~/backups-daan/e1231a/ and PC d:\claude\daan-backups\e1231a-2026-12-31\. Write rollback.sh. No order data in git.

A. THE FIELDS, same labels and same order on both forms
Existing fields stay as they are: names, email, mobile, PAN (optional, same help text), note, terms box, country India. Then a small heading "Your Address" and one line under it: "Please give your full address, so that our donor records are complete." Then:
1. "House / Flat No., Building *"  placeholder: H.No. 12, 2nd Floor  -> billing_address_1, autocomplete address-line1
2. "Street, Mohalla or Colony *"  placeholder: Gali No. 3, Gandhi Colony  -> billing_address_2, autocomplete address-line2
3. "Landmark (Optional)"  placeholder: Near the post office  -> order meta _daan_landmark
4. "City / Town / Village *"  -> billing_city (as now)
5. "District *"  -> order meta _daan_district
6. "State *" (as now)
7. "PIN code *" (as now)
- Every field keeps a visible label above it; the placeholder is only an example.
- Same look as the present fields. Two columns on a wide screen, one column at 375 px for the address fields. Nothing else in the design changes.

B. RULES (browser helps, the server decides)
- Required: 1, 2, 4, 5, 6, 7. Landmark may stay empty.
- House: 1 to 100 characters with at least one letter or number ("145" is valid). Street: 3 to 150. District: 2 to 60, letters in any script, same pattern as city. Landmark: up to 100.
- Accept Hindi and Urdu script, and / - , . # ( ) & '. Sanitize on input, escape on output.
- A clear English error under the field, focus on the first wrong field, everything already typed stays.
- Messages: "Please enter your house or flat number." / "Please enter your street, mohalla or colony." / "Please enter your district."
- Do not weaken D-046 (India only, mobile, state, PIN fits state), the terms box, the kit limits or the double-order guard. The Store API safety net gets the same checks for house, street and district if it can carry them; if not, report it.
- Orders made by staff in wp-admin and old orders without these fields must keep working, with no error and no empty "Landmark:" line.

C. WHERE THE ADDRESS MUST SHOW
- wp-admin order page: house, street, landmark and district all visible and editable by staff.
- The donor information block in the mail to our team, the donor's own mail and the order-received page: one helper builds the full address, each part once, in the order house, street, landmark, city, district, state, PIN. Change all that show it in the same way.
- Export file in daan-order-tools: add columns "Landmark" and "District" right after "City"; Address 1 and Address 2 are already there.
- WordPress personal data export and erase: include landmark and district, like PAN.
- NOT in Telegram, not in the monthly report CSV, not in Google Analytics, not in logs, not in any URL.
- REST API: the two new meta fields admin-only, like PAN.

D. PRIVACY POLICY
Section 1 "Information We Collect": check whether it names the postal address. If not, add to the donor details list "full postal address (house, street, landmark, city, district, state and PIN code)", with that page's updated date. Terms stay untouched; report if they contradict.

DO NOT TOUCH: prices, causes, PAN rule, payment step, donor mail texts and greetings, page titles and SEO, kaffarah logic.

E. CHECK LIVE (375 and 1366, Google Analytics blocked, cache purged)
1. /donate/ : empty form, each required field missing in turn, wrong PIN for the state, Hindi letters in the address, landmark empty. Then one test order with the name "Daan Foundation" (counts as a test, D-095a).
2. Checkout: the same with one ration kit; one test order.
3. Open /kaffarah/, ration kit, community kitchen and sponsor-a-family: say which form each button leads to, and that the new fields are there.
4. Both test orders: all parts in wp-admin, team mail, donor mail, order-received page and export. Then set both to Cancelled (do not delete) and say whether any Telegram message went out.
5. One old order opens without errors. PHP error log: no new lines.
6. Guard script: update it if it checks the form fields.
- Desk: RULES.md and QUICK-CHECK.md for the new labels, heading and messages.

REPORT in simple Roman Hinglish, max 20 lines: which fields are live on which form; what was tested and the result; where the address shows; what was not possible; test order numbers (no donor data); rollback line; "Desk: score X/10, checklist Y"; commit ID. Set D-119 in docs/fiqh/decisions.md to LIVE, log it, commit by explicit path, push to backup main.
