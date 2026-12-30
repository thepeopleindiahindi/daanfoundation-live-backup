#!/bin/bash
# Server: KF_SKIP=... bash run.sh <batch 1-4>. One mail a minute. Runs once per batch (lock); stops at the first failure. ONLY after the owner's "haan" for that batch.
export KF_DIR=~/backups-daan/kaffarah-return KF_B=$1 KF_SEND=yes
case "$1" in 1) N=23;; 2|3) N=25;; 4) N=11;; *) echo "batch 1-4"; exit 1;; esac
L=$KF_DIR/batch-$1.log; mkdir "$KF_DIR/lock-$1" 2>/dev/null || { echo "already started"; exit 1; }
cd ~/domains/daanfoundation.in/public_html || exit 1
for i in $(seq 0 $((N-1))); do
  r=$(KF_I=$i wp eval-file $KF_DIR/send.php 2>&1 | grep -E " (SENT|FAILED|SKIP)|rror" | cut -c1-200)
  echo "${r:-$i NO OUTPUT}" >> "$L"
  case "$r" in *" SKIP "*) continue;; *SENT) sleep 60;; *) echo "STOPPED at $i" >> "$L"; exit 1;; esac
done
echo ALLDONE >> "$L"
