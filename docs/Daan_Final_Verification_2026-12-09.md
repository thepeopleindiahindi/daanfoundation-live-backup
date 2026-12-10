# Daan Foundation — Final Verification (2026-12-09)

Phase reports: reports/full-guard-2026-12-09/ (phase1-3, phase4, phase5, phase6-plan, phase7-inventory, phase8, phase9). Decision: docs/fiqh/decisions.md D-047.

## Scorecard
| # | Item | Status | Check | Count |
|---|---|---|---|---|
| 1 | Checkout + /donate/ India rules | ✅ | HTTP tests | 12/12 (10 rejected, 2 passed; test orders trashed) + unit 22/22 |
| 2 | Foreign / SENSITIVE text | ✅ | live crawl 84 URLs + daily guard on DB/theme | 0 type-A (hits are only India-only denials) |
| 3 | PREFERRED_WORDS (donor text) | ✅ | crawl + guard | 3 fixed (7432 x2, 7446 x2 phrases), now 0 |
| 4 | Band programmes shown as running (D-045) | ✅ | crawl + guard; labels live | 0; "(Planned)" header/footer, note box on 3 pages |
| 5 | False figures / 80G-12A claim | ✅ | crawl + guard | 0 (all 80G lines say "not registered") |
| 6 | Foreign religious sources | ✅ | live links + DB (incl. drafts) + theme | 0; only Darul Uloom Deoband (9 places) |
| 7 | Source links official | ✅ | external links in content | none to religious sites; Deoband named in text, no link |
| 8 | Hukm-darja spot check | ⚠️ | not re-verified against source pages this round | 0 new religious text written |
| 9 | Key pages SEO | ✅ | title ≤60, desc ≤160, no price, no cannibalization | 6/6 |
| 10 | Key pages mobile | ✅ | 10 pages x 360/375/414 | overflow 0, JS errors 0 |
| 11 | FAQ / schema | ✅ | FAQ blocks in edited posts; /faq/ schema = visible | 0 broken |
| 12 | Redirects 1 hop → 200 | ✅ | sitemap old-slug URLs + key URLs | 2 old slugs → 1 hop → 200 |
| 13 | Sitemap only 200 + indexable | ✅ | 82 URLs after Rank Math cache clear | 2 stale old-slug entries removed by cache clear; /category/blog/ noindex (archive) |
| 14 | Broken internal links / images | ✅ | 10 key pages | 70 checked, 0 broken |
| 15 | Versions + PHP errors | ⚠️ | plan only (OWNER STOP) | 7 updates pending incl. WP 7.2; error_log 0 new lines since 2026-11-20 |
| 16 | Template overrides | ⚠️ | version compare | 2 outdated (email-addresses.php, order-details.php) — in plan |
| 17 | Order-key test | ✅ | real order, no key / wrong key | no details shown |
| 18 | Security basics | ✅ | XML-RPC 403, debug off, file edit off, sensitive files 403, 1 admin, 0 SSH keys | — |
| 19 | New full backup | ✅ | server + PC, sha256 | db 76 tables + files 226 MB |
| 20 | Retention automatic run | ❌ | waits for owner "haan" (Phase 7) | — |
| 21 | Daily guard + alert test | ✅ | fake draft → 3 hits + mail; draft deleted; cron set | next run 2026-12-09 22:00 UTC |
| 22 | Search Console (Phase 9) | ❌ | Chrome extension not connected | owner export needed |
| 23 | Docs + log + commits | ✅ | log.md, D-047, reports | pushed to backup main |

## NAHI HUA (honest list)
- Phase 6 updates, template override port — waiting for owner "haan".
- Phase 7 deletions + retention automation (server + PC Task Scheduler) — waiting for owner "haan". (Only 2 expired transients were removed as part of the normal cache clear.)
- Phase 9 Search Console: foreign queries, 6 keywords (impr/click/position), 404s with impressions — needs owner export or a connected Chrome.
- Hukm-darja re-check against Deoband pages not repeated (no religious text changed).
- llms.txt does not exist (404); nothing created.

## Found, not touched (owner decision)
- Slugs of post 6544 (→ /how-60-rupees-feeds-a-hungry-person/) and 6767 (→ /islamic-charity-ngo-zakat-iftar-india/) were changed on 2026-12-03 outside this work and not recorded in log/decisions; old URLs 301 → new in 1 hop (200). Keep or revert = owner.
- 11 non-key URLs with description >160 or title >65 (list in phase9.md).

## Phase 1–3 re-scan at the end
Live crawl after all changes: type-A 0, SENSITIVE (own text) 0, PREFERRED_WORDS 0, band-programme claims 0; guard run 0 hits.

## Update 2026-12-10 (Part C + D-048-S/D-050/D-051)
| # | Item | Status | Check | Count |
|---|---|---|---|---|
| 15 | Versions + PHP errors | ✅ | 6 plugins + UPI 1.7.2 + WordPress 7.2, one at a time; test after each | 0 PHP errors; UPI 1.8.0 skipped (UI only) |
| 16 | Template overrides | ✅ | ported to core 11.3.x (commit 5b59527) | 0 outdated |
| 17 | Order-key test | ✅ | after every update | no key / wrong key: QR 0, name 0 |
| 19 | New full backup | ✅ | ~/backups-daan/2026-12-10_daan_full + c5u-20261210 (db, plugins, core; sha256) | rollback from backup tested (Elementor) |
| 20 | Retention automatic run | ✅ (PC) / ⏳ (server) | PC Task Scheduler 2026-12-10 10:00, result 0 | PC: 68 old folders deleted; server: script tested, hPanel cron by owner |
| 22 | Search Console (Phase 9) | ❌ | owner export still needed | — |
| 24 | 80G claims (D-050) | ✅ | theme + mu-plugins + DB + Rank Math meta | 0 claims |
| 25 | Closed-page titles/meta (D-048-S) | ✅ | 12 pages live | "information, no longer accepted" |
| 26 | Water/Education/Livelihood links (D-051) | ✅ | header, footer, home, about, appeals, our-work | 0; Health "Starting soon" shown |
| 27 | Mobile/desktop | ✅ | 13 pages × 375/1366 (full URLs) | overflow 0, JS 0 |
| 28 | Guard | ✅ | daan_guard_run | 0 hits |

## Final scorecard (2026-12-10, after secular Batch 0–3, Part C, D-048…D-051)
| # | Item | Status | Check / count |
|---|---|---|---|
| S0 | Secular Batch 0 (backup + baseline) | ✅ | backups PC + ~/backups-daan, sha256; /ramadan/ md5 baseline |
| S1 | Batch 1 (home/header/footer/donate/checkout, closed products) | ✅ | closed-cause words 0 on home/header/footer/donate; Zakat add-to-cart refused; tampered POST rejected |
| S2 | Batch 2 (inner pages, FAQ, Terms, links) | ✅ | links to closed URLs from kept pages 75 → 0; FAQ schema = text (11 pages); quotes unchanged |
| S3 | Batch 3 (SEO) | ✅ | JSON-LD valid, cannibalization 0, sitemap 200; brand titles without city |
| D48 | D-048 + D-048-Z/R/S/M | ✅ | "We do not accept Zakat" lines live once each; closed pages title/meta "information"; restore pack (dry-run only); donor mails secular |
| D49 | D-049 slugs 6544/6767 kept | ✅ | 6767 Category/Tags lines removed |
| D50 | D-050 no 80G | ✅ | 80G claims 0 |
| D51 | D-051 Water/Education/Livelihood out, Health "Starting soon" | ✅ | header/footer/home/about/appeals/our-work: 0; /water/ "Donate to our current causes" |
| C1 | Donor CSV on server | ✅ | deleted |
| C2 | Cleanup (revisions, server backups, repo clutter) | ✅ | 245 revisions; old server backups; repo clutter (cf9e192) |
| C3 | Retention | ✅ PC / ⏳ server | PC automatic run 2026-12-10 10:00 (68 folders); server cron = owner (hPanel) |
| C4 | 6767 lines | ✅ | — |
| C5 | Updates + template overrides | ✅ | 6 plugins + UPI 1.7.2 + WP 7.2; tests after each; rollback from own backup tested |
| C6 | Search Console | ❌ | owner export needed |
| G | Guard (D-047 + D-048/D-051/mail rules) | ⚠️ | test: fake draft + fake mail file hit, denials not hit, cleaned up; 5 real hits left for owner (6910 excerpt, 7018 excerpt + meta, tags 52 and 58) |
| A | Articles | ✅ | 7614, 7615, 7616, 7619 live; daily job stopped (owner writes new ones); refresh Mon/Thu; weekly check Mon |
| M | Mobile/desktop | ✅ | 13 pages × 375/1366 overflow 0, JS 0 |
