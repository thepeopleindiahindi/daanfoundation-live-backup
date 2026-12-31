E-1231-B: receipt records with their own number and a printable PDF (owner order, 31 Dec 2026, D-120)

GOAL
For the trust's financial records: every donation whose payment we ACCEPT gets one receipt record with its own receipt number, full donor address and order details, printable as PDF, two receipts on one A4 sheet. No accepted payment = no record. Live code first: compare live and repo before editing.

WHAT IS THERE NOW (checked 31 Dec)
- "Payment received" (Telegram, team mail or wp-admin) sets the order to Completed. That is the moment of acceptance.
- Donors have a web receipt (/?receipt=ID&key=..., inc/snippets.php). It prints the order number as "Donation / Receipt No".
- The full address is live since E-1231-A (plugins/daan-order-tools/address.php). There is no PDF library on the server.
- Accepted since 1 April 2026: 78 orders (Completed, no test order, no refund), total Rs 1,09,422, first accepted 3 April, last 30 December 2026. 71 have no house/street, 8 no mobile, and none has a UTR or transaction ID.

0. BACKUP
Changed files and a database dump: server ~/backups-daan/e1231b/ and PC d:\claude\daan-backups\e1231b-2026-12-31\. rollback.sh switches the feature off but NEVER deletes the receipt table. No donor data in git.

A. RECORD AND NUMBER (new file plugins/daan-order-tools/receipts.php, own table {prefix}daan_receipts)
1. When an order becomes Completed, by any route, create its record. On hold, "Payment NOT received", cancelled and failed: nothing is created. Test orders (daan_is_test_order) never get a record or a number.
2. Start: 1 April 2026 (India time). First the accepted donations of this financial year get their records, see section G: 1 to 78. The next accepted donation is 79. Orders accepted before 1 April 2026 get no number.
3. Financial year = 1 April to 31 March, India time, by the date the payment was accepted. The number starts again at 1 with the first payment accepted on or after 1 April; the year is worked out from the date, no cron. Shown as "2026-27/1", "2026-27/2" and, from April, "2027-28/1".
4. One order = one number for ever. Unique keys on (year, number) and on order_id, and a lock, so that two approvals at the same second cannot take the same number or leave a gap. Completed twice = same record.
5. The record is a frozen copy made at acceptance: receipt number, order number, the three times in point 8, name, mobile, email, full address (all parts), PAN if given, cause, quantity, amount, payment method, UTR/transaction ID. Later edits to the order do not change it silently.
6. If an accepted payment is later refunded or cancelled: keep the record and number, mark it CANCELLED with the date, print that word on the PDF, never reuse the number. If it is completed again, the same record becomes valid again.
7. A fault here must never block the acceptance or the donor's mail. A daily check creates a missing record and tells the team mail (order number only).
8. Date AND time, India time, everywhere (record, PDF, list, CSV), e.g. "31 Dec 2026, 4:35 PM", so that a receipt can be matched with the bank statement: (a) "Donation made" = when the order was created, (b) "Payment details sent" = when the donor sent the UTR, only if that time is stored, (c) "Payment accepted" = when our team accepted it. Do not call any of them the bank's time: the site does not know it. If the UTR is missing at acceptance, still make the record and mark the row "UTR missing"; staff can add the UTR later on the order page, and "Update donor details" copies it too.

B. THE PDF
- Use mPDF (official package, through Composer, fixed version), because names and addresses can be in Hindi or Urdu. The owner allows this download by pasting this prompt. Only the fonts that are needed. Check the licence and that its folder cannot be opened from the web. If it does not work on this hosting, build the same layout as a print page and report it.
- A4 portrait. One receipt fills exactly one half of the sheet (210 x 148.5 mm). A single receipt stands in the UPPER half, the lower half stays empty. Several receipts: two on each sheet, upper and lower, with a thin dashed cutting line between them. A receipt never runs over its half: a long address wraps, and the text gets a little smaller if needed.
- Content: logo, "Daan Foundation", the registration line from daan_org_line(), our PAN and address from the existing settings; title "Donation Receipt"; Receipt No.; Donation No.; the dates with times from A8; Received from (name); full address; mobile; email; donor PAN only if given; cause and quantity; amount in figures and in words (Indian system: lakh, crore); payment method and UTR; the declaration and the computer-generated line below (no signature line, no "Authorised Signatory"); the existing 80G line and "General Donation" line exactly as on the web receipt.
- Declaration (owner), above the footer: "Declaration: Daan Foundation hereby declares that it has received the donation stated above from the donor named above." Under it: "This is a computer-generated receipt and does not require a signature." A CANCELLED receipt does not carry the declaration; it says instead: "This receipt has been cancelled and is not valid."
- Clear in black and white too. English labels. No blank labels when something is missing.
- PDFs are made on demand from the frozen record and sent straight to the browser. Never store them in a public folder.

C. WHERE STAFF FIND IT
- wp-admin, WooCommerce > "Receipts": newest first; receipt no., donation date and time, accepted date and time, order no., name, amount, UTR, cause, status. Filter by financial year, month and valid/cancelled; search by name, order no., receipt no., UTR or amount.
- Per row "PDF". For ticked rows or the whole filter "Print PDF (2 per sheet)", in receipt number order, at most 200 receipts in one file. "Download register (CSV)" for the accountant, all fields, safe against spreadsheet formulas.
- On the order page: a small box with the receipt number and a PDF button.
- Older orders can lack the full address: print what is there (city, state, PIN), never guess, and mark such rows "Address incomplete". After staff complete it on the order page, "Update donor details" copies name, address, contact and PAN into the record and logs who and when. Number, dates, times and amount can never be edited, and records cannot be deleted.
- Access only for users who may manage WooCommerce, with a nonce on every action. No public link, no caching, noindex. No receipt data in Telegram, Google Analytics, logs or REST. The PDF file name holds the receipt number only.

D. THE DONOR'S WEB RECEIPT
Two different receipt numbers for one donation would be wrong. If a record exists, the page shows "Receipt No. 2026-27/1" and "Donation No. <order>". Older donations keep their page, but the row label becomes "Donation No.". Nothing else on that page, in the donor mails or in the access rules changes.

E. PRIVACY
WordPress personal data export includes the receipt record. The eraser keeps it and says that financial records are retained (Privacy Policy section 6 already says so). Check that this fits the text; do not change Terms or Privacy Policy.

DO NOT TOUCH: approval buttons, statuses, donor mail texts and greetings, prices, causes, kaffarah logic, monthly report. Never put a donor's kaffarah note in the record.

F. CHECK (do not use up real numbers: test on a separate test table, then remove it; run section G on the live table only after all tests pass)
1. Approve by all three routes; reject; cancel; completed twice; two approvals at the same time; refunded, then completed again; a test order gets nothing.
2. Dates: 31 March 23:59 and 1 April 00:01 India time give 2026-27/last and 2027-28/1. The times on the PDF equal those on the order, in India time.
3. PDFs with 1, 2, 3 and 50 receipts; very long address; Hindi and Urdu name and address; no PAN; no UTR; cancelled. Turn the pages into images and look at them: right half, nothing cut off, letters joined correctly.
4. Amount in words: 60, 1586, 19032, 100000, 1000000.
5. A logged-out visitor and a customer cannot open the list, a PDF or the CSV. The donor's web receipt works for one old and one new order.
6. No new lines in the PHP error log.
7. After the next real accepted donation: check that it got the next free number, 2026-27/79 if section G gave 78 (report the number only).
- Desk: RULES.md and QUICK-CHECK.md for the receipt text.

G. RECORDS FOR THE DONATIONS ALREADY ACCEPTED (after F has passed)
1. Take only orders that are Completed now, were accepted (date paid) on or after 1 April 2026 00:00 India time, are not test orders and are not fully refunded. Nothing on hold, cancelled, failed or "Payment NOT received".
2. Dry run first: count and total. Expected 78 and Rs 1,09,422. If more donations were accepted since 31 Dec, they simply follow in order (79, 80 ...) and the next new one takes the number after them. Any other difference: stop and report.
3. Number them by the time the payment was accepted, oldest first: 2026-27/1, 2, 3 ... without a gap. Hold the lock, so that a payment accepted in the meantime comes after them. Running it twice must change nothing.
4. These records carry the real donation and acceptance times of the order. The register (CSV) also has a column "Record made on" with today's date, so that nobody takes them for receipts written on the old dates.
5. NO mail, Telegram message, status change or order edit goes out because of this step.
6. Make one PDF with all of them, two per sheet (78 = 39 sheets), and the register CSV. Copy both to the PC: D:\claude\daan-receipts\2026-27\ (outside git), then delete them from the server.
7. Check: number of records = highest number = number of orders; total equals the dry run; 5 receipts compared field by field with their orders; look at every page of the PDF as an image.

REPORT in simple Roman Hinglish, max 25 lines: how many old receipts were made, their numbers and total, the path of the print PDF and register; the next number; how many lack address, mobile or UTR; what is live; where staff click; what was tested and the result; path of one sample PDF with invented data on the PC, for the owner to print; what was not possible; rollback line; "Desk: score X/10, checklist Y"; commit ID. Set D-120 in docs/fiqh/decisions.md to LIVE, log it, commit by explicit path, push to backup main.
