# E-1226-S (25 Dec 2026, execution): links + schema. LIVE

## A. Information page -> donation page (new sentence with one link)
| Page (post ID) | Link text | Goes to |
|---|---|---|
| /what-is-a-community-kitchen-and-how-does-it-work-in-india/ (6530) | give a hot meal online in India | /product/community-kitchen/ |
| /communal-kitchen-vs-community-kitchen/ (7614) | give a hot meal online | /product/community-kitchen/ |
| /community-kitchen-meaning-in-hindi/ (7616) | एक गरम खाना ऑनलाइन दान | /product/community-kitchen/ |
| /ration-kit-for-poor-family/ (7527) | donate a ration kit online | /product/ration-kit-donation/ |
| /ration-kit-for-needy-families/ (7845) | give a ration kit online | /product/ration-kit-donation/ |
| /ration-kit-for-widows/ (7841) | give a ration kit online | /product/ration-kit-donation/ |
| /ration-kit-for-elderly/ (7846) | donate a ration kit online | /product/ration-kit-donation/ |
| /ration-kit-for-disabled/ (7948) | give a ration kit online | /product/ration-kit-donation/ |
| /ration-kit-drive/ (7902) | ration kit donation | /product/ration-kit-donation/ |
| /how-a-ration-kit-reaches-a-family/ (7619) | donate a ration kit online | /product/ration-kit-donation/ |
| /dry-ration-kit-vs-cash-help/ (7806) | donate a dry ration kit online | /product/ration-kit-donation/ |

Already had the link, nothing added: /ration-kit-list-price/ (3 links), /iftar-ki-dua-roza-kholne-ki-dua/ (2 links to the iftar page), /kaffara-for-broken-oath-qasam/ (2 links to /kaffarah/).

## B. Older page -> the 6 new articles
| From (post ID) | Link text | Goes to |
|---|---|---|
| /company-ration-drive/ (7898) | food drive in India | /food-drive-india/ |
| /iftar-donation-tips/ (7901) | iftar gift ideas | /iftar-gift-ideas/ |
| /ration-kit-for-elderly/ (7846) | ration kit for disabled | /ration-kit-for-disabled/ |
| /iftar-for-elderly/ (7853) | iftar for disabled | /iftar-for-disabled/ |
| /bacha-hua-khana-kahan-dein/ (7804) | food waste in India | /food-waste-india/ |
| /iftar-for-labourers/ (7637) | village iftar | /village-iftar/ |

## C. Schema (inc/p8.php)
- Organization + NGO type, areaServed India, sameAs Facebook + Instagram: were already live, not changed. NGO Darpan not added: no public link to our own profile page is on record.
- DonateAction: new on /product/community-kitchen/, /product/ramadan-iftar/, /kaffarah/; price + INR added on all 9 pages that have it. Prices come from the settings; only the kaffarah 2,400 is fixed in code, as in inc/e1226.php. Kitchen and iftar: it goes away by itself when the product is not accepted.
- Product image added to the schema of the kitchen and iftar products (the photo already on the page): Google called them invalid without it.
- Rich Results Test, 25 Dec: kitchen, iftar, ration kit, lihaf, /kaffarah/ = all valid. /product/blanket-daan/ = 1 invalid "Merchant listing" (not from this work). Very likely the missing image, the same gap as on the kitchen; there is no real blanket photo yet (OWNER-TODO 8). /product/where-most-needed/ also has no image in its schema (not tested).

## D. Google Business Profile: what it says now
Could NOT be read. The Google account open in Chrome shows only "Qurbani Easy". Our profile does not come up on Google Search or Maps for "Daan Foundation Amroha" (OWNER-TODO 2: SUSPENDED). Nothing changed.
Text prepared for it earlier (reports/seo-ramadan-2027/owner-kit/1-google-business-profile.md), may differ from what was typed in: category Non-profit organization; service area Amroha, Uttar Pradesh; description "registered trust in Amroha ... iftar to 200-300 people ... ration kit ₹1,536".
Out of date in that text: ₹1,536 (now ₹1,586), "200-300" (now "around 300"), one-city voice (D-103), kitchen and iftar side by side (D-101a).

## Undo
Server ~/backups-daan/e1226s, PC d:\claude\daan-backups\e1226s-2026-12-25 (sha256 same): content.json.gz (posts + meta), theme.tgz.
