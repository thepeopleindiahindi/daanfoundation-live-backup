# E-1227-D: from local to India-level voice, whole site (owner, 27 Dec 2026, D-103 + D-082b)
Run after E-1227-B and E-1227-C. Copy everything below into the execution window.

---
**Task E-1227-D.** The site still reads like a one-city site. Scan of 27 Dec: "Amroha" 354 times in the text of 174 pages (reports/national-level-scan-2026-12-27.md). Bring it to the D-103 rule. First make a list (page, old sentence, new sentence), show me a summary and 15 samples, and wait for my "haan". Then backup, change in one batch, verify.

**A. Registration line (129 times, 115 pages).** In page/article text: "Reg. No. 149/11-20/302 (Tehsil Amroha)" -> "Reg. No. 149/11-20/302". Keep "(Tehsil Amroha)" only in: footer, Terms, Kaffarah Terms, About, Press, Privacy, schema identifier. Also find "Registered Trust, Amroha, Uttar Pradesh | Reg. No." -> "Registered Trust, India | Reg. No.".
**B. Trust line (21).** "registered/charitable trust in/based in Amroha" -> "registered trust in India".
**C. Kitchen, kits, other sentences (about 180).** "our Amroha kitchen" / "Community Kitchen in Amroha" -> "our Community Kitchen"; "families in Amroha" -> "families in need in India", only when the sentence stays true. Keep Amroha ONCE on a page only where the reader needs the place: where the kitchen is, where iftar is handed out, visiting or volunteering, contact. FAQ questions that ask the place stay. Every sentence must stay true: never say or suggest that the kitchen or iftar runs in other cities. No new places, states or numbers, and no "we are a national NGO" claim.
**D. /donate/ and checkout UPI line:** "NGO Darpan UP/2024/0462835 · Amroha" -> "NGO Darpan UP/2024/0462835".
**E. Schema (inc/entity.php):** alternateName: remove "Daan Foundation Amroha". DAAN_ENTITY_DISAMBIG "based in Amroha, Uttar Pradesh, India" -> "in India". Keep PostalAddress and areaServed India. inc/d043.php:121 old home label: change only if it is really shown anywhere.
**F. Home meta description only (my OK for this one, SEO Phase 3a; save the old value):**
new: "Daan karein Daan Foundation ke saath: India ke zaroorat-mand parivaron ko ration kit, aur Community Kitchen se roz 100–120 logon ko khana. Indian UPI, receipt email par."
Home title and focus keyword stay.
**G. Do NOT touch:** any other title, H1, slug, meta, focus keyword (SEO Phase 3 on 10 Jan and Phase 5 on 24 Jan); the 4 SEO Phase 2 product pages (ration kit, community kitchen, blanket, lihaf) until the 10 Jan check; Terms text; address; Qur'an/hadith/fatwa words; people's quoted words; the owner's approved line on /where-we-work/; URLs.
**H. Report separately, do not change:** sentences that claim something without proof (example: /zakat-distribution-drive-2027/ says donors from other states "regularly contribute").

Checks: all pages 200; count of "Amroha" before and after per page; no broken grammar (read every changed sentence, Hindi/Hinglish too); schema valid; FAQ schema text = visible text; no "Last updated" change except what the code does by itself; kaffarah 48/48. Rollback: one command, in docs/drafts/. Cache purge, log.md, commit by path, push to backup main.
Desk check: checklist for text, score /10 in the report.
---
