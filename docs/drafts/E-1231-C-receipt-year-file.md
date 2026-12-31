E-1231-C: one receipt file per financial year that grows by itself (owner order, 31 Dec 2026, D-120)

GOAL
The owner does not want separate files. Each financial year has ONE receipt file: 1, 2, 3, 4, 5 ... Every newly accepted donation joins it at the end by itself. On paper each receipt takes half an A4 sheet, two per sheet, as now.

WHAT IS THERE NOW (checked 31 Dec)
receipts.php and receipts-pdf.php are live with 78 records. "Print PDF" works for ticked rows or a filter, at most 200 receipts (DAAN_RC_MAX), and places receipts in the order chosen, so number 79 alone lands in the upper half only by chance.

0. BACKUP
Both files: ~/backups-daan/e1231c/ and d:\claude\daan-backups\e1231c-2026-12-31\, with rollback.sh. The receipt table is not touched.

A. THE YEAR FILE
1. At the top of WooCommerce > Receipts, a box per financial year, newest first: "Receipts 2026-27: 78 receipts, 39 sheets, last receipt 2026-27/78", with one main button "Open year file".
2. The file is built from the records at the moment of opening, so it is always complete: all receipts of that year from 1 to the latest, in number order, cancelled ones included with their mark. File name: Daan-Receipts-2026-27.pdf. No limit of 200 here.
3. On 1 April a new file (2027-28) begins with number 1 by itself, with the first accepted donation. The old year stays there unchanged and can be opened at any time.
4. Fixed place: odd numbers always in the upper half, even numbers always in the lower half. Sheet 1 = 1 and 2, sheet 39 = 77 and 78, sheet 40 = 79 and 80. While 80 does not exist, the lower half of sheet 40 is empty.
5. Under the cutting-line area or in the margin of each sheet, small: "2026-27, sheet 40". It must not touch a receipt.
6. PDF bookmarks by receipt number, so that one receipt is found quickly on the screen.

B. PRINT ONLY WHAT IS NEW
- Next to the button: "Print receipts from [ ] to [ ]", for that year. It gives exactly the same sheets as the year file, with the same fixed places. If the range starts with an even number, the sheet still carries the odd one above it, so a half-filled sheet can simply be printed again and replaced.
- Under it one line of help: "Already printed up to 78? Enter 79 as the first number."
- The PDF button of a single receipt stays (upper half). The button for ticked rows and the filter stays as it is.

C. RULES
- Numbers, records, receipt layout and texts stay exactly as they are; the owner is still looking at the layout.
- Same access rules, nonce and no-cache headers as now. The file is not stored on the server. If building becomes slow, it may be kept only in the private daan-lib folder outside the web folder, renewed whenever a record of that year changes; report it if you do this.

D. CHECK (test table for invented records, then remove it)
1. Year file with 1, 2, 78, 79 and 1,000 receipts: number order, sheet count, odd above and even below, time and memory for 1,000.
2. Add one accepted record: it appears in the file at once, at the right place. Cancel one: number and place stay, with the mark.
3. Ranges 79 to 79, 79 to 80, 80 to 82, 1 to 78; wrong input (0, letters, from larger than to, beyond the last) gives a clear message.
4. Two years: 31 March and 1 April fall into the right files.
5. The live year file 2026-27 has 39 sheets and equals the PDF already on the PC, apart from the sheet line. Look at the pages as images.
6. No access without login. No new lines in the PHP error log. The live table still has the same records as before.
7. Put the new year file into D:\claude\daan-receipts\2026-27\ as Daan-Receipts-2026-27.pdf and remove receipts-2026-27-1-to-78.pdf there, so that only one file remains.
- Desk: QUICK-CHECK.md for the new labels.

REPORT in simple Roman Hinglish, max 15 lines: what is live, where to click, how the file grows, how to print only the new ones, what was tested, path of the file on the PC, rollback line, "Desk: score X/10, checklist Y", commit ID. Update D-120, log it, commit by explicit path, push to backup main.
