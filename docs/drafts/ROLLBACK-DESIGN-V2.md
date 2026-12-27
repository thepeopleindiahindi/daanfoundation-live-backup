# Rollback of the home design (E-1226-Q v2, E-1226-T)

Two switches. `daan_design_t` (old look + new content) wins over `daan_design_v2`.

| daan_design_t | daan_design_v2 | Site shows |
|---|---|---|
| yes | any | T: old look + new content (E-1226-T) |
| no | yes | v2 (was live 25-26 December 2026) |
| no | no | the design before v2 (git tag pre-design-v2) |

This table was checked on the server on 26 December 2026 (options simulated in one request, nothing saved). The v2 -> old command was run for real on 25 December. **T is LIVE since 26 December 2026** (command C was run then). Commands A and B have not been run from T yet; they only change the same two options.

**Photos (D-104c, owner):** faces of recipients and children stay blurred in every design. The files at the old addresses in /images/ were replaced by the blurred copies, so A, B and D cannot bring the faces back. The originals are only in `~/backups-daan/e1226t-live/photos-original.tgz` and on the PC. Never unpack that file into public_html.

All commands: over SSH, one line.

## A. Back to v2 (from T)
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_design_v2 yes; wp --skip-plugins --skip-themes option update daan_design_t no; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
## B. Back to the design before v2 (from T or v2)
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_design_t no; wp --skip-plugins --skip-themes option update daan_design_v2 no; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
## C. T on (used for go-live on 26 December 2026)
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_design_t yes; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
Expected each time: "Success: Updated ..." (or "unchanged") and "purged". Then check the plain home at 375 and 1366. `<body>` class: `dt` = T, `dv2` = v2, neither = before v2.

If the owner says "rollback karo" without a name: while T is live run B if they say "purana", A if they say "v2"; if it is not clear, ask which one.

## D. Only if the switches themselves fail: restore the theme folder
Backups: `~/backups-daan/e1226t-live/theme.tgz` (just before go-live), `~/backups-daan/e1226t/code.tgz` (state before T, v2 live), `~/backups-daan/e1226q/code.tgz` (before v2). PC: `d:\claude\daan-backups\e1226t-2026-12-26\`, `d:\claude\daan-backups\e1226q-2026-12-25\`.
```
cd ~/domains/daanfoundation.in/public_html && mkdir -p ~/restore-t && tar xzf ~/backups-daan/e1226t/code.tgz -C ~/restore-t && mv wp-content/themes/daan-custom ~/daan-custom-off && mv ~/restore-t/wp-content/themes/daan-custom wp-content/themes/daan-custom
```
Then purge (run A or B). Theme changes made after the backup would be lost, so prefer A or B.

## How it works
- Code: `inc/design-v2.php` (both switches), `template-parts/home-v2.php`, `template-parts/home-t.php`, `template-parts/footer-cols-v2.php`, `assets/css/design-v2.css`, `assets/css/design-t.css`, `assets/css/content-type-v2.css`.
- Preview while off (only after a rollback): `/?dt_preview=<key>` (key in option `daan_design_t_key`) or `/?dv2_preview=<key>`; 2 hours; `=off` ends it.

## E. Sizes (E-1227-B), separate switch `daan_sizes`
ON for everyone since 27 December 2026 (owner's "haan"; four fixes added in section 12 of sizes.css). It works on top of design T and does not touch the design switches. Off = sizes.css is not loaded at all. For ON use the same line with `yes`.
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_sizes no; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
Preview while off (only after a rollback): `/?sz_preview=<key>` (option `daan_sizes_key`), 2 hours, `=off` ends it. If the owner says "size rollback", run this one only.

## F. Photos (E-1227-C): "rollback photos"
LIVE since 27 December 2026. One command, tested on 27 December (old, then new again; checksums same):
```
bash ~/backups-daan/e1227c/photos.sh old
```
`old` = the blurred photos of 26 December (givers hidden too), phone sizes removed, option `daan_photos` = old, cache cleared. `new` brings today's photos back. In both, the faces of receivers and children are hidden; no open original is in this folder. Copy on the PC: d:\claude\daan-backups\e1227c-2026-12-27.

## G. India-level voice (E-1227-D): "rollback voice"
LIVE since 27 December 2026. One command (old text back in posts, FAQs and 7 code files; a post or file edited later is skipped and named):
```
bash ~/backups-daan/e1227d/voice.sh old
```
Then clear the page cache (the purge part of A). `new` puts today's text back. Full DB + code backup in the same folder; PC copy d:\claude\daan-backups\e1227d-2026-12-27. Note: the visible "Meta Description" line in the Fidyah article also comes back with `old`.

## H. "Why Trust Us" cards (E-1227-E), switch `daan_why3`
ON for everyone since 27 December 2026 (owner's "haan"). Preview: `/?wt_preview=<key>` (key in option `daan_why3_key`; that page view only). ON: the line below with `yes`. Rollback ("rollback why trust"): the same line with `no`; the old section code is still in home-t.php.
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_why3 no; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
Theme backup from before: ~/backups-daan/e1227e/theme.tgz and d:\claude\daan-backups\e1227e-2026-12-27.

## I. rollback home (E-1227-G), switch `daan_home_g`
LIVE since 27 December 2026 (owner's "haan"). When the owner writes "rollback home" or "home wapas karo", run this at once, without asking again:
```
bash ~/backups-daan/e1227g/home.sh old
```
It sets `daan_home_g` to no, clears the page cache and checks the live home ("OK: live home is old"). `new` switches the ten improvements on. Then look at the live home at 375 and 1366 and report. Only the home goes back: sizes (E), photos (F) and India-level text (G) stay.

If the script is missing, the same by hand:
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_home_g no; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
- Preview while off: `/?hg_preview=<key>` (option `daan_home_g_key`), 2 hours, `=off` ends it. Add `&hg_season=ramadan` to see the Ramadan home (preview only).
- Code: `inc/home-g.php`, `template-parts/home-g.php`, `assets/css/home-g.css`. The sections that did not change are read from `home-t.php`, so a change there shows in both homes.
- Backup from before: `~/backups-daan/e1227g/` (theme.tgz, db.sql.gz, options-daan.json, home-before.html, home.sh, SHA256SUMS) and d:\claude\daan-backups\e1227g-2026-12-27.
- Tested 27 December: `home.sh old` run on the live site (home HTML same as before the task, apart from version numbers and nonces); preview on -> off gives the same HTML. On going live: on -> off -> on on the public home; off = same HTML as before the task, on = same as the first time.

## J. Footer name and tagline (E-1227-H): "rollback footer"
LIVE since 27 December 2026 (owner's order). Old footer brand block back, in one command:
```
bash ~/backups-daan/e1227h/footer.sh old
```
`new` puts the two equal lines back. It copies footer.php, inc/d087.php, theme.css and theme.min.css as they were on 27 December, checks the PHP, clears the page cache and checks the live footer. Use it only while these four files have no later change; after that, undo the E-1227-H commit instead. PC copy: d:\claude\daan-backups\e1227h-2026-12-27. Tested on the live site: new -> old -> new.

## K. Header name and tagline (E-1227-I): "rollback header"
LIVE since 27 December 2026 (owner's order). Old header brand block back, in one command:
```
bash ~/backups-daan/e1227i/header.sh old
```
`new` puts the two equal lines back. It copies header.php and sizes.css as they were on 27 December, checks the PHP, clears the page cache and checks the live header. Use it only while these two files have no later change; after that, undo the E-1227-I commit instead. PC copy: d:\claude\daan-backups\e1227i-2026-12-27. Tested on the live site: new -> old -> new.

## L. Phone header, symbol beside the two lines (E-1227-J): "rollback mobile header"
LIVE since 27 December 2026 (owner's order). Back to the E-1227-I phone header, in one command:
```
bash ~/backups-daan/e1227j/mobile-header.sh old
```
`new` puts it back. It copies only sizes.css, clears the page cache and checks the live CSS; laptop is not touched. PC copy: d:\claude\daan-backups\e1227j-2026-12-27. Tested on the live site: new -> old -> new.
Together with part K: `header.sh old` (rollback header) also removes E-1227-J, because both use sizes.css. To return after that: `header.sh new`, then `mobile-header.sh new`.

## M. Home paragraphs justified (E-1227-K): "rollback justify"
LIVE since 27 December 2026 (owner's order). Back to left-aligned text, in one command:
```
bash ~/backups-daan/e1227k/justify.sh old
```
`new` puts it back. It copies only design-t.css, clears the page cache and checks the live CSS. Use it only while design-t.css has no later change. PC copy: d:\claude\daan-backups\e1227k-2026-12-27. Tested on the live site: new -> old -> new.

## Part L: product "Sponsor a Family" (D-109)
"rollback family": `bash ~/backups-daan/e1227l/family.sh off` = product 8179 to draft, page 404, code asleep. Back: `family.sh on`. Old functions.php and donor-updates.php are in the same folder. PC copy: d:\claude\daan-backups\2026-12-27-family\.
E-1227-M: the same command also hides the home section, menu, footer and page links and refreshes the sitemap (it prints "pages with a link: 0 of 8"). Old theme files, the two article texts and the three old titles: ~/backups-daan/e1227m/ and d:\claude\daan-backups\2026-12-27-e1227m\.
