# Rollback of the new design (E-1226-Q, D-104)

When the owner says "roll back" / "rollback karo" / "purana design wapas": run step 1 at once, no questions first.

## 1. One command (over SSH, on the server)
```
cd ~/domains/daanfoundation.in/public_html && { wp --skip-plugins --skip-themes option update daan_design_v2 no; f=pg$RANDOM$RANDOM.php; echo '<?php header("X-LiteSpeed-Purge: *"); echo "purged";' > $f; curl -s https://daanfoundation.in/$f; rm -f $f; }
```
Expected: "Success: Updated ..." (or "unchanged") and "purged".
Then check the plain URL https://daanfoundation.in/ at 375 and 1366: the old home has "What We Are Doing Now" and "Current Appeals"; `<body>` has no class `dv2`. Report to the owner.

Switch on again: the same command with `yes` instead of `no`.

## 2. Only if the switch itself fails: restore the theme folder
```
cd ~/domains/daanfoundation.in/public_html && mkdir -p ~/restore-q && tar xzf ~/backups-daan/e1226q/code.tgz -C ~/restore-q && mv wp-content/themes/daan-custom ~/daan-custom-v2-off && mv ~/restore-q/wp-content/themes/daan-custom wp-content/themes/daan-custom
```
Then run step 1 (purge). Same backup on the PC: `d:\claude\daan-backups\e1226q-2026-12-25\code.tgz`; in git: tag `pre-design-v2` (commit ce911c3).
Note: theme changes made after 25 December 2026 would be lost with step 2, so prefer step 1.

## How it works
- Switch: option `daan_design_v2` (`yes` = new; missing or `no` = old). Code: `inc/design-v2.php`, `template-parts/home-v2.php`, `template-parts/footer-cols-v2.php`, `assets/css/design-v2.css`, `assets/css/content-type-v2.css`.
- Old home, footer, CSS and WhatsApp position are still in their files, unchanged.
- Preview for the owner while the switch is off: `/?dv2_preview=<key>` (key in option `daan_design_v2_key`), 2 hours; `/?dv2_preview=off` ends it.
