# E-1227-M: Sponsor a Family, visible on the website (27 Dec 2026)
Copy everything in the box into the execution window.

```
Task E-1227-M (full version; it replaces any earlier E-1227-M text). Sponsor a Family: make it visible on the website, correct one old article fact, 3 Hindi titles.
I (owner) say yes to everything below. When all checks pass, make it live without asking again. If a check fails, stop and tell me. Do the steps in this order. Do not touch the Terms. If a step is already done, check it and go on.

1. FIRST correct the old article /monthly-ration-sponsorship/ (post 7897). It says twice that one fixed family is not possible. Facts only; title, slug, meta and keyword stay.
- Section "Will my kit go to the same family each time?": replace "No. When you sponsor a family ration kit, it is not linked to one fixed family. We do not have that option." with "With a single ration kit, no: it goes to a family whose need we have checked. If you want to help the same home every month, choose Sponsor a Family for 3, 6 or 12 months." Link "Sponsor a Family" to /product/sponsor-a-family/. Keep the sentences after it.
- Replace "We also do not share family names or photos of children to keep donors interested." with "We never publish family names or photos of children. Only the 1 year donor of a home gets its contact details, and only when the family has agreed in writing."
- FAQ "Will my kits always go to the same family?" (visible text and FAQ schema): "Single kits, no: each one goes to a family whose need has been checked. With Sponsor a Family, the same home gets a kit every month for 3, 6 or 12 months."
- Search the site for other lines that say one fixed family is not possible (ration kit product FAQ, ration FAQ article, ration pages). Correct the same fact the same way and list them.

2. HOME PAGE: new section "Sponsor a Family", directly below "Choose a Cause" and above "Why Trust Us". Sample (laptop left, phone right): reports/home-family-sample.jpg. Same look as the sample:
- Background #FFF7ED, heading and texts centred like the other home sections.
- Heading (h2): "Sponsor a Family". Line below: "One ration kit every month, to the same home."
- Three white cards: "3 months", "6 months", "1 year". Each has the price on the right, a row of 12 small boxes (3, 6 or 12 filled in #C2410C, the rest grey, aria-hidden), and "3 ration kits, one every month" (6, 12). Laptop: three in a row. Phone: one below the other.
- Prices come from the plan prices in inc/family-plan.php (kit price setting), never typed by hand.
- The whole card is a link to /product/sponsor-a-family/?plan=3 (6, 12). Make the product page read "plan" and select that plan; only 3, 6 and 12 are accepted, anything else shows 3 months. Canonical stays /product/sponsor-a-family/.
- Text below the cards: "You give once, by UPI. We email you after each kit. Give for 1 year and, when the family agrees, you can call and visit them."
- Button: "Sponsor a Family", same style as the other home buttons, 16px or more space above it.
- No photo, no counter, no "100 homes" number here.

3. MENU, laptop and phone, "Ways to Give": in the group "Give by Kit or Meal", second place after "Donate Ration Kit": "Sponsor a Family", small text "3, 6 or 12 months". The orange featured box stays Ration Kit.

4. FOOTER, group "Give": "Sponsor a Family" directly after "Give a Ration Kit".

5. OTHER PAGES:
- /product/ration-kit-donation/ (below the buy box) and /ration-kit-distribution-india/ (below the first section): "Want to help the same home every month? Sponsor a family for 3, 6 or 12 months." with the link on "Sponsor a family".
- /appeals/: under the Ration Kits block, a second link "Sponsor a Family" next to the existing one.
- /donate/: one line under the cause choice when Ration Kit is chosen: "Same home every month? Sponsor a family", with the link. The form itself does not change.

6. THREE HINDI TITLES live, exactly as in docs/drafts/HINDI-TITLES-3-PAGES.md (posts 7764, 7786, 7766). Only the Rank Math title; old values are saved there. Record it as SEO Phase 2b with the date; measure after 14 days.

7. RECORD in docs/fiqh/decisions.md under D-109: if a family leaves, the remaining kits go to another family in need, and the donor is told (confirmed by the owner with this order). Also record where the product is linked.

CHECKS:
- Home at 320, 360, 375, 414, 768, 1024, 1366, 1920: cards equal, no overflow, nothing cut, layout shift not worse; the other home sections, title, meta and schema unchanged.
- Each card opens the product page with the right plan and price selected; go up to checkout for each plan, place no order.
- Menu opens at 1024 and 1366 and on the phone; nothing wraps. Footer in order at 375 and 1366.
- All changed pages at 375 and 1366; all links 200; FAQ schema valid; new titles in the page source; other titles and metas unchanged; JS errors 0.
- "rollback family" must now also hide the home section, menu, footer and page links, so no dead link stays. Test off -> on.
Pictures of the home section, open menu and footer at 375 and 1366.
Backup, lint, cache purge, live md5 = repo, log.md, commit by path, push to backup main.
Desk check: QUICK-CHECK + donation-page + button-colour-layout; give the score.
```
