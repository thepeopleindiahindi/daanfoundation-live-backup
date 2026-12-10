# Daan Foundation PC backup retention (owner rule C-3, PERMANENT).
# Deletes FOLDERS older than 15 days in d:\claude\daan-backups and d:\claude\daan\backups, but always keeps:
#   - the newest *_daan_full folder (with db.sql.gz + wp-content.tgz)
#   - restore-* folders (restore packs, never auto-deleted)
# Files (e.g. backups\htaccess-*.txt tracked in git) are never touched.
# Usage: powershell.exe -NoProfile -ExecutionPolicy Bypass -File daan_pc_retention.ps1 [-DryRun]
param([switch]$DryRun)
$roots = @('D:\claude\daan-backups', 'D:\claude\daan\backups')
$log = 'D:\claude\daan-backups\retention-pc.log'
$cut = (Get-Date).AddDays(-15)
function Write-Log($m) { Add-Content -Path $log -Value ("{0} {1}" -f (Get-Date -Format 'yyyy-MM-dd HH:mm:ss'), $m) -Encoding utf8 }
$keep = Get-ChildItem -Path 'D:\claude\daan-backups' -Directory -Filter '*_daan_full' -ErrorAction SilentlyContinue |
  Where-Object { (Test-Path (Join-Path $_.FullName 'db.sql.gz')) -and (Test-Path (Join-Path $_.FullName 'wp-content.tgz')) } |
  Sort-Object LastWriteTime | Select-Object -Last 1
Write-Log ("run dry={0} keep_full={1}" -f [int][bool]$DryRun, $(if ($keep) { $keep.Name } else { 'NONE' }))
if (-not $keep) { Write-Log 'no complete full backup found -> nothing deleted (safety)'; exit 0 }
foreach ($r in $roots) {
  Get-ChildItem -Path $r -Directory -ErrorAction SilentlyContinue | Where-Object {
    $_.LastWriteTime -lt $cut -and $_.FullName -ne $keep.FullName -and $_.Name -notlike 'restore-*'
  } | ForEach-Object {
    $mb = [math]::Round(((Get-ChildItem $_.FullName -Recurse -File -ErrorAction SilentlyContinue | Measure-Object Length -Sum).Sum / 1MB), 1)
    if ($DryRun) { Write-Log ("WOULD delete {0} MB {1}" -f $mb, $_.FullName) }
    else { Remove-Item -LiteralPath $_.FullName -Recurse -Force -Confirm:$false; Write-Log ("deleted {0} MB {1}" -f $mb, $_.FullName) }
  }
}
Write-Log 'done'
