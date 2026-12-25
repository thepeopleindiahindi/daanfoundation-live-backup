# Deep audit 2026-12-25 (thinking window, read-only)

## 1. Orders and payment (last 60 days, test orders excluded)
- Paid (Completed) 51, cancelled 11, on-hold 6 (all 6 from late Oct).
- Nov: 40 paid / 6 cancelled = 87% paid. Dec so far: 11 paid / 5 cancelled = 69% paid.
- Unpaid in Dec: #7954, #7964 (₹1,536 ration kit, first-time donors, Google organic, mobile). These show the same-phone QR problem that D-092 fixed on 25 Dec. The others (₹30, ₹500, ₹600) left at the UPI step.
- Tracking gap: most orders have NO source or device saved (WooCommerce order attribution is empty). So we cannot tell which page or keyword brings paying donors. Fix: check that order attribution is on and not stripped by the cache or the custom checkout.
- The October backlog (51 orders on-hold, 0 completed) is still open for the owner.

## 2. SEO crawl (161 sitemap URLs)
- All 200, no redirects, no noindex in the sitemap, canonicals OK, no duplicate or empty titles or meta, no over-long titles or meta.
- Thin (<600 words): /contact/, /where-we-work/, /water/, /product/fidyah-kaffarah/, /zakat-calculator/.
- 0 internal links pointing to them (orphans): 14 URLs. Many are closed-cause pages (zakat, sadaqah, fidya, etc.: hidden by D-048, so expected). Real gaps:
  - /kaffara-for-broken-oath-qasam/ (6946): our best kaffarah article (position 5, 4.6k impressions) has 0 internal links pointing to it.
  - /our-work/empowering-livelihoods/, /our-work/supporting-women/, /water/, /sood-ka-paisa-kahan-de-bank-interest-ration-kit/: 0 internal links.
  - Product 6812: 0 normal links (only the donate box form).
- Kaffarah web: 6946 → /kaffarah/ works. But /kaffarah/ does not link to 6946 or to any kaffarah article (no hub block). /kaffarah-terms/ is correctly kept out of the sitemap (noindex).

## 3. The 20 kaffarah articles
- All 20 are DRAFTS, so they cannot be indexed yet. Asking Google to index a draft URL returns 404.
- Each article links to /kaffarah/, /kaffarah-terms/ and 3–4 sister articles: a good web once live.
- Risk: if only 10 are published, those 10 link to unpublished sisters, which gives broken links (404). Links to unpublished drafts must show as plain text until the target goes live.
- The 10 with no Mufti flag: 1, 2, 3, 6, 8, 13, 14, 15, 16, 20. Articles 1, 2, 14, 15 and 20 still need the Saturday-payment line.

## 4. Google Search Console
- Could not open it: the Chrome account signed in does not have access to the daanfoundation.in property. The owner should open it with the account that owns the property (probably the Foundation Gmail), or add the signed-in account as a user.
- Not checked: which requested URLs are indexed, clicks/impressions trend, Core Web Vitals.

## 5. Recommended next prompt (E-1226-A)
1. A hub block on /kaffarah/: "Read more about kaffarah", listing published kaffarah-articles plus 6946, automatically.
2. A filter: an internal link to an unpublished post shows as plain text until it is published.
3. Fix the order attribution tracking.
4. 2–3 internal links to the orphan pages that are still running (livelihoods, women, water, sood), from related pages. New content only (D-082); the owner must name any old pages.
5. After the owner's decision, publish batch 1 (10 articles), then give the URL list for GSC.
