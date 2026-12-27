# E-1227-G: home page, 10 improvements in one batch (owner approved the list, 27 Dec 2026)
Replaces E-1227-F (do not run F by itself). Copy everything below into the execution window.

---
**Task E-1227-G.** Improve the home page with the 10 changes below. I approved the list. Colours, photos, video, sizes (E-1227-B), prices, Impact numbers and Stories words stay as they are. Preview first, then wait for my "haan" before it goes live.
Sample: `reports/e1227g-mockup/home-1366.jpg` and `home-375.jpg` (local). The sample shows layout, not exact pixels.

**One switch.** Put all 10 behind one option, `daan_home_g` (no = today's home, exactly). Preview by a secret link that lasts 2 hours, as before. No old code or CSS is deleted.

## The 10 changes
1. **Donate box on the hero.** The existing donate box moves up. From 1024px: floating on the right of the hero, about 400px wide, vertically centred, inside the page width. Below 1024px: directly under the slider on the dark background. Same form, same functions (`selectAmount`, `clearAmounts`, `daanWidgetGo`), same causes and prices from the settings; only one copy in the page. H2 "Make a Donation"; keep "Who would you like to help today?" and the trust line. Keep the "Not sure?" note on mobile; on desktop drop it only if the box does not fit.
2. **Hero photo full width** from 1024px, with the slide text on it at the left over a dark gradient; about 600px high. Both slides, buttons, arrows and dots work as now; the box stays still while slides change. Below 1024px the slider stays as it is. White text needs 4.5:1 on both photos: strengthen the gradient on the left if needed. Hero text and box must never overlap at 1024, 1280, 1366, 1920. Also check the Ramadan slide that comes by date: its photo has text inside, so if the box or gradient covers it, use today's split layout for that slide and tell me.
3. **Choose a Cause:** three equal cards in one row from 1024px, equal height, buttons on one line. H2 and line centred. Tablet and mobile as now. The cards that change by date (kitchen/iftar) must still work.
4. **Why Trust Us** moves to right after Choose a Cause.
5. **Card 2 (registration):** cream top (#FFF7ED) with a white panel: 4px #C2410C top line, our logo, and a dl: Status: Registered Trust | Reg. No.: 149/11-20/302 | NGO Darpan ID: UP/2024/0462835. h3 "You know who you are giving to". Text "We are a registered trust, and our numbers are here for you to see. Every confirmed donation gets a receipt by email." No seal, tick badge or "verified".
6. **Card 3 (80:20):** cream top: "When you choose your own amount"; "₹80" (44px, #C2410C) + "or more of every ₹100 goes to the work itself"; ten blocks, 8 #C2410C + 2 #94A3B8, aria-hidden; "Up to ₹20 keeps the work running: website, payments, accounts and staff." h3 "Your gift goes where you said". Text "Choose a ration kit or a meal, and that is what we give. Its price already includes all costs; nothing more is taken (Terms, section 30)." Link the Terms words to section 30. This replaces `DAAN_EP_MONEY_SHORT` in this card only. Must match Terms 30.1 and 30.2; if not, stop and tell me.
   Line under the H2: "See who we are and where your gift goes." Card 1 stays. Tops 264px on desktop.
7. **Button** "Read about us": white, 2px #C2410C border, #C2410C text, 48px, same URL.
8. **Our Work in Action** moves to right after Why Trust Us. Same six photos.
9. **New small section "How Would You Like to Help?"** after the photos. Line: "Pick what suits you." Four link tiles (4 across, 2x2 below 1024px), simple line icon, h3 and one line:
   - Give every month: "A small gift each month for meals." -> /monthly-meal-donation/
   - Give your time: "Help cook, pack or serve at the Community Kitchen." -> /community-kitchen-volunteer/
   - See where we work: "Our base, our kitchen and what happens there." -> /where-we-work/
   - Ask us anything: "Call, WhatsApp or write to us." -> /contact/
   Read each target page first; if a line does not match what the page says, use the page's own words and tell me. Do not suggest auto-pay.
10. **Final order:** hero with donate box, Choose a Cause, Why Trust Us, Our Work in Action, How Would You Like to Help?, Our Impact, Stories, From Our Blog, closing band, footer. Section backgrounds must still alternate, so no two neighbours merge.

## Do not touch
Title, meta, H1 text, schema, URLs, other pages, header, footer, prices, checkout. Every link on today's home must still be there.

## Checks
- 360, 375, 768, 1024, 1280, 1366, 1920: no overflow, overlap or cut text; layout shift under 0.1; the hero photo is still the first image loaded and not heavier on mobile.
- Donate box really used at 375 and 1366: preset amount, own amount, each cause -> right page and amount. No order placed, test cart emptied. 1 kit = ₹1,586.
- Keyboard: order is logical, focus visible, slider buttons work. JS errors 0.
- Full desk review with `psychology-desk/checklists/home-section-design.md` AND `button-colour-layout.md`, scored on the real preview; review file and INDEX line. Below 7 = fix first.
- Before/after pictures of the whole home at 375 and 1366.

## Rollback (make and TEST it before going live)
- Before going live: backup of all changed theme files and the options, on the server and the PC, with sha256.
- One command that sets `daan_home_g` to no and clears the page cache. Write it as a new part in `docs/drafts/ROLLBACK-DESIGN-V2.md`, titled "rollback home".
- Test on the preview or right after going live: on -> off -> the home HTML is the same as before the task (apart from version numbers and nonces) -> on again. Report the result.
- When I write "rollback home" (or "home wapas karo"), run it at once without asking again, clear the cache, check the live home at 375 and 1366, and report. It must bring back today's home only: E-1227-B sizes, E-1227-C photos (hidden faces stay hidden) and E-1227-D text stay.

After my "haan": switch on, cache purge, live check at the plain URL, log.md, commit by path, push to backup main.
---
