# E-1226-L: site-wide English | हिंदी translator (owner, 25 Dec, D-099)

Owner: put one translator on the whole website that can show it in English or Hindi.
Thinking window note to owner: no SEO value (Google does not index client-side translation), but no harm if done this way.

## Build
1. Header (desktop + mobile menu): a small switch "English | हिंदी". English = default (the real page). Remember the choice (cookie/localStorage).
2. Engine: Google Website Translate element, loaded ONLY after the visitor clicks "हिंदी" (lazy load). No script, no request to Google for anyone who does not click. Remove Google's top banner/tooltip styling so the site look stays (orange, D-093f/D-093i).
3. Never translate (class="notranslate" / translate="no"): Qur'an, hadith and fatwa quotes and their references; the brand "Daan Foundation" and tagline; prices (₹), numbers, dates; product/cause names in buttons where a bad translation breaks meaning (check); all form inputs, the UPI ID/QR block, checkout and /donate/ fields; the header logo; Arabic text. Terms like "kaffarah", "qasam", "fidya", "sadaqah", "zakat", "iftar" stay as they are.
4. SEO: no new URLs, no hreflang, no change to title/meta/canonical/schema; the translated view is client-side only.
5. Privacy: one line in the Privacy Policy: "If you choose हिंदी, the page text is sent to Google Translate to show it in Hindi." (owner named the Privacy Policy for this line).
6. Checks: PageSpeed before/after for a visitor who does NOT click (must stay the same); test हिंदी on home, /kaffarah/, a product, /donate/ (form still works, payment step untranslated), an article; 375 and 1366; no JS errors; guard unchanged (1).

## Rules
Build behind a preview switch; screenshots English vs हिंदी; live only after the owner's "haan" in the execution window. Backup, Desk QUICK-CHECK (switch label, privacy line), log + commit + push.
