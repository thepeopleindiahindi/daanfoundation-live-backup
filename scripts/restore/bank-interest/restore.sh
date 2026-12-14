#!/usr/bin/env bash
# Bank Interest restore pack (D-058, owner 2026-12-14). Usage:  ./restore.sh --dry-run [--all]   |   ./restore.sh --apply [--all]
# Needs: DAAN_SSH = your ssh command to the Hostinger account (e.g. "ssh -p <port> <user>@<host>"), set in your shell —
# never written in this repo. --apply also needs RBI_CONFIRM="Bank Interest restore karo" (owner's words).
set -euo pipefail
MODE="${1:---dry-run}"; SCOPE=core; [ "${2:-}" = "--all" ] && SCOPE=all
HERE="$(cd "$(dirname "$0")" && pwd)"; ROOT="$(cd "$HERE/../../.." && pwd)"
WP=/home/u772581407/domains/daanfoundation.in/public_html
PACKDIR='~/backups-daan/restore-bank-interest'
PRE=5f6f232                      # last commit before D-058
POST="$(cat "$HERE/D058_COMMIT" 2>/dev/null || true)"   # the D-058 commit(s), "first..last" or one id
: "${DAAN_SSH:?set DAAN_SSH (ssh command) first}"
WPCLI="wp --skip-plugins --skip-themes"
$DAAN_SSH "cat > $PACKDIR/db_restore.php" < "$HERE/db_restore.php"
paths="wp-content/themes/daan-custom wp-content/plugins/daan-order-tools"
if [ "$MODE" = "--dry-run" ]; then
  echo "== theme + plugin: reverse of the D-058 change ($PRE..${POST:-?}) =="
  if [ -n "$POST" ]; then (cd "$ROOT" && git diff "$PRE" "${POST##*..}" --stat -- $paths && git diff "$PRE" "${POST##*..}" -- $paths | git apply -R --check && echo "reverse patch applies cleanly") || echo "reverse patch does NOT apply cleanly: later work touched the same lines; restore those lines by hand (theme-lines-bank-interest-pre-d058.txt)"; else echo "D058_COMMIT file missing"; fi
  echo "== database ($SCOPE) =="; $DAAN_SSH "cd $WP && RBI_PACK=$PACKDIR/db-rows-pre-d058.json RBI_MODE=dry RBI_SCOPE=$SCOPE $WPCLI eval-file $PACKDIR/db_restore.php"
  exit 0
fi
[ "$MODE" = "--apply" ] || { echo "use --dry-run or --apply"; exit 2; }
[ "${RBI_CONFIRM:-}" = "Bank Interest restore karo" ] || { echo "Refused: owner confirmation missing (RBI_CONFIRM)."; exit 3; }
TS=$(date +%Y%m%d-%H%M%S)
$DAAN_SSH "mkdir -p $PACKDIR/applied-$TS && cd $WP && tar czf $PACKDIR/applied-$TS/theme-plugin.tgz $paths && $WPCLI db export - | gzip > $PACKDIR/applied-$TS/db.sql.gz"
echo "== theme + plugin =="; (cd "$ROOT" && git diff "$PRE" "${POST##*..}" -- $paths | git apply -R)
for f in $(cd "$ROOT" && git diff --name-only "$PRE" "${POST##*..}" -- $paths); do
  $DAAN_SSH "cat > /tmp/rbi-$(basename $f)" < "$ROOT/$f"
  $DAAN_SSH "/opt/alt/php81/usr/bin/php -l /tmp/rbi-$(basename $f) >/dev/null && cp /tmp/rbi-$(basename $f) $WP/$f"
done
echo "== database ($SCOPE) =="; $DAAN_SSH "cd $WP && RBI_PACK=$PACKDIR/db-rows-pre-d058.json RBI_MODE=apply RBI_SCOPE=$SCOPE $WPCLI eval-file $PACKDIR/db_restore.php"
echo "== cache =="; $DAAN_SSH "cd $WP && $WPCLI cache flush; $WPCLI transient delete --all; rm -rf wp-content/litespeed/cache/* 2>/dev/null || true"
echo "Done. Undo: $PACKDIR/applied-$TS/ (theme-plugin.tgz, db.sql.gz) or the rollback-*.json printed above."
