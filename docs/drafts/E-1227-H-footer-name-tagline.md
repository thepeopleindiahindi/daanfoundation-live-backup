# E-1227-H: footer name and tagline, two equal lines (owner, 27 Dec 2026)
Copy everything below into the execution window.

---
**Task E-1227-H.** Small change in the footer brand block, all pages. Sample: `reports/footer-name-tagline-sample.jpg`. I have seen the sample; when all checks pass, make it live without asking again. If a check fails, stop and tell me.

**Now:** "Daan Foundation", below it "INDIA", then a gap, then the smaller tagline.
**New, two lines of the same width:**
1. "Daan Foundation India" on one line (same white, bold, 20px)
2. "Daan — insaan se insaan tak" directly below it (same orange #FDBA74, weight 600)

**How**
- `footer.php`: h3 = "Daan Foundation India"; remove the separate India span. Footer only. Keep the logo alt text, schema, header, title and meta as "Daan Foundation".
- CSS for `.site-footer .footer-brand` only: h3 and `.daan-tagline` `white-space:nowrap`; tagline 16.5px, margin 0 0 20px; `.footer-logo-wrap` margin-bottom 4px. The tagline has an inline style from `daan_tagline_footer_html()` (inc/d087.php): change it there, not with !important. Do not touch the tagline in the header, thank-you page, 404 or mails.
- Measured with Open Sans on a copy of the live page: name 227.8px, tagline 228.2px at 16.5px. Measure again on the real page; the difference must be 2px or less. If not, change only the tagline size.
- Pull the latest code first: the footer was changed today (1006161, social icons).

**Checks:** 320, 360, 375, 768, 1024, 1366, 1920 on home, /contact/ and one article: both lines unbroken and equal, no overflow, the social icons and the rest of the footer unchanged, JS errors 0. Pictures at 375 and 1366.
Backup, one-command rollback, lint, cache purge, live md5 = repo, log.md, commit by path, push to backup main.
Desk check: QUICK-CHECK + button-colour-layout; give the score.
---
