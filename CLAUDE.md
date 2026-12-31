# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

> **Islami content rule (owner, 2026-11-20):** Islami content badalne se pehle docs/fiqh/decisions.md padho; uske khilaf kuch mat likho; har naya faisla wahin darj karo. Site par sirf Bhartiya idaron ke hawale/links; bahar ki websites ke link nahi.

> **URL rule (owner, 2026-11-21):** Purane URLs aur unki Google ranking hamari property hain. Koi bhi purana URL redirect, delete, draft ya slug change karne se pehle owner se poochho. **Apvaad D-036 (owner, 2026-11-23):** 2024 site ke jin pages/products ka current barabar page saaf tha, unhe 301 (.htaccess, ek hop) kiya gaya (list: docs/fiqh/decisions.md D-036). Aage ke har naye redirect ke liye phir bhi pehle owner se poochho.

> **India-only rule (owner, 2026-12-07, PERMANENT — D-046):** Daan Foundation sirf Bharat me kaam karta hai aur sirf Bharat ke donors se, Indian UPI se, daan leta hai (FCRA nahi). Kahin bhi NRI / videsh se daan / foreign currency / PayPal-Stripe / "donate from abroad" / doosre deshon wala text, keyword ya page nahi. Checkout aur /donate/ ke India niyam (country IN, mobile 6–9 + 10 ank, State code, PIN↔state) `inc/d046.php` me hain — inhe kamzor mat karo. STANDARD_LINE ek page par max 1 baar. Qur'an/hadith/fatwa ke shabd kabhi mat badlo.

> **Old content (owner, 2026-12-21, D-082; changed 2026-12-26, D-082b, PERMANENT):** SEO is the first goal. When a new rule or fact is decided (price, weight, voice, secular, kitchen/iftar, photo), wrong facts and rule-breaking sentences in OLD articles and pages ARE corrected, in one batch with backup, by the window that owns them. Title, slug, meta description and focus keyword of old content are NEVER changed for this; titles/metas change only through a numbered SEO Phase with the owner's "haan" and saved old values. No whole-article rewrites or "polish" of old text; adding new sections to old articles only when the owner orders it. If unsure whether a change helps SEO, ask the owner in one line.

> **Psychology Desk (owner, 2026-12-22, PERMANENT, D-083):** before any NEW text, page, button, email, social post, photo or video goes live (website, email, social), run the desk in `psychology-desk/`: RULES.md first (a broken rule = no publish), then QUICK-CHECK.md for a small change, the matching checklist for a normal one, and a full review (score /10, record in `psychology-desk/reviews/`) for a big one (new donation page, mass email, video script, new design). Score below 7 = publish only after fixing. Every report carries one line "Desk: score X/10, checklist Y". Every content prompt of the thinking and execution windows ends with a "Desk check" line. New work only (D-082); old content only when the owner names it. The desk advises; the owner decides.

> **Photo rule (owner, 2026-12-21, PERMANENT):** before any photo is uploaded, on the website or on social media: (1) zoom in and make sure, as far as possible, that no face shows; (2) improve light, noise and sharpness as much as possible, without adding or changing anything in the scene; (3) no phone number on social media images. Exception (owner, 2026-12-21): faces of our own team members and of the owner may show. If it is not known that a person is from the team, ask the owner; never guess. Recipients and children: no face, as before. **D-104d (owner, 2026-12-27):** never blur the giver (our team serving or handing over); hide only the receiver. Photo store and index: `d:\claude\daan-social\photo-store\INDEX.md`. The caption/alt says only what the photo really shows.

> **Product pages include /kaffarah/ (owner, 2026-12-25, PERMANENT, D-098a):** whenever the owner orders work on "product pages", the /kaffarah/ page and product 6812 are always included.

> **Secular site (owner, 2026-12-25, PERMANENT, D-100):** the site is secular. Islamic words (sadaqah, zakat, kaffarah, fidya, fitrana, Allah, Qur'an/hadith) appear only on the Ramadan/iftar pages and the kaffarah segment, nowhere else.

> **Kitchen and Ramadan (owner, 2026-12-25, PERMANENT, D-101):** never link the Community Kitchen to Ramadan ("outside Ramadan", "closed in Ramadan"). Write "every day". In Ramadan the owner marks it "not accepted" by hand.

> **Monthly date update (owner, 2026-12-25, PERMANENT, D-102):** on the 1st of every month run docs/drafts/MONTHLY-DATE-UPDATE.md: every visible "Last updated"/"Updated" date on the site is set to that day. Never change "Published on" dates.

> **Daily keyword check (owner, 2026-12-27, PERMANENT):** every day, without the owner asking, the first window opened that day checks 8 keywords on Google and its AI answer, following `docs/seo/keywords/PROCESS.md` (`python -X utf8 scripts/seo/keyword_day.py next`), saves the results and reports in five lines. Skip if today's date is already in the `check_date` column. Stop at a captcha or 403. New Search Console zips in Downloads are imported first.

> **Greeting and old facts (owner, 2026-12-28, PERMANENT, D-110):** never greet anyone with "Namaste" or "Assalamu alaikum" (any script or spelling); use "Hi", "Hello" or "Good morning", or start directly. Never mention an old price or what was before; write only what is true now. Applies to comments, messages, emails, posts and pages. Qur'an/hadith/fatwa words are never changed. **Exception D-110b (owner, 2026-12-28):** donor e-mails of a kaffarah or an iftar (Ramadan kit) donation START with "Assalamu alaikum <name>," (code: `daan_mail_greeting()` in daan-order-tools/donor-updates.php; use it for every new donor mail). Nowhere else; on social media everyone gets the same common reply (Hi / Hello), whoever writes.

> **Donor messages in English (owner, 2026-12-30, PERMANENT, D-112):** every message that goes to a donor or client (WhatsApp, e-mail, SMS, Messenger, ready texts behind Telegram buttons) is in simple English, never Hindi or Roman Hindi. Hindi/Hinglish is only for talking with the owner. Social posts and Hindi pages are not affected.

> **India-level voice (owner, 2026-12-25, PERMANENT, D-103):** write Daan Foundation as an India-level trust ("in India", "families in need in India"), not a one-city NGO. "Amroha" only for the address/contact, legal text, or at most once where the place matters. No invented places.

> **Social media has moved (owner, 2026-12-31, PERMANENT, D-118):** no social media work in this project any more (Facebook, Instagram, YouTube: posting, scheduling, captions, comments, reports). It is done in `D:/Vedio Editing Project/Daan-Foundation-Social-Media-Strategy/` (start: HANDOVER-2026-12-31.md). If the owner asks for social work here, give a prompt for that window.

## What this repo is

The website for Daan Foundation (daanfoundation.in), an India-based nonprofit. It is currently **three overlapping things in one tree**, at different stages of a migration:

1. **A React SPA** — Vite + React 18 + TypeScript, built and FTP-deployed to Hostinger by CI. **This is NOT the live site**, despite being the thing CI actually builds and deploys — see "Live site vs. this repo's build pipeline" below.
2. **A hand-rolled PHP/MySQL blog API** (`public/api/`) that the SPA's `/news` section talks to — not WordPress, a custom `blog_posts`/`blog_categories`/`blog_tags` schema.
3. **A WordPress theme** (`wp-content/themes/daan-custom/`) — **this is what's actually live** on daanfoundation.in (confirmed 2026-07-20). The "in-progress migration" framing below is about this repo's workflow, not about whether it's live.

Don't assume "the site" means only one of these; check which layer a task actually concerns before editing.

### Live site vs. this repo's build pipeline (read this before touching "the live site")

**daanfoundation.in currently serves WordPress** — Elementor + Rank Math, running the `daan-custom` theme — **not the React SPA.** Verify this yourself before trusting it, since it can drift again: `curl -sI https://daanfoundation.in/` should show `X-Powered-By: PHP`, a `Link: <.../wp-json/>` header, and Rank Math's generator meta tag in `<head>`.

Consequences:
- Editing `index.html` / `src/` and letting CI build+deploy `dist/` to Hostinger **has no effect on what daanfoundation.in actually renders** — WordPress answers the request dynamically before any static SPA file would matter. The CI deploy still runs and "succeeds," which makes this easy to miss.
- The remote actually wired to that CI is the `backup` git remote (`github.com/thepeopleindiahindi/daanfoundation-live-backup`) — confirmed via its successful "Build & Deploy to Hostinger" workflow runs. The `origin` remote (`github.com/aamir306/my-sweet-page-09`) is dead (404 on GitHub) and should not be pushed to.
- There is **no CI/CD for the WordPress theme**. Changes to `wp-content/themes/daan-custom/` only reach production via **manual FTP** directly to the live server. (FTP credentials used to live in a plaintext `ftp_upload.txt` at the repo root — that file has been deleted and gitignored, commit `ccca3f9`. Any future FTP deploy should pull credentials from somewhere secure, not a committed/repo-root file.)
- **Google Search Console verification** for daanfoundation.in is done via an HTML meta tag (`google-site-verification`) injected through a `wp_head` action hook in the live theme's `functions.php`. Do not remove that hook — doing so drops the verification and Search Console will flag the property as unverified.

## Commands

Run from the repo root (this is the Vite project root, not `my-sweet-page-09/`):

- `npm run dev` — Vite dev server on port 8080; proxies `/api` and `/images` to `http://localhost` (see `vite.config.ts`), so a local PHP server needs to be running on port 80 for blog/API features to work in dev.
- `npm run build` / `npm run build:dev` — production / dev-mode build to `dist/`.
- `npm run lint` — ESLint (flat config, `eslint.config.js`).
- `npm run test` — Vitest, single run. `npm run test:watch` for watch mode.
- Single test file: `npx vitest run src/path/to/file.test.ts`
- `npm run preview` — preview the production build locally.

There is no local WordPress or PHP dev command in `package.json` — see `docs/local-dev-setup.md` for standing up the WP/theme side locally (XAMPP/Laragon + MySQL).

## Deployment

`.github/workflows/deploy-hostinger.yml` no longer runs on push: its `push` trigger was removed in commit `3541be4` (2026-10-13) and only `workflow_dispatch` remains, so pushing to `backup` main does not deploy anything (verified: 0 new Actions runs after the 2026-11-15 and 2026-11-20 pushes). Never run it by hand — it would FTP the SPA's `./dist/` over the live WordPress webroot (`.htaccess`, `robots.txt`, `/api/`). Owner rule since 2026-11-15: commit + push to `backup` main after every batch; never push to `origin`.

`scripts/go-live.sh`, `backup.sh`, `rollback.sh`, `import-pages.sh` are for the *separate* WordPress cutover (require WP-CLI and a real server; not runnable locally as-is — `SITE_ROOT` etc. are placeholder paths).

## Frontend architecture (`src/`)

- `src/App.tsx` is the single route table — every page is registered here under `MainLayout` (`src/components/layout/MainLayout.tsx`: Header + Footer + scroll-to-top on navigation).
- `src/lib/routes.ts` — the `ROUTES` constant is the source of truth for paths; prefer it over hardcoded route strings.
- `src/pages/` — one file per route. `src/pages/ourwork/` holds the "Our Work" subsection pages, routed under `/our-work/*`.
- `src/components/layout`, `sections`, `donation`, `ui` — `ui/` is shadcn/Radix primitives (`components.json` controls the shadcn aliases/paths); `sections/` are page-building blocks (Hero, CampaignCards, ImpactStats, NewsGrid, QuickActions, PartnerLogos); `donation/` has the Zakat calculator and donation sidebar/layout.
- `src/lib/blog-api.ts` — typed fetch wrapper for the PHP blog API described below.
- `src/data/` — static content (`appeals.ts`, `faqs.ts`, `news.ts`) not backed by the DB.
- Path alias `@/` → `src/` — defined in `vite.config.ts`, `tsconfig.json`, `vitest.config.ts`, and `components.json`; keep all four in sync if it ever changes.
- Tests live next to nothing in particular — `src/test/` has global setup (`setup.ts`, jest-dom + `matchMedia` mock) wired via `vitest.config.ts`; test files match `src/**/*.{test,spec}.{ts,tsx}`.

## Blog API (`public/api/`)

Custom PHP endpoints (`blog/posts.php`, `blog/categories.php`, `blog/tags.php`, `blog/upload.php`, `login.php`/`logout.php`/`check-auth.php`), using `mysqli` prepared statements against `db-config.php` + `admin-config.php`. This is what `src/lib/blog-api.ts` and `/news` actually call — it is **not** WordPress.

- `public/api/db-config.php` has live production MySQL credentials committed in plaintext, and ships as-is into `dist/`/production. Treat it as sensitive; don't paste its contents into chat or commits unnecessarily.
- `scripts/publish-blog.js` publishes an article against the **live** site (`https://daanfoundation.in`, hardcoded `BASE_URL`) via `login.php` → `posts.php`, reading `ADMIN_PASSWORD` from the root `.env`. It is not a local/dev tool — running it affects production content. Article JSON shape is in `scripts/article-template.json`.

## WordPress migration track (`wp-content/themes/daan-custom/`, this IS live — see above)

A theme built from scratch (`functions.php`, `header.php`/`footer.php`, `page.php`, `single.php`, `archive.php`, `inc/customizer.php`, `inc/blocks.php`, `template-parts/`). `docs/functionality-migration-guide.md` maps each SPA feature to its WP equivalent (Razorpay via WooCommerce, WPForms for contact, Mailchimp/WP Mail SMTP for newsletter/email, `inc/snippets.php` for 80G donation receipts). Other docs worth checking before touching this track: `docs/asset-inventory.md`, `docs/design-tokens.md`, `docs/url-redirect-map.csv`, `docs/security-hardening.md`, `docs/qa-checklist.md`, `docs/post-launch-monitoring.md`, `docs/smtp-config.md`.

The theme's Tailwind CSS is built **separately** from the SPA's — see Known Issues below, this is where it gets confusing.

## `.github/agents/*.md` and design system

Copilot subagents split page-building by concern: `page-coordinator` orchestrates `layout-architect`, `donation-flow`, `content-sections`, and `navigation`. The actual design-system rules (brand colors — orange/amber primary, emerald buttons, slate neutrals; spacing scale; page rhythm: sticky header → hero → alternating sections → dark footer) live in `.github/copilot-instructions.md` — read it before building new page sections, it's the single source of truth for visual conventions regardless of which agent (or Claude) is doing the work.

## Known issues / gotchas

- **`tailwind.config.ts` no longer covers the React app.** Commit `808f343` ("replace Tailwind CDN with local pre-built CSS") repurposed the root `tailwind.config.ts` for the WordPress theme's build: its `content` globs now only scan `wp-content/themes/daan-custom/**`, not `src/**/*.tsx`, and it dropped the shadcn theme extensions (`darkMode`, `container`, `colors`, `fontFamily`, animation keyframes) the React app's components rely on. If Tailwind utility classes look unstyled in a fresh `npm run build` of the SPA, this is almost certainly why.
- **`public/.htaccess` has a WordPress permalink rewrite block** (`RewriteRule . /index.php`) that gets copied verbatim into `dist/` and FTP'd to production. The React build only ships `index.html`, not `index.php` — this can break direct URL loads/refreshes on SPA routes other than `/`.
- **`my-sweet-page-09/` is a git submodule** containing a near-duplicate copy of this same project (same file names, its own `.git`). It's not a subdirectory of the live app — edits belong in the repo root unless you're intentionally updating the submodule.
- **Root-level clutter**: numerous one-off artifacts from prior scrape/debug/backup sessions live at the repo root (`wp-login-result*.html`, `temp_*.txt`, `tmp_*.txt`, `*.BACKUP-*.php`, `*.LIVE-BACKUP.php`, `wp-cookies.txt`, `output.txt`, `.docx`-derived content dumps, a 39MB `II update.zip`). These are not part of the build — don't assume they're referenced anywhere before deleting or editing them. (`ftp_upload.txt`, formerly in this list, has been deleted and gitignored — see "Live site vs. this repo's build pipeline" above.)

## Daily work log — `log.md` (owner rule, 23 Oct 2026)

**Owner rule, 21 Dec 2026:** update `log.md` (and the memory or MD file concerned), commit and push to `backup` main after EVERY command, not only at the end of the day.

At the end of every working day (and before closing any session in which work was done), append that day's entry to `log.md` in the repo root. This applies to every Claude window on this project: the thinking window and each execution window. Never overwrite or rewrite earlier days; only append (if an entry for today already exists, extend it). Format:

```
## YYYY-MM-DD (window: thinking / execution)
- Done: what was changed or decided, with commit IDs, prompt numbers and live URLs
- Verified: what was checked live and the result
- Owner actions: what the owner did, or still has to do
- Open / next: pending items and the next step
- Risks / notes: anything a future session must know
```

Keep it factual and specific (numbers, commits, file paths). Never put secrets, passwords, tokens or donor personal data in it. Commit `log.md` (and `CLAUDE.md` when it changes) by explicit path. If the session ends before the day does, write the entry anyway. Full audit details stay in `reports/full-site-audit-2026-10-13/` (gitignored); the log only points to them.
