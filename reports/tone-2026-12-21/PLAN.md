# Wording plan: donation tone, no buy/sell words, less "packed in Amroha" (owner, 2026-12-21)
Status: DRAFT. Theme and mail texts below are NOT live. Needs the owner's yes, then deploy (backup, lint, md5, cache clear, check).

## Rules
1. A donor gives; nobody buys. "₹X buys" -> "₹X gives / provides". Real shopping (a family buying dal, "we do not buy clothes") stays.
2. Do not say where a kit or blanket is packed. Say "packed with care by our team". Do not write "across India delivery" either: no page may claim places we have not worked in.
3. Amroha stays where it is a fact the visitor or Google needs: footer, Contact, About (Where We Work), registration (Tehsil Amroha), Terms, the Community Kitchen's location, Iftar place, articles about Amroha, honest photo captions/alt.
4. Tone: soft, kind, respectful, concrete. Invite ("you can"), do not push. No guilt, no false urgency, no "every rupee", no promise we cannot prove. Focus keyword stays at the start; prices stay from settings.

## A. inc/seo-p2.php: first paragraph (lead)
| Page | New text |
|---|---|
| /product/ration-kit-donation/ | Donate ration kit online and help a family in need cook at home with dignity. Your gift of {kit} provides one complete ration kit of {n} essential items ({weight}), packed with care and handed to the family as their own. Choose how many kits you would like to give, and pay safely by Indian UPI. We will email you a receipt. |
| /ration-kit-distribution-india/ | Ration kit donation is a simple, kind way to stand beside a family in need. With {kit}, you give one family a complete kit of {n} essential items ({weight}), such as aata, chawal, dal, oil, cheeni and spices. Our team packs it with care and hands it over with respect, all year. You can give by Indian UPI, and we will email you a receipt. |
| /community-kitchen/ | Our community kitchen in Amroha, Uttar Pradesh, India, welcomes 100–120 people in need to a hot, freshly cooked meal every day outside Ramadan, and has done so since 2020. With {meal}, you can give one person a full meal, served with respect. Choose how many meals you would like to give, by Indian UPI. |
| /winter-appeal/ | Blanket donation for poor people can make a cold night gentler. {blanket} gives one warm blanket to a person in need, and {lihaf} gives a thick cotton lihaf for the harshest cold. Our team hands them over with care and respect. You can give by Indian UPI, and we will email you a receipt. |
| /product/blanket-daan/ | Donate blanket online and share a little warmth this winter. Your gift of {blanket} provides one warm blanket to a person facing cold nights, given with care by our team. Blanket Daan is open from {season}. You can give by Indian UPI, and we will email you a receipt. |
| /product/lihaf-daan/ | Lihaf daan is a warm gift for a family facing cold winter nights. Your gift of {lihaf} provides one thick cotton lihaf (quilt), about 3 kg including cover, made locally in Amroha. Each family receives at most 2 lihaf. It is open from {season}. You can give by Indian UPI, and we will email you a receipt. |

## B. inc/seo-p2.php: boxes, steps, FAQ, meta
| Now | New |
|---|---|
| Packed at our head office in Amroha(, with the full list on this page). | Packed with care by our team(, with the full list on this page). |
| Step "Packed in Amroha: Your kit is packed at our head office in Amroha with all {n} items" | "Packed with care: Our team packs your kit with all {n} items" |
| "It is packed in Amroha and given to a family in need." | "It is packed with care and given to a family in need." |
| Step "Packed or made in Amroha" | "Prepared with care: Our team gets your blanket or lihaf ready for distribution." |
| Blanket: "Packed in Amroha…" (box, step, 2 FAQ) | "Packed with care by our team…" ; FAQ sentence "We pack the blankets in Amroha…" removed |
| Lihaf step "Made and packed in Amroha" | "Made and packed with care" ("made locally in Amroha" stays once in the lead, box and FAQ) |
| FAQ "How much does a donation blanket cost?", "How much does one blanket / lihaf / meal cost?" | "How much is one blanket / lihaf / meal?" |
| Meta ration: "…, packed in Amroha, India." | Donate ration kit online: one complete kit of 18 essential items, given with care to a family in need. Pay by Indian UPI, get a receipt by email. |
| Meta hub | Ration kit donation for poor families in India: a complete kit of 18 essential items, given with care and respect. Pay by Indian UPI, get a receipt. |
| Meta blanket | Donate blanket online: a warm blanket for a person in need this winter, given with care by our team. Pay by Indian UPI and get a receipt by email. |
| Meta winter | Blanket donation for poor people this winter: a warm blanket or a thick cotton lihaf, given with care. Pay by Indian UPI, get a receipt by email. |

## C. Other theme files
| File | Now | New |
|---|---|---|
| front-page.php, home slide | 18 essential items for a family · Amroha, Uttar Pradesh · Since 2020 | 18 essential items, given with care to a family in need · Since 2020 |
| front-page.php, home campaign | For many families in Amroha, putting food on the table… | For many families, putting food on the table every day is a struggle. Your ration kit brings them 18 essential items (18+ kg)… handed over by our team with respect. |
| front-page.php, inc/seo-fixes.php, template-parts/donation-sidebar.php, line under "Make a Donation" | Every contribution makes a difference | Your kindness, big or small, helps someone today |
| page-donate.php | Your generosity transforms lives. Give by UPI… | Thank you for thinking of someone in need. You can give by UPI from within India, and every confirmed donation gets a receipt by email. |
| page-donate.php, wait message | Creating your donation order... | Preparing your donation... |
| page-about.php | we pack complete ration kits … at our head office in Amroha and give them | our team packs complete ration kits of 18 essential items and gives them |
| page-about.php | One meal costs {meal} | {meal} gives one person a meal |
| inc/d046.php, rules + twitter text | Kits are packed in Amroha and given… ; 18 essentials packed in Amroha, UP | Kits are packed with care and given… ; 18 essentials, given with care |
| inc/seo-2027.php (hub "Where", steps) | kits are packed at our head office in Amroha, Uttar Pradesh, and given to families in need | kits are given to families in need in India, according to need |
| inc/entity.php (llms.txt) | per kit, packed in Amroha | per kit |

Not yet drafted: the cart page name ("Cart", a WooCommerce page) -> suggest "Your Donation" (URL stays).

## D. Donor mails (plugin daan-order-tools, donor-updates.php)
"packed in Amroha" / "packed at our Amroha head office" -> "packed with care" (ration, blanket, lihaf: 4 lines).

## E. Articles (REST)
- DONE live 2026-12-21: buy wording in 9 posts (7901, 7897, 7796, 7763, 7762, 7619, 7615, 7432, 6967).
- LEFT: post 7763, FAQ 1 (post meta daan_faq, not reachable by REST; needs wp-cli): "clear updates on what your money buys" -> "clear updates on what your donation provides".
- Next, after yes: "packed in Amroha" in 7619 (whole step 3, table, bullet, meta) and one line each in blanket-donation-for-poor, lihaf-for-poor-family, winter-quilt-donation, anniversary-donation, donate-in-memory-of-loved-one, republic-day-donation.
- Unchanged: articles whose subject is Amroha (winter-ration-kits-amroha, inside-amroha-community-kitchen, hunger-in-up). URLs never change.
- New articles: validator in d:/SEO Claude/News Daan SEO now blocks both patterns.

## F. SEO risk
Focus keywords do not contain Amroha on these pages, so rankings should not depend on the packing line. The location stays in footer, About, Contact and schema. Check Search Console after 28 days.
