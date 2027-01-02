# KAFFARAH RETURN (project file)
Status: **OPEN** since 2026-12-30. Owner opens it by saying "kaffarah return". Read this file first, then report in Hinglish: where we stand, what waits, next step. Keep it updated until the owner closes the project. Decision: D-114. No donor names, e-mails or phones in this folder (git); order numbers only.

## Aim
Tell every donor of the old one-meal "Fidyah & Kaffarah" head, once, that a kaffarah for a broken oath needs two full meals for 10 people. Whoever asks gets a refund against a payment receipt (check date + amount in the bank first).

## Fixed rules (owner)
1. One donor = ONE mail, ever. All the donor's orders are listed in it (date: amount). Never a second mail, never disturb again.
2. A batch goes only when the owner says so for that batch ("batch 1 ko mail kar do"). One mail a minute, each separate.
3. Payment is checked only when someone asks for a refund. We accept their screenshot, then match it with the bank.
4. A kaffarah for 60 people is outside this project: no mail. Any other order found to be one is taken out too.
5. Donor text in simple English (exception by the owner, 2026-12-31: the question for the scholar is given in English and in Roman Hindi); orders are deleted only after the owner has seen the list and said haan.

## Stages
| Stage | Donors | Orders | Rs | Status |
|---|---|---|---|---|
| Phase 1 (paid + execution mail) | 20 | 23 | 25,601 | SENT 2026-12-30, 16:09-16:30, 20/20 |
| Batch 1 (4 Mar 2025 - 19 Jul 2026) | 23 | 35 | 1,06,340 | SENT 2026-12-31, 13:11-13:35, 23/23 |
| Batch 2 | 25 | 31 | 63,810 | SENT 2027-01-01, 18:59-19:25, 25/25 |
| Batch 3 | 25 | 40 | 82,520 | SENT 2027-01-02, 12:15-12:41, 25/25 |
| Batch 4 (to 29 Oct 2026) | 11 | 14 | 12,950 | READY, not sent |

Batches run by the donor's first order, oldest first. The 16 Completed donors who got no execution mail are inside them.
Left out, 60-people kaffarah (owner, 2026-12-30: a different rule, never in this mailing): 6727, 6755, 6756.
Left out: 6 on-hold orders of a phase 1 donor (7004, 7005, 7006, 7052, 7068, 7090); 7074 and 7097 (same phone as #7131, already mailed).
Joined, different e-mails but one donor: 6928+6930+7036+7088; 7100+7101+7102 (same phone); 7113+7114 (nearly same name and address, 3 minutes apart).

## Send a batch (only after the owner's haan)
1. Read column "Paisa aaya?" in Purane-Kaffarah-Orders-154.xlsx: "Nahi" orders go in KF_SKIP. Ask what is open below for that batch.
2. Dry run on the server (from the site root): `KF_DIR=~/backups-daan/kaffarah-return KF_B=1 KF_SKIP=... wp eval-file ~/backups-daan/kaffarah-return/send.php` (KF_I=n KF_SHOW=1 prints one text).
3. `KF_SKIP=... nohup setsid bash ~/backups-daan/kaffarah-return/run.sh 1 > /dev/null 2>&1 < /dev/null &` Result: batch-1.log (ALLDONE / STOPPED). The code skips an address already mailed; a lock stops a second run.
4. Update the table above, the Excel, log.md; commit + push.
Text: mail-batches.php (paid donors: "we received your donation"; others: "if you made the payment"). Changed files must be copied to the server folder again.

## Private files (never in git)
D:\claude\daan-backups\kaffarah-list-2026-12-30\ : Kaffarah-Return-Batches.xlsx (4 batches), Charan-1-List.xlsx (phase 1 replies), Purane-Kaffarah-Orders-154.xlsx (owner marks who paid).

## Open
- 6677, 6735: asked for two meals; need their own mail. 6505: note says fidya.
- 7065 (Where Most Needed, on hold): cancel or not?
- 7288 (phase 1): the address looks mistyped, so probably not delivered; the same donor (same phone) got the mail on 7304.
- Replies and bounces: daanfoundationindia@gmail.com and WhatsApp. None recorded yet.

## Refunds and replies
| Orders | Group | Asked | Refund Rs | Status |
|---|---|---|---|---|
| 6940 + 6941 | Batch 2 | 2027-01-01, with 2 receipts | 590 | PAID by the owner 2027-01-01; donor confirmed receipt. CLOSED, write nothing more |

Total refunded: Rs 590 (1 donor, 2 orders).

## Close the project when
All batches are sent, every reply is answered, every refund is paid and noted, and the owner says "close".

## Next step
Batch 4 (last, 11 donors), only on the owner's word. The owner counts phase 1 as the first group, so "4th group" = Batch 3 and "5th" = Batch 4. First ask for replies, refund requests and bounces so far (see the table "Refunds and replies").
