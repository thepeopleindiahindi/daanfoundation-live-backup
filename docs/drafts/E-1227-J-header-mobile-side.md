# E-1227-J: phone header, logo beside the two lines (owner, 27 Dec 2026)
Copy everything below into the execution window.

---
**Task E-1227-J.** Phones only (up to 479px). E-1227-I is live and right on laptop: change nothing from 480px up. Sample (now / new): `reports/header-mobile-side-sample.jpg`. When all checks pass, make it live without asking again. If a check fails, stop and tell me.

**Now:** on phones the logo stands on top and the name and tagline are below it.
**New:** logo on the left; "Daan Foundation India" and the tagline beside it, two lines of equal width.

**How**
- CSS only. The full logo with its small text does not fit beside readable lines, so phones show only the symbol (the "d" with the hands). It is cut from the same logo file with object-fit; no new image, header.php unchanged.
- Add to sizes.css after the E-1227-I block, no !important (tested on a copy of the live home):

```css
@media(max-width:479px){
.sz .site-header .site-logo{flex-direction:row;align-items:center;justify-content:flex-start;column-gap:6px}
.sz .site-header .site-logo img.site-logo-wordmark{width:30px;height:36px;object-fit:cover;object-position:left center}
.sz .site-header .header-inner{padding-top:6px;padding-bottom:6px}
}
@media(max-width:389px){.sz .site-header .site-logo-title{font-size:14.3px}.sz .site-header .site-logo-tagline{font-size:11.25px}}
@media(max-width:374px){.sz .site-header .site-logo-title{font-size:14px}.sz .site-header .site-logo-tagline{font-size:11px}.sz .site-header .donate-btn{padding-left:6px;padding-right:6px}}
@media(max-width:359px){.sz .site-header .header-inner{padding-left:8px}.sz .site-header .site-logo{column-gap:5px}.sz .site-header .site-logo img.site-logo-wordmark{width:25px;height:30px}.sz .site-header .site-logo-title{font-size:12.7px}.sz .site-header .site-logo-tagline{font-size:10px}}
```
- Merge with the E-1227-I phone rules if that is cleaner; the result must be the same.

**Measured on the copy (name / tagline, gap to Donate):** 320: 138 / 138.3, 6px. 360: 152.1 / 152.2, 9px. 375: 155.4 / 155.6, 8px. 390: 165.7 / 166, 13px. 414: same widths, 37px. Header height 64px.

**Checks:** 320, 360, 375, 390, 414, 430, 479 on home, /contact/, one product page and one article; 480, 768, 1024, 1366 must be the same as before:
- logo left, both lines beside it, unbroken, difference 2px or less
- gap to the Donate button at least 5px at 320 and 8px from 360; no sideways scroll
- the symbol is complete: nothing of the letter "D" of "Daan" visible, nothing cut off
- Donate button and menu icon at least 44px high; the phone menu opens in the right place; CLS not worse; JS errors 0
Pictures at 360, 375 and 414.
Backup, one-command rollback ("rollback mobile header"; it goes back to E-1227-I), lint, cache purge, live md5 = repo, log.md, commit by path, push to backup main.
Desk check: QUICK-CHECK + button-colour-layout; give the score.
---
