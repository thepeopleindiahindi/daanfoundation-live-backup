# E-1226-J: ration kit ₹1,586, oil 2 L, 20 kg, weight ±2% (owner, 25 Dec, D-097)

Owner order:
1. Ration kit price ₹1,536 -> **₹1,586**.
2. Refined oil: **2 pouches (sachets), 2 litres** in all. Total kit weight becomes **20 kg**.
3. Terms: "the weight may vary by up to 10%" -> **2%**, plus: "We make every effort to make sure the weight is never less."

Found (read-only):
- Price comes from ONE setting `daan_kit_price` (daan-order-tools, default 1536) used by home, header menu, product, /donate/, terms, meta texts, entity/llms. The WooCommerce product price of the ration kit product (/product/ration-kit-donation/) must match too.
- Kit list comes from `daan_kit_items_text()`; the weight is summed in `daan_kit_groups()` (inc/donation-stepper.php ~223), but only kg/g count. "L" makes it "N+ kg".
- Hard-coded text: inc/d046.php ~286 ("about 18 kg", "up to 10%"); inc/d074.php ~18 ("up to 10%"); policy page 28 "28-ration-kit-distribution-policy" (check its text for 10% / 18 kg).

## Do
1. Set `daan_kit_price` = 1586 and the Woo ration-kit product price = 1586 (regular price; no sale price). Change the code defaults 1536 -> 1586 too (fallbacks).
2. Kit list: the oil line = "Refined Oil — 2 L (2 pouches of 1 L)". Make the weight sum count L as kg for oil (1 L ≈ 1 kg is not exact; better: add a weight in the line, e.g. "2 L (about 2 kg)") so the page shows **20 kg**. If the list total is not 20 kg after this, STOP and show the owner the list with quantities.
3. Text: d046 ~286 "about 18 kg" -> "about 20 kg" (or from the computed weight); "may vary by up to 10%" -> "may vary by up to 2%. We make every effort to make sure the weight is never less." Same in d074 ~18 and in the policy page 28 (owner named it). Keep the rest of the sentence.
4. Orders already placed keep their old price (no change to old orders, MIS history).
5. OWNER 25 Dec (D-082 lifted for this, D-097a): ALSO update every published article/page/product (all SEO articles included) that states the old ration-kit facts: "₹1,536"/"1536" for the kit, "18 kg" (or the old weight) for the kit, the oil quantity (1 L / 1 pouch) and "10%" weight variation -> ₹1,586, 20 kg, 2 L (2 pouches), "up to 2%. We make every effort to make sure the weight is never less." Includes post body, FAQ schema, Rank Math title/description ONLY where they contain one of these numbers (change only the number/fact, nothing else in the title/meta). Do not touch: old order data, the 1536 in image file names (hero-r27-1536.webp etc.), other prices, Qur'an/hadith/fatwa words. Give a before/after table (ID, URL, field, old -> new) and a final scan: 0 old kit facts left.
6. Desk QUICK-CHECK (real numbers, no 80G, India-only). Backup first; cache clear; plain URL checks: home, header menu, /product/ration-kit-donation/, /donate/?cause=ration..., /ration-kit-distribution-india/, terms + policy 28; checkout test 1 kit = ₹1,586.00 (empty the cart / test order auto-trash). Guard unchanged (1). Log + commit + push.
