# Fidya / Kaffarah restore pack (owner, 2026-12-09)

Puts Fidyah & Kaffarah back to how they were **before D-048** (commit `7322059^`), if the owner ever decides so.
**Never run `--apply` unless the owner says: "Fidya Kaffarah restore karo".** No passwords or donor data in this folder.

> **Owner rule (2026-12-09):** a future restore brings back **only the Fidya/Kaffarah parts (core)** — never `--all`, so Zakat/Sadaqah lines do not come back. `restore.sh --apply --all` is refused.

## Where the data is (kept forever — outside the 15-day backup retention)
- PC: `d:\claude\daan-backups\restore-fidya-kaffarah\`
- Server: `~/backups-daan/restore-fidya-kaffarah/` (has `KEEP-NO-AUTO-DELETE.txt`; any retention script must skip `restore-*`)
- Files: `db-rows-pre-d048.json` (full wp_posts row + all post_meta + term links for 19 rows, + option `daan_ot_fk_paused`),
  `html/` (live HTML pre-D-048), `batch0-db/` (Batch 0 per-page copies), `theme-mu-pre-d048.tgz` (whole theme + mu-plugins),
  `theme-lines-fidya-kaffarah.txt` (every Fidya/Kaffarah line D-048 removed/added, file:line),
  `decisions-old-D002-D005-D020-D039-D039a.md`, `sha256.txt`.

## Rows in the pack
- core (restored by default): products 6812 `fidyah-kaffarah`, 5922 `fidya-and-kaffara`; pages 5849, 6789 `/fidya/`, 6790 `/kaffarah/`;
  posts 6768 (fidyah calculation), 6946 `kaffara-for-broken-oath-qasam`, 6978 `kaffara-missed-ramadan-fast`.
- shared (only with `--all`): Terms 693 and posts 6544, 6797, 6808, 6836, 6910, 6967, 7431, 7434, 7445, 7450 — Batch 2 removed a
  Fidya/Kaffarah line there. `--all` puts back their **whole** pre-D-048 text (Zakat/Sadaqah lines too), so check the dry-run first.

## Commands (run from the repo root, Git Bash)
```
export DAAN_SSH="ssh -p <port> <user>@<host>"     # your own ssh, never committed
bash scripts/restore/fidya-kaffarah/restore.sh --dry-run          # list only (core)
bash scripts/restore/fidya-kaffarah/restore.sh --dry-run --all    # list incl. shared posts
RFK_CONFIRM="Fidya Kaffarah restore karo" bash scripts/restore/fidya-kaffarah/restore.sh --apply   # owner's go only
```
`--apply` does: server backup of theme + DB (`applied-<time>/`) → `theme_patch.py` puts the 11 Fidya/Kaffarah theme lines back by
anchor (header Ways to Give link, footer link, home quick-action + campaign cards, /donate/ cause lists — still hidden while the
D-039 hold option is on — and removes Fidya/Kaffarah from the D-048 closed list and guard) → php lint + upload → `db_restore.php`
restores the rows (writes `rollback-<time>.json` **before** each change) → cache flush.

## Undo
- DB: `RFK_PACK=<rollback-…json> RFK_MODE=apply RFK_SCOPE=all wp --skip-plugins --skip-themes eval-file db_restore.php`
- Theme: `.rfk-bak` copies next to each patched file, or `applied-<time>/theme.tgz`, or `git checkout`.
- Orders, users and donor data are never touched (script refuses anything but post/page/product).

## Notes
- The D-039 hold (no Fidyah/Kaffarah donations, kitchen serves one time a day) is part of the pre-D-048 state; restoring the pack
  does **not** start taking Fidyah/Kaffarah money. That needs a separate owner decision (option `daan_ot_fk_paused`).
- If a later batch changes an anchor line, the dry-run shows `FAIL … anchor found 0x`; then copy the line from
  `git show 7322059^:<file>` by hand (see `theme-lines-fidya-kaffarah.txt`).
- Dry-run on 2026-12-09: core 8 rows SAME (unchanged since D-048), shared 11 rows WOULD change, option SAME, theme 11 WOULD.
