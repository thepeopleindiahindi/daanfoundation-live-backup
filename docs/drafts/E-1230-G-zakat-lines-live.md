ON HOLD (owner, 30 Dec 2026): do not run. Owner: Daan Foundation takes no zakat; no work on zakat pages. Waits for his answer, because the pages are still live and indexed.

E-1230-G: apply the zakat/sadaqah list (owner said yes by pasting this)

Source: docs/drafts/E-1230-F-zakat-old-new.md (old => new). Read docs/fiqh/decisions.md first. This order reopens D-077 part B ONLY for the lines in that list. Record it in decisions.md under the next free D number.
Reason: Terms 20.1 says every contribution is a general donation and no religious head is received, recorded or allocated. /donate/ has no Zakat, Sadaqah or Sadaqah Jariyah option, so "select Zakat" cannot be followed.

APPLY
- /zakat/ 17, 7447 13, 7448 17, /sadaqah/ 10, /sadaqah-jariyah/ 12, 6767 7, 6768 9, 7435 2, 6919 24.
- 6919: apply the list now. Do not rewrite the article.

DO NOT APPLY
- "Baaki page" 1 to 4. The /kaffarah/ page and both kaffara articles stay untouched (measurement on 8 January).

RULES
1. Backup first (server ~/backups-daan/e1230g/ and PC d:\claude\daan-backups\), with rollback.sh.
2. Title, H1, slug, URL, meta description, focus keyword and published date stay the same, byte for byte. General information about zakat and sadaqah (nisab, 2.5%, who may receive, differences) stays. Qur'an, hadith and fatwa words stay.
3. LINE at most once per page. If a page already has the general donation sentence, do not add LINE; delete the old sentence.
4. If the old text also sits in the theme (inc/page-content.php or others), change it there, and in the FAQ schema, so page and schema say the same.
5. After a deletion no empty heading, empty list, question without answer, broken table row or half paragraph may remain. Read every changed section as a visitor would.
6. "Every confirmed donation gets a receipt by email" (6919, no. 18): check in the code that it is true. If not, delete it.
7. "Open our donation page" links to /donate/.
8. If a line does not match the live text exactly, or the new text would be wrong in its place, skip it and report it.
9. Desk: RULES.md and QUICK-CHECK.md before going live. Clear the page cache after.

CHECK LIVE (all 9 pages, 375 and 1366; block Google Analytics)
- 200, one H1, valid JSON-LD, title/meta/H1 the same as before.
- 0 results for: "separate account", "never used for", "dedicated fund", "every rupee", "select Zakat", "select the Zakat option", "recorded under Sadaqah Jariyah".
- Visible article words before and after, for every page.

LIST ONLY, NOTHING LIVE
- Bank interest: the same kind of promise on /bank-interest/ and 7433, as page | old | new.

REPORT to the owner in simple Roman Hinglish, at most 25 lines: page | lines changed | skipped and why | words before > after; the bank interest list; rollback line; "Desk: score X/10, checklist Y"; commit ID. Log it, commit by explicit path, push to backup main.
