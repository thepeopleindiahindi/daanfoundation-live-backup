> REPLACED by E-1227-G-home-10-improvements.md (27 Dec 2026). Do not run this one.

# E-1227-F: "Why Trust Us" cards 2 and 3, better design and text (owner, 27 Dec 2026)
Copy everything below into the execution window.

---
**Task E-1227-F.** Only the home "Why Trust Us" section (E-1227-E, `daan_why3`). Card 1 (photo) stays as it is. Match the sample `reports/e1227e-mockup/why-trust-v2-1366.jpg` and `why-trust-v2-375.jpg`. Reasons: `psychology-desk/reviews/2026-12-27-why-trust-us-cards.md`. Preview first, wait for my "haan".

**Line under the H2:** "See who we are and where your gift goes."
**Card tops:** 264px high on desktop; on mobile auto height, photo 248px. Cards 2 and 3 both #FFF7ED.

**Card 2.** On the cream, a white panel (radius 12, 4px #C2410C top line, soft shadow) with our logo (the header logo file, small, alt="" because the name is in the text), then a dl with three rows, label left, value right, thin line between:
Status: Registered Trust | Reg. No.: 149/11-20/302 | NGO Darpan ID: UP/2024/0462835
h3: "You know who you are giving to". Text: "We are a registered trust, and our numbers are here for you to see. Every confirmed donation gets a receipt by email."
No seal, emblem, tick badge or "verified" word: it must not look like a government certificate.

**Card 3.** On the cream:
- small line: "When you choose your own amount"
- "₹80" (44px, 800, #C2410C) + "or more of every ₹100 goes to the work itself" (18px, bold)
- ten equal blocks, 8 in #C2410C and 2 in #94A3B8, aria-hidden
- 14px: "Up to ₹20 keeps the work running: website, payments, accounts and staff."
h3: "Your gift goes where you said". Text: "Choose a ration kit or a meal, and that is what we give. Its price already includes all costs; nothing more is taken (Terms, section 30)."
"Terms, section 30" links to that section if the anchor exists.
This home text replaces `DAAN_EP_MONEY_SHORT` in this card only; the constant and other pages stay. The meaning must match Terms 30.1 and 30.2; if anything does not, stop and tell me.

**Button:** "Read about us", white with a 2px #C2410C border and #C2410C text, same URL, 48px high, visible focus. Donate stays the only solid button.

**Checks.** 360, 375, 768, 1024, 1366, 1920: no overflow; the Darpan ID stays on one line at 360; equal cards; no layout shift; contrast AA; rest of the home, title, meta and schema same. Before/after pictures at 375 and 1366.
Backup, one-command rollback to today's cards, cache purge after "haan", log.md, commit by path, push to backup main.
Desk: open the full review above and score the real preview against it, not only the checklist.
---
