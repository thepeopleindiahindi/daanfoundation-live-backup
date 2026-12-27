# E-1227-E: home page "Why Trust Us" as three cards (owner, 27 Dec 2026)
Run after E-1227-B (sizes) and E-1227-C (photos); before or after E-1227-D. Copy everything below into the execution window.

---
**Task E-1227-E.** Redesign ONLY the "Why Trust Us" section of the home page (`template-parts/home-t.php`, section 4, `#dt-h-trust`). The v2 design had it as three boxes across; the return to the old look turned it into a plain text column. Nothing else on the home page or site changes.
Sample: `reports/e1227e-mockup/why-trust-1366.jpg` and `why-trust-375.jpg` (local). Match the layout; use the theme's own fonts, colours and button class. Preview first, then wait for my "haan".

**Layout.** Centred H2 "Why Trust Us", line below: "Three things you can check before you give." Then three equal white cards (radius 16, soft shadow, gap 24), each with a 248px visual on top, then h3 and text. One column below 768px (gap 16). At 768-1023 choose three across or one column, whichever has no cramped text. Below the cards the "About us" button to the same URL as now.
1. **Photo card.** The about-hero photo as it is live after E-1227-C, with the orange "2020 / Serving Since" badge. No head cut off, and the badge must not cover a face; adjust object-position or move the badge. h3 "We did not stop on day 15", text as now.
2. **Dark card (#0F172A).** "Registered Trust, Reg. No." 149/11-20/302 and "NGO Darpan ID" UP/2024/0462835, as real text (dl). h3 "You can check who we are". Text: "Search our Darpan ID on the government's NGO Darpan site. Every confirmed donation gets a receipt by email." First check that a search on the government site really finds this ID with our name. If it does not, or you cannot check (CAPTCHA: do not bypass it), use only: "Our registration number and NGO Darpan ID are shown here. Every confirmed donation gets a receipt by email." and tell me. No outside link.
3. **Cream card (#FFF7ED).** "An amount of your own", a bar 80% orange (#C2410C) / 20% slate (#475569), labels "At least 80% / the work itself" and "Up to 20% / running costs". h3 "Your gift goes where you said". Text: constant `DAAN_EP_MONEY_SHORT` (already approved), not a typed copy. Check that the full `DAAN_EP_MONEY` text is still on /about/ or another linked page.

**Rules.** CSS only in `design-t.css`, scoped to this section. Sizes as in E-1227-B: H2 26/36, h3 18/20, text 16, small text 14 minimum, button 44-52 high. Contrast AA. Photo: width/height set, lazy, true alt text, existing smaller sizes in srcset. Bar: aria-hidden, since the labels carry the meaning. No JS, no icon library, no animation. No Amroha, no price, no new claim or number.

**Checks.** 360, 375, 768, 1024, 1366, 1920: no overflow, no cut text, equal card heights when side by side, no layout shift. Rest of the home page HTML byte-same; other pages unchanged. Title, meta and schema unchanged. Before/after screenshots at 375 and 1366 in the report.
Backup before, one-command rollback, then cache purge, log.md, commit by path, push to backup main.
Desk check: checklist button-colour-layout, score /10 in the report.
---
