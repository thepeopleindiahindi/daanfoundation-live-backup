# E-1227-B: sizing review (preview ready, switch OFF)

Measured on 26 December 2026 in Chrome at 375, 360, 1366 and 1920, on 22 pages. "abhi" = live site, "naya" = preview. Only sizes change: no colour, font family, text or order. Code: `inc/sizes.php` + `assets/css/sizes.css`, option `daan_sizes` (no/yes). Screenshots (PC only): `reports/e1227b-preview/`.

## Same on every page
| Cheez | Standard | Abhi | Naya | Nateeja |
|---|---|---|---|---|
| Header Donate button, mobile | 44+ | 93x25, 11px text | 99x44, 14px | FIX, theek |
| Menu / search / social icon | 44x44 | 40x40 | 44x44 | FIX, theek |
| Laptop menu links | 44, 8px gap | 37, 4px gap | 44, 8px gap | FIX, theek |
| Footer links, mobile | 44 | 19-21 | 44 | FIX, theek |
| Footer links, laptop (mouse) | 24+ | 19-21 | 27, 8px gap | FIX, 44 se kam (apvaad) |
| Page width | 1140-1280 | 1280; home row aur Terms alag | 1280 sab jagah | FIX, theek |
| Side space | 16-20 / 24-32 | 12-16 / 16-32 | 16 (360 par header 12) / 32 | FIX, theek |
| Section space | 40-56 / 64-96 | home 64/96, inner 32/48 | home 48/80, inner 40/64 | FIX, theek |
| Bottom bar, mobile | 56-64 | 67 | 64 + 1px border | FIX, theek |
| Sideways scroll at 360-1920 | 0 | 0 | 0 | OK |
| Field text | 16 | 16 | 16 | OK |
| Home hero lihaf photo | no stretch | stretched | own shape | FIX, theek |

## Exceptions left on purpose ("apvaad" in the tables)
- Tagline under the logo: 12px on mobile (owner's E-1222-B). On a 360px phone the name beside the logo is also 12px, as on live. This is the only reason for "apvaad" in the smallest-text row on mobile.
- Small tap areas counted on laptop are the 17 footer links (27px + 8px gap, mouse use) plus "On this page" rows (36px). "Home" in the breadcrumb is 40px wide but 44 tall. The two home slider dots look 14px but have a 44px tall tap area.
- Line length above 80: numbered step rows, where the count includes the number column; the text itself is at most 660-740px wide. Character counts are estimates.
- Order notes box on checkout is 88px (textarea). Three link cards on /about/ are 73px (cards, not buttons).

## Per page

### /

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | – | 28 | – | 48 | OK |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–30 | 22–26 | 20–36 | 22–36 | FIX, theek |
| H3 | 18–22 | 20–24 | 20–22 | 20–24 | 20–22 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 41 | 2 | 44 | 19 | apvaad |
| Button unchai | 44–52 | 24.8–59 | 44–52 | 41–59 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 50–55 | 48 | 50–55 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 69 | 69 | OK |

### /donate/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 36 | 40 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20 | 22 | 20 | 22 | FIX, theek |
| H3 | 18–22 | – | – | – | – | OK |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 29 | 1 | 33 | 18 | apvaad |
| Button unchai | 44–52 | 24.8–63 | 44–52 | 41–63 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 50–59 | 48 | 50–59 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 78 | 78 | OK |

### /appeals/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 36 | 40 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 17 | 18 | 17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 36 | 1 | 40 | 18 | apvaad |
| Button unchai | 44–52 | 24.8–56 | 44–52 | 41–56 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 50 | 48 | 50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 87 | 79 | OK |

### /terms-conditions/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 18–24 | 22–24 | 18–28 | 30 | FIX, theek |
| H3 | 18–22 | 18 | 18 | 20 | 20 | OK |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 16 | 16 | apvaad |
| Chhote tap-hisse | 0 | 73 | 0 | 56 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–48 | 44–48 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 50 | 48 | 50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 84 | 84 | OK |

### /product/ramadan-iftar/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 32 | 0 | 39 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–48 | 44–48 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 49 | 49 | 110 | 92 | apvaad |

### /product/where-most-needed/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 30 | 0 | 34 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–48 | 44–48 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 50 | 48 | 50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 49 | 49 | 110 | 82 | FIX, theek |

### /winter-appeal/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 17 | 18 | 17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 28 | 0 | 32 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–55 | 44–52 | 41–55 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 43 | 43 | 102 | 83 | FIX, theek |

### /about/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 36 | 40 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 17–18 | 18 | 17–20 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 44 | 1 | 48 | 32 | apvaad |
| Button unchai | 44–52 | 24.8–56 | 44–52 | 41–56 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 97 | 82 | FIX, theek |

### /how-to-check-an-ngo-before-you-donate/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 16–18 | 18 | 16–20 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 33 | 2 | 37 | 19 | apvaad |
| Button unchai | 44–52 | 24.8–55 | 44–52 | 41–55 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 38 | 38 | 89 | 82 | FIX, theek |

### /checkout/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 24 | 32 | 28 | 40 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | – | – | – | – | OK |
| H3 | 18–22 | 20 | 20 | 20 | 20 | OK |
| Sabse chhota text | 14+ | 10.0 | 12.0 | 10.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 30 | 0 | 33 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–52 | 44–52 | 32.1–52 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 71 | 71 | OK |

### /product/fidyah-kaffarah/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | – | – | – | – | OK |
| H3 | 18–22 | – | – | – | – | OK |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 28 | 0 | 32 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–59 | 44–52 | 41–59 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 36 | 36 | 83 | 82 | OK |

### /kaffarah/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 34 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | – | – | – | – | OK |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 30 | 0 | 48 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–59 | 44–52 | 41–59 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 88 | 82 | OK |

### /our-work/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 17 | 18 | 17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 35 | 0 | 39 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–55 | 44–52 | 41–55 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 42 | 42 | 43 | 44 | OK |

### /product/ration-kit-donation/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 29 | 0 | 33 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–49.5 | 44–49.5 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 49 | 49 | 110 | 93 | apvaad |

### /product/lihaf-daan/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 15.0 | 16 | apvaad |
| Chhote tap-hisse | 0 | 29 | 0 | 34 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–49.5 | 44–49.5 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 98 | 83 | FIX, theek |

### /donate/?cause=kaffarah&qty=1

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 36 | 40 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20 | 22 | 20 | 22 | FIX, theek |
| H3 | 18–22 | – | – | – | – | OK |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 15.0 | 16 | apvaad |
| Chhote tap-hisse | 0 | 29 | 1 | 33 | 18 | apvaad |
| Button unchai | 44–52 | 24.8–59 | 44–52 | 41–59 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 0 | 0 | 0 | 0 | OK |

### /community-kitchen/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 17 | 18 | 17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 28 | 0 | 32 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–55 | 44–52 | 41–55 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 43 | 43 | 103 | 96 | apvaad |

### /our-work/impact/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 17 | 18 | 17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 45 | 1 | 49 | 28 | apvaad |
| Button unchai | 44–52 | 24.8–55 | 44–52 | 41–55 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 42 | 42 | 94 | 82 | FIX, theek |

### /product/community-kitchen/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 29 | 0 | 33 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–48 | 44–48 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 98 | 83 | FIX, theek |

### /product/blanket-daan/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 24 | 24 | 28 | 30 | OK |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 15.0 | 16 | apvaad |
| Chhote tap-hisse | 0 | 29 | 0 | 34 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–49.5 | 44–49.5 | 41–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 40 | 40 | 98 | 83 | FIX, theek |

### /ration-kit-distribution-india/

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 36 | 32 | 48 | 48 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 20–24 | 22–24 | 20–28 | 22–30 | FIX, theek |
| H3 | 18–22 | 16–17 | 18 | 16–17 | 18 | FIX, theek |
| Sabse chhota text | 14+ | 11.2 | 12.0 | 14.0 | 14.0 | apvaad |
| Chhote tap-hisse | 0 | 34 | 2 | 38 | 19 | apvaad |
| Button unchai | 44–52 | 24.8–55 | 44–52 | 41–67 | 44–52 | FIX, theek |
| Field unchai | 44–48 | 48–50 | 48 | 48–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 49 | 49 | 110 | 93 | apvaad |

### Thank-you (order received)

| Cheez | Standard 375 / 1366 | 375 abhi | 375 naya | 1366 abhi | 1366 naya | Nateeja |
|---|---|---|---|---|---|---|
| H1 | 28–34 / 40–48 | 16 | 32 | 16 | 40 | FIX, theek |
| H2 (page) | 22–26 / 30–36 (form 22) | 40 | 26 | 60 | 30 | FIX, theek |
| H3 | 18–22 | – | – | – | – | OK |
| Sabse chhota text | 14+ | 10.0 | 12.0 | 10.0 | 16 | apvaad |
| Chhote tap-hisse | 0 | 30 | 0 | 34 | 17 | apvaad |
| Button unchai | 44–52 | 24.8–48 | 44–48 | 35.8–50 | 44–48 | FIX, theek |
| Field unchai | 44–48 | 40–50 | 48 | 40–50 | 48 | FIX, theek |
| Line (akshar) | laptop 60–80 | 0 | 0 | 0 | 0 | OK |