E-1228-C: kaffarah page, three small fixes (owner says "haan" by pasting this, 28 Dec 2026)

Read D-093 to D-093u, D-100 and D-110 in docs/fiqh/decisions.md first. Change only these three things. Title, meta description, focus keyword, slug, prices and all other text stay as they are.

1. Date for Google on /kaffarah/: schema dateModified still says 2026-06-25, although the content was renewed on 25 Dec 2026. Make dateModified the page's real last content change. datePublished stays 2026-06-25. Do not type a fixed date that will be wrong later; if /fidya/ or other pages use the same code, only report them.
2. Main heading (H1) of /kaffarah/:
   old: Kaffarah for a broken oath (Qasam)
   new: Pay Kaffarah in India for a Broken Oath (Qasam)
   One H1 only. Check that it does not break badly at 360, 375, 768 and 1366.
3. /fidya/, section "Qaza, Fidya and Kaffarah: The Difference": the words "See our Kaffarah page." are plain text without a link.
   old: See our Kaffarah page.
   new: For a broken oath, see our Kaffarah page.   ("Kaffarah page" links to /kaffarah/)
   Reason for "For a broken oath": our page is only for the oath, not for a deliberately broken Ramadan fast. Do not change the fidya amount, the rules or the Qur'an reference.

Checks: backup on server and PC; php -l; JSON-LD valid; both pages 200; title and meta same as before; kaffarah tests as before (first save and later restore the daan_kf_* options named in today's log note, no real order touched, nothing sent); page cache purged; Analytics blocked in browser tests.
Desk: QUICK-CHECK. log.md, commit by path, push to backup main.
Report in simple Roman Hinglish: old/new of the three, checks, rollback line. At the end remind the owner: Search Console > /kaffarah/ > Request indexing.
Measure: 8 January. No other kaffarah SEO change before that.
