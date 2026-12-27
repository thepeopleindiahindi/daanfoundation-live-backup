# E-1227-K: home page paragraphs justified (owner, 27 Dec 2026)
Copy everything below into the execution window.

---
**Task E-1227-K.** Home page only, laptop and mobile. Paragraphs become justified. Every heading stays exactly as it is today. Sample (now / new): `reports/home-justify-sample.jpg`. When all checks pass, make it live without asking again. If a check fails, stop and tell me. E-1227-J is already live: do not repeat it.

**Justify these paragraphs** (last line stays left):
- Stories: the three quotes (`.dt-quote blockquote`)
- Why Trust Us: the text under the three card headings (`.dt-wt-body p`)
- Choose a Cause: the text in the three cards (`.daan-emergency-body p`, not the price line)
- From Our Blog: the short text in the cards (`.story-content p`)
- Hero: `.hero-iftar-sub`

**Do not change:** all headings, names under the stories, prices, buttons, links, the one-line texts under the section headings, the number cards (Our Impact), the donation form, the four small boxes in "How Would You Like to Help?" (too narrow: 132px on phones), the last band, the footer, and every other page.

**How** (CSS only, no wording change; limit it to `.home`)
```css
text-align:justify;text-align-last:left;-webkit-hyphens:auto;hyphens:auto;hyphenate-limit-chars:7 3 3
```
- `.dt-wt-body p` has `text-align:left!important` in design-t.css (line 90): change it there; keep the h3 rule on line 89.
- Phones up to 767px: story quotes 16px instead of 17px (same as the other card text). At 17px the first line "Before Daan Foundation's" had very wide gaps.
- Phones up to 374px: 16px padding left and right in the story cards. Not tested on my copy: at 360 the first line still had wide gaps with the old padding, so look at this one.
- Automatic hyphens did not show in my headless test. Look at the result in normal Chrome. If a word is cut badly, set `hyphens:manual`.

**Checks:** home at 320, 360, 375, 390, 414, 768, 1024, 1366, 1920:
- the listed paragraphs justified, last lines left; all headings with the same alignment and size as before
- no line with only two or three words stretched across the card at 360, 375, 390, 414; if one remains, tell me which
- no overflow, cards in a row equally high, CLS not worse, JS errors 0
- /contact/, /kaffarah/, one product page and one article unchanged
Pictures of Stories and Why Trust Us at 360, 375 and 1366.
Backup, one-command rollback ("rollback justify"), lint, cache purge, live md5 = repo, log.md, commit by path, push to backup main.
Desk check: QUICK-CHECK + button-colour-layout; give the score.
---
