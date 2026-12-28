E-1228-B: short link daanfoundation.in/whatsapp/ (D-111, owner, 28 Dec 2026)

Why: every Facebook and Instagram post must lead to our website and our WhatsApp, and the phone number must not be written in posts. So we need one short link of our own. /whatsapp/ is 404 today: no old URL or ranking is touched. The owner orders this new redirect by pasting this prompt.

Make:
- https://daanfoundation.in/whatsapp and /whatsapp/ -> one hop, status 302 (not 301), to https://wa.me/ + the site's WhatsApp number (same number the site already uses; take it from the existing setting, do not type it a second time if a setting exists), with this ready text, URL-encoded:
  Hello, I saw your post and want to know more about Daan Foundation.
- Header X-Robots-Tag: noindex, and no page cache for this URL. Not in the sitemap, no page or menu item, no link added on the site.
- Query strings (utm_...) must not break it.
- Put it in our own plugin or theme code, not in .htaccess, unless there is a clear reason.

Check:
- /whatsapp/ was really unused (no page, post, slug or redirect of that name). If it is used, stop and tell the owner.
- curl both forms, with and without ?utm_source=facebook: one hop, 302, right number and text. Home, /contact/, /water/ and /donate/ behave as before. php -l; backup on server and PC; md5 live = repo.
- Block Analytics in browser tests.
- Desk: QUICK-CHECK. log.md, commit by path, push to backup main.

Report in simple Roman Hinglish, with the rollback line.
