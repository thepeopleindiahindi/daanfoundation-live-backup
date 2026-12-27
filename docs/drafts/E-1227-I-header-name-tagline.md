# E-1227-I: header name and tagline, two equal lines, laptop + mobile (owner, 27 Dec 2026)
Copy everything below into the execution window.

---
**Task E-1227-I.** Small change in the header brand block, all pages, all screen sizes. Sample (before / after): `reports/header-name-tagline-sample.jpg`. When all checks pass, make it live without asking again. If a check fails, stop and tell me. The footer (E-1227-H) is live and already equal on phones: do not touch it.

**Now:** "Daan Foundation" is narrower than the tagline. At 1024-1100 the name breaks into two lines and runs into the "Appeals" menu. At 320 the tagline touches the Donate button.
**New:** "Daan Foundation India" on one line, "Daan — insaan se insaan tak" directly below it, both the same width, same colours and weights as today.

**How**
- `header.php`: `.site-logo-title` = "Daan Foundation India". Keep the logo file, logo alt, schema, title and meta unchanged.
- CSS (tested on a copy of the live home; put it where it loads after the current `.sz` header rules, no !important; check whether sizes.css has a minified copy to update too):

```css
.sz .site-header .site-logo-title,.sz .site-header .site-logo-tagline{white-space:nowrap}
.sz .site-header .site-logo{flex-shrink:0}
.sz .site-header .site-logo-title{font-size:17.8px;letter-spacing:-.025em}
@media(max-width:1279px){.sz .site-header .site-logo-title{font-size:15.25px}.sz .site-header .site-logo-tagline{font-size:12px}}
@media(min-width:1024px) and (max-width:1279px){.sz .site-header .site-logo img.site-logo-wordmark{height:40px}.sz .site-header .desktop-nav{gap:0}.sz .site-header .desktop-nav .nav-link{padding-left:8px;padding-right:8px}.sz .site-header .donate-btn{padding-left:16px;padding-right:16px}}
@media(max-width:479px){.sz .site-header .header-inner{height:auto;min-height:64px;padding-top:4px;padding-bottom:4px}.sz .site-header .site-logo{flex-direction:column;flex-wrap:nowrap;align-items:flex-start;justify-content:center;row-gap:2px}.sz .site-header .site-logo-text{display:block;line-height:1.2}.sz .site-header .site-logo img.site-logo-wordmark{height:22px}}
@media(max-width:359px){.sz .site-header .donate-btn{padding-left:6px;padding-right:6px}}
```
- The old rule `375-400px title 13px` in sizes.css must no longer win; remove it if it does.
- On phones the logo stands on top and the two lines below it.

**Measured on the copy (name / tagline):** up to 1279: 165.7 / 166px. From 1280: 193.3 / 193.7px. Header height: phones 65-66px, 480-1023 72px, from 1024 88px.

**Checks:** 320, 360, 375, 414, 430, 479, 480, 768, 1024, 1100, 1279, 1280, 1366, 1920 on home, /contact/, one product page and one article:
- both lines unbroken, difference 2px or less
- brand block does not touch the Donate button (at least 4px at 320, 20px from 360) or the menu (at least 24px from 1024)
- no sideways scroll; Donate button and menu icon at least 44px high
- the drop-down menus (1024, 1366) and the phone menu open in the right place; the sticky header does not cover headings after an anchor click
- layout shift (CLS) not worse, JS errors 0
Pictures at 375, 1024 and 1366.
Backup, one-command rollback ("rollback header"), lint, cache purge, live md5 = repo, log.md, commit by path, push to backup main.
Desk check: QUICK-CHECK + button-colour-layout; give the score.
---
