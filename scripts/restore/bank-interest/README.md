# Bank Interest restore pack (D-058, owner 2026-12-14)

Puts the Bank Interest head ("Ration Kit (Interest Money)", /bank-interest/, the interest products and links) back to how it was
**before D-058** (commit `5f6f232`). **Never run `--apply` unless the owner says: "Bank Interest restore karo".**
No passwords or donor data in this folder. Old orders were never changed by D-058, so nothing about orders is restored.

## Where the data is (kept forever — outside backup retention)
- PC: `d:\claude\daan-backups\restore-bank-interest\`
- Server: `~/backups-daan/restore-bank-interest/` (has `KEEP-NO-AUTO-DELETE.txt`; retention scripts must skip `restore-*`)
- Files: `db-rows-pre-d058.json` (full wp_posts row + all post_meta + term links for 23 rows, + option `daan_kit_interest_product`),
  `theme-plugin-pre-d058.tgz` (whole theme, plugin daan-order-tools, mu-plugins), `html/` (live HTML before D-058),
  `theme-lines-bank-interest-pre-d058.txt` (every bank-interest line in theme/plugin before D-058, file:line), `sha256.txt`.

## Rows in the pack
- core: page 5856 `/bank-interest/`, products 7349 `ration-kit-interest-money`, 5923 `bank-interest` (301 since D-036), post 7433 `sood-ka-paisa-…`.
- shared (only with `--all`): Terms 693, product 7357 and posts 6534 6539 6541 6544 6555 6767 6768 6836 6910 6919 7018 7432 7437 7446 7447
  7448 7449 — D-058 removed a bank-interest line or link there; `--all` puts back their **whole** pre-D-058 text, so check the dry-run first.

## Commands (repo root, Git Bash)
```
export DAAN_SSH="ssh -p <port> <user>@<host>"     # your own ssh, never committed
bash scripts/restore/bank-interest/restore.sh --dry-run          # list only (core)
bash scripts/restore/bank-interest/restore.sh --dry-run --all    # incl. shared posts
RBI_CONFIRM="Bank Interest restore karo" bash scripts/restore/bank-interest/restore.sh --apply   # owner's go only
```
`D058_COMMIT` holds the D-058 commit id(s); the theme/plugin part is the reverse of `git diff 5f6f232 <D-058 commit>`.
