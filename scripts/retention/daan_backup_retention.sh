#!/bin/bash
# Daan Foundation backup retention (owner rule, C-3, 2026-12-09/10, PERMANENT).
# Deletes items older than 15 days in ~/backups-daan (and old Daan folders ~/bk-upd-*), but ALWAYS keeps:
#   - the newest complete full backup (*_daan_full with db.sql.gz + wp-content.tgz)
#   - restore packs (restore-*), never auto-deleted
#   - logs and this script
# Never touches ~/backups (Qurbani Easy has its own script there).
# Usage: daan_backup_retention.sh [--dry-run]
B="$HOME/backups-daan"; LOG="$B/retention.log"; DRY=0; [ "$1" = "--dry-run" ] && DRY=1
cd "${B:?}" || exit 1
KEEP=$(ls -1d *_daan_full 2>/dev/null | while read d; do [ -f "$d/db.sql.gz" ] && [ -f "$d/wp-content.tgz" ] && echo "$(stat -c %Y "$d") $d"; done | sort -n | tail -1 | cut -d' ' -f2)
echo "$(date '+%F %T') run dry=$DRY keep_full=${KEEP:-NONE}" >> "$LOG"
if [ -z "$KEEP" ]; then echo "$(date '+%F %T') no complete full backup found -> nothing deleted (safety)" >> "$LOG"; exit 0; fi
del() { # $1 = absolute path
  sz=$(du -sh "$1" 2>/dev/null | cut -f1)
  if [ $DRY = 1 ]; then echo "$(date '+%F %T') WOULD delete $sz $1" >> "$LOG"; else rm -rf -- "${1:?}" && echo "$(date '+%F %T') deleted $sz $1" >> "$LOG"; fi
}
find . -mindepth 1 -maxdepth 1 -mtime +15 ! -name '*.log' ! -name 'restore-*' ! -name 'daan_backup_retention.sh' -printf '%P\n' | while read item; do
  [ "$item" = "$KEEP" ] && continue
  del "$B/$item"
done
find "$HOME" -mindepth 1 -maxdepth 1 -type d -name 'bk-upd-*' -mtime +15 | while read d; do del "$d"; done
echo "$(date '+%F %T') done" >> "$LOG"
