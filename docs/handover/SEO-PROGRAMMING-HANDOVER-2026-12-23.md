# HANDOVER: Daan SEO programming window (latest, 2026-12-23)

Paste this whole file into a new Claude window. Part A is the Daan Foundation project as it stands today.
Part B is the universal method: the same way of working, for SEO on any WordPress site.
Secrets are NOT in this file. Credentials live only in `config.json` (or `D:/claude/daan/.env`); never print them.

---

# PART A: Daan Foundation (daanfoundation.in): current state

## A1. Where things are
| What | Path |
|---|---|
| Work folder | `d:/SEO Claude/News Daan SEO/` |
| Rules for Claude (read first, every time) | `CLAUDE.md` in the work folder |
| Script (publish, validate, verify, memory) | `daan_autopublisher.py` (`SEO_MEMORY`, `D074_RULES`, validator) |
| Article files | `articles/NNN-<slug>.json` |
| Progress | `state.json` (script updates it), `SEO-LOG.md` (script only, never hand-edit) |
| Rule files | `seo-secular-2026-12-10/` (All in One 1.1, Update 1.2, 1.3, Phase 4), plan `article-plan-100 v1.1.md` |
| SEO reference | `SEO-KNOWLEDGE-BASE.md` (follow its Bhaag 7 lessons) |
| Keyword map (one keyword = one URL) | `D:/claude/daan/reports/seo-competitor-plan-2026-12-14/KEYWORD-MAP.md` (git-ignored) |
| Decisions of the owner | `D:/claude/daan/docs/fiqh/decisions.md` (D-074 ... D-087) |
| Psychology Desk | `D:/claude/daan/psychology-desk/` (RULES.md, QUICK-CHECK.md, checklists/seo-article.md, reviews/ + INDEX.md) |
| Daily log (owner rule) | `D:/claude/daan/log.md`, commit and push to remote `backup` main after EVERY task |
| Backups before editing live posts | `backups/<date or task>/<id>.json` |
| Helper scripts | `d074_check.py` (live check + guard rules), `p1222_check.py ID OLD NEW [--apply]` (one exact change on an owner-named post) |

Git: repo `D:/claude/daan`, push only `git push backup main`. Never push to `origin` (dead). Commit files by explicit path.

## A2. Commands (always `PYTHONIOENCODING=utf-8`)
```
python daan_autopublisher.py --next            # what is next (REPAIR #N first)
python daan_autopublisher.py --dupcheck "kw"   # reads ALL posts/pages
python daan_autopublisher.py --validate N      # rules check of articles/NNN JSON
python daan_autopublisher.py --publish N       # refuses if pre-score < 9.0
python daan_autopublisher.py --verify N        # ~30 live checks, "SEO SCORE X/10"
python daan_autopublisher.py --update N        # ONLY when the owner names that post
```
- Note: `--next` points to the first pending number in the plan; use the plan order (`grep "^NN\." "seo-secular-2026-12-10/article-plan-100 v1.1.md"`).
- Score: after publish usually 8.7 (sitemap missing) -> 9.3 after the sitemap fix -> 10 with the owner's featured photo.

## A3. Trigger and steps (one article per "go ahead")
1. `--next`. If it says REPAIR #N: fix that first (usually only the sitemap).
2. Read the plan title. Check `--dupcheck` + KEYWORD-MAP. Clash with a live keyword = STOP, tell the owner.
3. Facts missing or the title implies something we do not do = STOP and ask (examples: #24, #44 orphan programme is only planned, #45 clashes with /donate-on-birthday/).
4. Write `articles/NNN-<slug>.json` (keys below). `--validate` until OK, check pre-score 9.3.
5. Desk: checklist seo-article + review file `psychology-desk/reviews/<date>-article-NN-<slug>.md` + one line in reviews/INDEX.md.
6. `--publish N`.
7. Sitemap fix in Chrome (A6), then `--verify N` -> 9.3.
8. Live check: HTTP 200 (fresh and normal URL), JSON-LD valid, guard text rules 0 (use the guard function of `d074_check.py`).
9. Append to `D:/claude/daan/log.md`, commit (log + review + INDEX), `git push backup main`.
10. Reply (short Hinglish, Roman script): live URL first -> #N and title -> score X/10 and "N/12 kaam pure" -> what is in it -> [--] gaps and what makes 10/10 -> "Score sirf on-page aur technical hai; ranking Google tay karta hai" -> "Desk: score X/10, checklist seo-article" -> Search Console URL in a code block -> next article.

JSON keys: `seo_title` (50-60, keyword, no price), `slug`, `meta_description` (140-155, keyword, no price), `focus_keyword`, `secondary_keywords` (every one in the text), `search_intent` (informational / donate-now / compare), `excerpt`, `article_markdown` (800-1,200 words, H2/H3, a table or list, keyword in first 100 words + one H2, money-page link in first 100 words, >= 4 internal links, "How Daan Foundation helps", button, trust lines WITHOUT the label "Trust box"), `faq` (4-6, 1-2 Hinglish, no price), `image_alt_texts` (keyword first, describe the real scene), `self_check`.

Links by type (group of 5 = iftar, iftar, ration, ration, kitchen):
- iftar -> /ramadan/ + /ration-kit-distribution-india/, button /donate/ ("Sponsor an Iftar kit")
- ration -> ration hub + /community-kitchen/, button ration hub ("Donate a Ration Kit")
- kitchen -> /community-kitchen/ + ration hub, button /community-kitchen/ ("Sponsor a meal")
- always one trust page: /our-work/why-transparency/ or /how-to-check-an-ngo-before-you-donate/; plus one real related article (HTTP 200). Internal links only.

## A4. Rules that win over everything (newest first)
- **D-082 (strongest):** never change old articles, titles, meta, keywords, slugs. New rules are for new articles only. Change an old post only when the owner names it; a wrong fact in an old post = tell the owner in one line.
- **D-083 Psychology Desk:** before every new article; a broken RULE = no publish; score < 7 = fix first.
- **D-087 tagline:** never in SEO title, meta or article text.
- **D-085:** no Pan-India claim; Community Kitchen is only Amroha.
- **D-078:** ration kit price = complete kit (18 items, about 18 kg) incl. packing, transport and running costs such as the website (Terms 28.4). Write "including transport"; never "website costs" next to the price; never "only kit and transport" or "website costs come from elsewhere". Item swap = "one of equivalent value or weight".
- **D-074:** meal = "a full meal, about two plates of food" (never "each person gets a full plate"; "Veg Biryani (full plate)" in the iftar kit is fine). Iftar kit "meant for a fasting person"; "We cannot confirm the fast of every person, and we do not turn anyone away." No "every rupee reaches/tracked", no "reached a fasting family", no "customer". Validator `D074_RULES` blocks these.
- **Tone (2026-12-21):** donation gives/provides, never "buys" (a real purchase by a family is fine). Do not say where kits are packed. Kind, polite; no urgency, guilt, "thousands/countless".
- **Secular (v1.1-1.3):** no Zakat/Sadaqah/Fidya/Kaffarah/Fitrana, hadith, Qur'an, sawab, reward, "general charity"; no 80G, CSR, tax, NRI. No festival articles (Ramadan Iftar is allowed until ~9 Mar 2027). No medical, health, legal or fiqh advice. No other NGO names or outside links.
- Prices only via shortcodes: [daan_kit_price] [daan_meal_price] [daan_iftar_kit_price] [daan_lihaf_price] [daan_blanket_price]. Never in title, meta or FAQ.
- Photos: real, WebP, no faces of recipients or children; alt = what the photo really shows.

## A5. Fixed facts (only these; never invent)
- Daan Foundation, registered trust, Reg. No. 149/11-20/302 (Tehsil Amroha), NGO Darpan UP/2024/0462835, since 2020. Indian UPI only. Every donor gets a receipt and update mail.
- Community Kitchen, Amroha: 100-120 people every day OUTSIDE Ramadan, freshly cooked, served in the evening; closed in Ramadan (iftar instead).
- Iftar kit: Veg Biryani (full plate), 2 dates, 1 banana or seasonal fruit, 1 egg, 1 soft drink (else an extra egg). Handed out after Asr at the Amroha kitchen; 200-300 iftars a day in Ramadan; now and then stalls in other places, sometimes in villages (owner 2026-12-22); no promise of a place or day; no sehri. Donations before Ramadan kept for Ramadan 2027 (~Feb 2027).
- Ration kit: 18 items (Aata 5 kg, Chawal 5 kg, Cheeni 1 kg, Patti 250 g, Haldi/Lal Mirch/Dhaniya 100 g each, Namak 1 kg, Refined Oil 3 pouch, Surf 500 g, Kala Chana 500 g, Arhar/Moong/Masoor/Urad/Chana Dal 200 g each, Aaloo 3 kg, Garam Masala 100 g), ~18 kg. Updates: Packed -> Scheduled -> Delivered. Same kit for every family.
- Families come through references, volunteers and applications; verified before a kit is given (owner 2026-12-21). Ration in disasters: when needed, no specific claim.
- No monthly auto-pay (the Monthly button only records "monthly"); no option to give to the same family each month.
- Volunteering: email daanfoundationindia@gmail.com; written permission needed before collecting money in our name.
- Orphan and marriage programmes: planned, not running. Health: starting soon. Water/education/livelihood: not our work.
- Blanket ₹300, lihaf ₹450 (live pages), but write prices only with shortcodes.

## A6. Rank Math sitemap fix (after every publish)
The API refresh does not work. In Chrome (Claude extension connected, owner logged in; NEVER click "Log In" or type a password):
1. `tabs_context_mcp(createIfEmpty)` -> new tab id.
2. Open `https://daanfoundation.in/wp-admin/admin.php?page=rank-math-options-sitemap`, wait, find "Save Changes", screenshot.
3. Click the "Images in Sitemaps" toggle twice (about x=614, y=471 at 1280 width), zoom to confirm it is ON (blue), click Save Changes.
4. Wait ~15 s, `--verify N`.
If the login page shows, ask the owner to log in IN THE CLAUDE TAB (tick Remember Me). If the extension is not connected, ask the owner to open Chrome and switch the extension on.

## A7. Status today (2026-12-23)
- Published: 70 posts in state (incl. #1-#23, #25-#27, #30-#43, #46, #47, #101-#120 set, #201-#205, #212-#216).
- **Waiting for the sitemap (8.7 -> 9.3): #43 /ration-kit-for-disabled/, #46 /iftar-gift-ideas/, #47 /iftar-party-alternative/.** The Chrome extension was not connected today.
- Next new article: **#48 "Why Dry Ration Protects Dignity" [dry ration donation]**, then #49 onward (pending: 48-55, 57, 59-69, 71-80, 82-100).
- Skipped by the owner: #44 (orphan families), #45 (birthday meal; clash with #202 /donate-on-birthday/).
- Manual-needed (real facts or photos from the owner first): #24 (may now be a general guide: "ration in disasters when needed"), #28 packing day, #29 distribution day, #56, #58, #70, #81.
- Owner jobs: real featured photos (no faces) for most posts since #3; Search Console "Request indexing" for each new URL.
- Open owner questions: Hinglish/Hindi for 1 in 5 of #1-100 (not decided; articles stay English).

## A8. Done on 2026-12-21/22 (do not redo)
- D-074 sentences fixed on 7432, 7436, 7847, 6967, 7525, 6910, 7895 and #15, #20, #25, #30, #35 + 6910 excerpt (backups `backups/d074-2026-12-21/`, `backups/d074b-2026-12-21/`). 7637 and 7649 must not be touched.
- #6, #8, #11, #33 corrected to owner answers (2026-12-21).
- 7853: "Strain it if swallowing is hard" removed (P-1222).

---

# PART B: Universal SEO publishing method (any WordPress site)

Use this the same way on another site. Replace the Daan facts with that site's facts.

## B1. Set-up once
1. One folder per site with: `CLAUDE.md` (owner rules), a script like `daan_autopublisher.py` (memory + validator + publish + verify), `state.json`, `articles/`, `backups/`, a plan file, a keyword map and an SEO knowledge base.
2. Credentials in `config.json` only (WordPress application password for REST, Rank Math or Yoast access). Never in chat, logs or commits.
3. Put every owner fact, banned word, price rule and decision into the script memory, so the validator enforces it, not your memory.
4. A keyword map: one focus keyword = one URL. Fill it from the live site (all posts and pages, not the REST search, which is unreliable).

## B2. For every new article
1. Check: is the keyword free (map + full duplicate scan)? Is the title true for this organisation? If not, stop and ask the owner.
2. Write to the house format (JSON): title 50-60 with keyword, meta 140-155 with keyword, 800-1,200 words, keyword in the first 100 words, in the URL, in one H2, density 0.5-2.5%, H2/H3, one table or list, short sentences (~12-20 words), FAQ 4-6, internal links (money page early, related article, trust page), clear button.
3. Only facts from the owner or the live site. No made-up numbers, stories, names, menus, programmes or promises. If a fact is missing, write a general guide and say plainly what you do not do.
4. Validate until OK; pre-score >= 9 before publishing.
5. Review it the way a careful donor or reader would: honest, kind, no pressure, clear next step (the Psychology Desk idea). Save the review.
6. Publish by REST; set SEO plugin meta (title, description, focus keyword); refresh the sitemap; verify live (HTTP 200, canonical, schema valid, meta, links, sitemap); fix until >= 9.
7. Log what was done, commit, push; report with the live URL first and an honest score ("on-page and technical only; Google decides ranking").

## B3. Editing live content
- Old content is not changed for polish or new wording. Only when the owner names the page.
- Before any change: back up the post (content, excerpt, meta) to `backups/`.
- Change only the named sentence; count the match first (exactly 1, or the expected count); keep title, slug, meta and everything else the same.
- After: new text present, old text 0 (fresh and cached URL), schema valid, the site's own text rules 0 hits.
- Never change slugs or URLs, redirect, delete or unpublish without asking.

## B4. Safety and manners
- Never type passwords or click "Log In"; the owner logs in.
- Do not send messages, publish to social or change settings beyond the task without a yes.
- Ask one clear question when a fact is missing; never guess.
- Report failures as they are (for example "sitemap waits, the extension is not connected").

## B5. Checklist before publish (short)
- [ ] Keyword free, title true
- [ ] Facts only from the owner or the live site
- [ ] No banned words, no prices outside shortcodes, no medical/legal advice
- [ ] Respectful language, no pressure or guilt
- [ ] Validator OK, pre-score >= 9
- [ ] Review saved
- [ ] After publish: sitemap, verify >= 9, HTTP 200, schema valid, rules 0 hits
- [ ] Log, commit, push, report
