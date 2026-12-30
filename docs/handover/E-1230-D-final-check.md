# E-1230-D Part 1: final check of E-1226-A to E-1230-C (30 December 2026, read-only)

Nothing was changed on the live site. "Proof" = seen on the live site or server on 30 December, not copied from the log.

| Prompt | Status | Proof seen today | Left open |
|---|---|---|---|
| E-1226-A | live | 13 kaffarah articles published, 18 hub links on /kaffarah/, no link to a draft | 7 drafts (article window); CTR recheck in January |
| E-1226-B | live | /kaffarah/ title and meta in the page source | - |
| E-1226-C | live | both old fidya-and-kaffara URLs 301 to /kaffarah/ | WP_DEBUG still on, off in Part 2 |
| E-1226-D | live | favicon tags and icons 200 | Hindi section removed later (D-093u) |
| E-1226-E | live | "two separate times" and "chicken biryani": 0 | - |
| E-1226-F | live | donate card at the top on the phone | - |
| E-1226-G | live | note on /product/ramadan-iftar/ | - |
| E-1226-H | live | "Why ₹2,400" on /kaffarah/ | - |
| E-1226-I | live | button opens /donate/?cause=kaffarah&qty=1 | - |
| E-1226-J | live | ₹1,586, 20 kg; ₹1,536, 18 kg, 10%: 0 on 177 pages | - |
| E-1226-K | live | donor pages in place | - |
| E-1226-L | **not live** | no switch or code found on any page | dropped by the owner, 30 December (E-1230-E) |
| E-1226-M | live | "outside Ramadan": 0 | - |
| E-1226-N | live | no "full month" claim; 6812 canonical to /kaffarah/ | the home line of N is no longer there (home redesigned later) |
| E-1226-O | live | Terms justified, 16 px sides at 375 | - |
| E-1226-P + R | live | new texts on the pages; parts left out on purpose are listed in E-1226-P-R-before-after.md | - |
| E-1226-Q | replaced by T | new design off, contents kept | - |
| E-1226-S | live | article links and schema present | photo for /product/blanket-daan/ (from the log, not checked again) |
| E-1226-T | live | old look, 10 home sections | - |
| E-1226-U | live | 4 titles and metas exact | measure 10 January |
| E-1226-V | live | 80:20 in the Terms | kaffarah Terms wait for the Mufti |
| E-1227-A | live | Terms 1-49, no gap, both pages | Terms 46 / 47.1 mismatch |
| E-1227-B | live | daan_sizes = yes, Donate button 44 px | - |
| E-1227-C | live | daan_photos = new, 0 broken photos | photo people 1-8, y1-y10 |
| E-1227-D | live | most new sentences found; 9 kaffarah pages, /rashan-kit-daan/ and /sponsor-iftar-fasting-person/ keep "Amroha" once by the owner's fixes | - (corrected by E-1230-E: the two "old Amroha sentences" noted here were a matching error; neither is on any page) |
| E-1227-E | live | cards equally high at 1366 | - |
| E-1227-F | replaced by G | - | - |
| E-1227-G | live | daan_home_g = yes | - |
| E-1227-H | live | footer name and tagline | - |
| E-1227-I, J | live | header at 375 and 1366, no overflow | - |
| E-1227-K | live | five paragraph groups justified, prices not | - |
| E-1227-M | live | family links on 6 pages, 3 Hindi titles, "fixed family not possible": 0 | - |
| E-1228-A | live, partly replaced | by E-1230-A and D-110b | - |
| E-1228-B | live | /whatsapp 302 to wa.me | - |
| E-1228-C | live | H1, dateModified 2026-12-28, /fidya/ link | measure 8 January |
| E-1230-A | live | English text in the live file (md5 = repo) | - |
| E-1230-B part 1 | live | English mail in the live file (md5 = repo) | part 2 moved to E-1230-D Part 2 |
| E-1230-C | live | cron daan_kf_10am, next run 31 Dec 10:00 | first real mails Saturday 2 January |

## Detailed checks
- Files: 124 of 124 theme and plugin files and 4 own mu-plugins live = repo. 177 sitemap pages: 200, no redirect.
- 9 main pages: 200, one H1, JSON-LD valid, no JS error, no sideways scroll at 375 and 1366.
- Cron: 10:00, 20:30, 21:00, 22:00 IST and the MIS (1 January 09:00) are scheduled; nothing overdue.
- 3 January batch: 3 paid orders, 4 kaffarah, 0 unpaid; no mail sent yet.
- Donor texts: no Hindi or Roman Hindi except the brand line; team alerts stay Hindi.
- Limits: recorded texts were matched automatically; those not found were sampled, not all read one by one. No order was placed. Telegram delivery was not tested.

## Problems (all closed by E-1230-E, 30 December)
1. "We could not find your payment" mail (plugins/upi-qr-payment/upi-qr-payment.php, about lines 635 and 647) says "Dear <name>," to kaffarah and iftar donors too; D-110b wants "Assalamu alaikum <name>,". Fix: daan_mail_greeting( $order ) in both places.
2. E-1226-L (translator) was never built. Fix: owner says build or drop.
3. "24/7" on /islamic-charity-ngo-zakat-iftar-india/ has no proof on record. Fix: remove it, or the owner gives the proof.
4. Two old "Amroha" sentences: wrong finding. Checked again on 30 December: /communal-kitchen-vs-community-kitchen/ has only the footer address and the registration line; the fidyah article does not have the sentence either.
