#!/usr/bin/env bash
# Fidya/Kaffarah restore pack (D-048 note). Usage:  ./restore.sh --dry-run [--all]   |   ./restore.sh --apply [--all]
# Needs: DAAN_SSH = your ssh command to the Hostinger account (e.g. "ssh -p <port> <user>@<host>"), set in your shell —
# never written in this repo. --apply also needs RFK_CONFIRM="Fidya Kaffarah restore karo" (owner's words).
set -euo pipefail
MODE="${1:---dry-run}"; SCOPE=core; [ "${2:-}" = "--all" ] && SCOPE=all
HERE="$(cd "$(dirname "$0")" && pwd)"; ROOT="$(cd "$HERE/../../.." && pwd)"
WP=/home/u772581407/domains/daanfoundation.in/public_html
PACKDIR='~/backups-daan/restore-fidya-kaffarah'
THEME=wp-content/themes/daan-custom
: "${DAAN_SSH:?set DAAN_SSH (ssh command) first}"
WPCLI="wp --skip-plugins --skip-themes"
$DAAN_SSH "cat > $PACKDIR/db_restore.php" < "$HERE/db_restore.php"
if [ "$MODE" = "--dry-run" ]; then
  echo "== theme (local repo) =="; python "$HERE/theme_patch.py" --dry-run "$ROOT" || true
  echo "== database ($SCOPE) =="; $DAAN_SSH "cd $WP && RFK_PACK=$PACKDIR/db-rows-pre-d048.json RFK_MODE=dry RFK_SCOPE=$SCOPE $WPCLI eval-file $PACKDIR/db_restore.php"
  exit 0
fi
[ "$MODE" = "--apply" ] || { echo "use --dry-run or --apply"; exit 2; }
[ "$SCOPE" = "core" ] || { echo "Refused: owner rule 2026-12-09 — restore only the Fidya/Kaffarah parts (no --all)."; exit 4; }
[ "${RFK_CONFIRM:-}" = "Fidya Kaffarah restore karo" ] || { echo "Refused: owner confirmation missing (RFK_CONFIRM)."; exit 3; }
echo "== backup current theme files + DB on server =="
TS=$(date +%Y%m%d-%H%M%S)
$DAAN_SSH "mkdir -p $PACKDIR/applied-$TS && cd $WP && tar czf $PACKDIR/applied-$TS/theme.tgz $THEME && $WPCLI db export - | gzip > $PACKDIR/applied-$TS/db.sql.gz"
echo "== theme patch =="; python "$HERE/theme_patch.py" --apply "$ROOT"
for f in header.php footer.php front-page.php inc/snippets.php inc/d048.php inc/d047-guard.php; do
  $DAAN_SSH "cat > /tmp/rfk-$(basename $f)" < "$ROOT/$THEME/$f"
  $DAAN_SSH "/opt/alt/php81/usr/bin/php -l /tmp/rfk-$(basename $f) >/dev/null && cp /tmp/rfk-$(basename $f) $WP/$THEME/$f"
done
echo "== database ($SCOPE) =="
$DAAN_SSH "cd $WP && RFK_PACK=$PACKDIR/db-rows-pre-d048.json RFK_MODE=apply RFK_SCOPE=$SCOPE $WPCLI eval-file $PACKDIR/db_restore.php"
echo "== cache =="; $DAAN_SSH "cd $WP && $WPCLI cache flush; $WPCLI transient delete --all; rm -rf wp-content/litespeed/cache/* 2>/dev/null || true"
echo "Done. Undo: theme = $PACKDIR/applied-$TS/theme.tgz (or git checkout + .rfk-bak files); DB = the rollback-*.json printed above with RFK_MODE=apply RFK_SCOPE=all."
