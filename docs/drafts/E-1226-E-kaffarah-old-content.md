# E-1226-E: bring ALL old kaffarah content in line with today's rules (owner, 25 Dec, D-093n)

**Owner order:** everything on the site that relates to kaffarah (old articles, pages, products, FAQ schema, SEO title/meta overrides) must follow today's rules (D-093 to D-093m). This is an explicit D-082 exception, covering kaffarah only. Do not change anything else in those pages. The Qur'an and fatwa wording is never changed.

**Today's rules, the source of truth:**
- 1 kaffarah = 10 people in need × 2 full meals = 20 meals (non-veg biryani), ₹120 a meal, ₹2,400.
- Both meals go to the same person. They may be given together (tamlik) or at two times.
- Each person is fed "two times, each time until full" (Deoband 28891/45668). Never write "morning and evening" or "two separate times".
- The meals are separate from the Community Kitchen. They are given on Sunday, through /kaffarah/ only.
- Only the qasam (oath) kaffarah is taken. Roza (fast) kaffarah and fidya are NOT taken.
- No kaffarah for a deceased person (D-093j). No "will/wasiyyat" advice. No "write their name" or "order notes" field (D-093d).
- Every "pay or give kaffarah" mention links to /kaffarah/ (D-093k).

**Before you start:** take a backup (the posts' content and meta, plus these theme files). After: lint 8.2/8.3, check md5, purge the cache, run the guard, log, push. Desk QUICK-CHECK, and send the owner a before/after table for every changed sentence.

## A. Published posts and pages (post content)
| ID / URL | Old (problem) | Change to |
|---|---|---|
| 6946 /kaffara-for-broken-oath-qasam/ | 4× "two full meals at two separate times of the day (such as morning and evening)" | "two full meals each, feeding them two times until they are full (both meals may be given together)". Keep the Deoband/Qur'an references. |
| 6946 | "Our Iftar and Community Kitchen donations are not Kaffara or Fidyah." | "Our Community Kitchen and Iftar meals are not kaffarah. To give a kaffarah for a broken oath, see <a href="/kaffarah/">Pay kaffarah in India</a>." |
| 6978 /kaffara-missed-ramadan-fast/ | "Daan Foundation ab Kaffara aur Fidyah ki donation nahi leta, kyunki hamara kitchen din me ek hi waqt ka khana deta hai." | "Daan Foundation roze ke kaffare aur fidya ki donation nahi leta. Qasam (oath) ka kaffarah hum alag se dete hain: <a href="/kaffarah/">yahan dekhiye</a>." |
| 6768, 6767 (fidyah/zakat guides) | "not Fidyah or Kaffara" lines | Leave the wording. Only add "(for an oath kaffarah see /kaffarah/)" if a sentence says we take no kaffarah at all. |
| 7998 /when-to-pay-kaffarah/ (live) | lines 22 and 49 of draft 20: write kaffarah in your will (wasiyyat), paid from the estate | Replace with: "Give your kaffarah in your lifetime, as soon as you can. Daan Foundation does not take a kaffarah on behalf of a person who has died." Remove the "write in your will" FAQ/bullet. Also update the Rank Math meta: "...and wills" becomes "...and why to give it in your lifetime". |
| 7980 /pay-kaffarah-online-india/ (live) | FAQ: "for a parent who asked you to. Write their name when you pay." | "Yes, if they asked you to or gave permission; make the intention for them." |
| Draft 18 /pay-kaffarah-on-behalf-of-someone/ | "Write their name" (×2), "the order notes whose kaffarah it is", and the FAQ "son pay his late father's kaffarah… heirs may give it as a kindness" | Remove the name/notes lines and use "make the intention for them". The late-father FAQ becomes: "Daan Foundation does not take a kaffarah on behalf of a person who has died." Publish 18 only after this fix. |
| Product 6812 | post_title "Fidyah & Kaffarah"; content "Donation for Fidyah & Kaffarah."; Rank Math title "Fidyah & Kaffarah \| Daan Foundation" | Title "Kaffarah (Qasam)"; content "Kaffarah (Qasam): 10 people in need × 2 full meals = 20 meals, ₹2,400. How it works: /kaffarah/"; Rank Math title "Kaffarah (Qasam) Donation, ₹2,400 \| Daan Foundation". Keep the URL /product/fidyah-kaffarah/. Check whether any code matches on the name "Fidyah & Kaffarah" (snippets.php, donation-stepper, order-tools) and update it so nothing breaks. |

## B. Theme code that overrides old pages (inc/)
- **seo-fixes.php ~196:** the Rank Math description override for 6946 ("…two separate times of the day, not 60") becomes "Kaffara for a broken oath: feed 10 poor people two full meals each (both may be given together). The rule explained simply, with Deoband references."
- **seo-fixes.php ~664:** the 'page:kaffarah' override (old meta "rules for a broken fast…"). Make sure it is dead or removed, so the new E-1226-B meta stays.
- **seo-fixes.php ~748–749:** the FAQPage schema for 6946. Change "two separate times (morning and evening)" to the new rule.
- **content-fixes.php ~117–121:** the FAQ schema (English map) for the 3 posts. Hinglish and English answers say "we track it and deliver to 10 people" or "we deliver it to **60 people**". Rewrite these answers: "Yes: through Daan Foundation's kaffarah page you can pay ₹2,400 for one oath kaffarah; 10 people in need receive 2 full meals each on Sunday. We do not take the kaffarah of a broken fast." Do the same for the Hinglish source lines in seo-fixes.php.
- **page-content.php ~484, 492, 523, 525** (the /fidya/ page, 6789, which is live): "two separate times of the day (such as morning and evening)" and "No. Each person must be fed two full meals at two separate times" become the new rule. "Kya ek waqt ka khana kaffara ke liye kaafi hai?" gets the answer: "Nahi. Har insaan ko do baar pet bhar khana chahiye; dono khane ek saath bhi diye ja sakte hain." Leave the 'Roza todne ka kaffara' (60 days) line unchanged: it is the correct rule for fasts.
- **fk-page.php** (used by /fidya/ or the old FK page): "two separate times (morning and evening)" and "because our kitchen… we are no longer accepting Fidya [and Kaffarah]" become: "For a broken oath, see /kaffarah/ (10 people × 2 full meals, ₹2,400). We do not accept fidya or the kaffarah of a broken fast." Check where it renders first; if it only renders on the 301'd page, note that and fix it anyway.

## C. Leave as they are
- Product 5922 and page 5849: they 301 to /kaffarah/ and are not visible.
- Internal cause keys used for old orders and the MIS ("Fidyah & Kaffarah" in snippets and order-tools): keep them so old orders still map. Only visible labels change.
- Kitchen articles that say "₹600 feeds 10 people" (for example 6544): these are not about kaffarah. Do not add kaffarah words to the main site (D-048/D-093).

## D. Final check (show the result)
Run a live scan of every published post, page and product, plus the rendered FAQ schema and meta, for these phrases:
- "two separate times", "morning and evening", "subah aur shaam"
- "60 logon", "deliver to 60"
- "Fidyah & Kaffarah" (visible text)
- "wasiyyat", "will (", "on behalf of a person who has died"
- "nahi leta" + kaffar

Expect **0**, except "Roza todne ka kaffara: 60 days", which is correct. The guard alert count must not rise.
