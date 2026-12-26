# E-1227-A: Terms numbering, references and new numbers (LIVE 2026-12-26)

## Mapping
| Now | New | Heading |
|---|---|---|
| 40C | 39 | Ration Kits – Nature of Donation |
| 40D | 40 | When a Cause Is Not Accepting Donations |
| 40E | 41 | Lihaf Daan (Winter Relief) |
| 40E-1 | 42 | Blanket Daan (Winter Relief) |
| 40F | 43 | Donated Warm Clothes (In-kind) |
| 40G | 44 | Official Payment Channels and Fraud |
| 40H | 45 | Safeguarding of Children and Vulnerable People |
| 40I | 46 | Beneficiary Data Privacy |
| 42, 42.1, 42.2, 42.3 | 47, 47.1, 47.2, 47.3 | Donation Verification, Photography & Video Policy |
| 43, 43.1, 43.2 | 48, 48.1, 48.2 | Communication & Beneficiary Welfare Policy |
| 44 | 49 | Policy Updates |

(a), (b), (c) lines keep their letters. 1 to 38 do not change.

## References found
| Where | Now | New |
|---|---|---|
| /product/ration-kit-donation/, FAQ + FAQ schema (theme inc/seo-p2.php:108) | Terms, section 42 | Terms, section 47 |
| /product/blanket-daan/, FAQ + FAQ schema (theme inc/seo-p2.php:176) | Terms, section 40E-1 | Terms, section 42 |
| daan-order-tools.php:1265 (code comment, not visible) | Terms 40E | Terms 41 |
| /terms-conditions/ (693): post_content and Elementor copy | the headings and 5 sub-numbers above | new numbers |
| /kaffarah-terms/ | shows 693 live, so it follows by itself (20.2, 28.4, 30 stay old, D-105a) | |

Order matters: change section 42 to 47 first, then 40E-1 to 42.

Searched, none found: other pages, posts, products, Rank Math and other meta, options (including WooCommerce mail and checkout texts), upi-qr-payment, daan-alerts, rest of the theme, HTML and schema of 176 public URLs. Links that jump into the Terms use only 20.x, 23, 26, 28 and 30, so none break. Old jump addresses (#40c-... to #44-..., and short #40c to #40i, #40e-1) are kept as hidden aliases in page-legal.php. No short #42, #43, #44: those never existed and now would mean other sections.

Internal notes with old numbers (decisions.md, two desk reviews) are not rewritten; decisions.md gets one mapping line.
