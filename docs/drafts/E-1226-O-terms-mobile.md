# E-1226-O: Terms pages: mobile spacing + justify (owner, 25 Dec, D-093w)

Owner: on mobile the Terms, especially the kaffarah Terms, look very tight. Justify the Terms on BOTH the general Terms page and the kaffarah Terms, on mobile AND desktop (owner's final choice, an exception to D-093o's "mobile = left"). Take mobile screenshots and check.

Found by the thinking window at 375px (live):
- /kaffarah-terms/ (7978): the text has NO side padding. The paragraphs are 360px wide on a 375px screen and the text touches the left edge. Clauses ("Separate from the Community Kitchen." / "The food.") sit with no space between them. This is the "tight" look.
- /terms-conditions/ (general): 16px side padding, OK; text left-aligned.
- /kaffarah/ Terms box (details "Part A"): OK width (295px), left-aligned.
- A test in the browser with justify + `hyphens:auto` + 16px side padding + 14px gap between clauses looked clean (no big gaps), because long words break with a hyphen.

## Do
1. /kaffarah-terms/: 16px side padding on mobile (same as the general Terms), 12–16px space between clauses/paragraphs, the same heading look as /terms-conditions/.
2. Justify (`text-align: justify; hyphens: auto; lang="en"` on the content) for body paragraphs and list items on: /terms-conditions/, /kaffarah-terms/, and the Terms box on /kaffarah/ (and any other Terms/policy box the owner calls Terms, e.g. the 6812 Terms note). Mobile and desktop. Headings, the "On this page" box, tables and buttons stay as they are.
3. Screenshots at 375 and 1366 of the three places (before/after). If a line shows a very big gap even with hyphens, report it (do not undo the owner's choice).
4. CSS only; no Terms wording change here (the Terms 22/23/29/40D rewrite is in E-1226-N). Backup, cache, plain URL, log + push.
