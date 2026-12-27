# Social posts bina Chrome ke (Meta ka apna API)
Tool: scripts/social/meta_post.py (hamara, sirf graph.facebook.com se baat karta hai). Naqli server par test pass, 2026-12-27. Asli Meta par abhi nahi chala: token chahiye.

## Owner ke kadam (ek baar)
1. developers.facebook.com/apps/creation: app banao, naam "Daan Social". Use cases: "Manage everything on your Page" aur "Manage messaging and content on Instagram". Business: Daan wala portfolio.
2. App > use case > Permissions: pages_show_list, pages_read_engagement, pages_manage_posts, instagram_basic, instagram_content_publish. (Baad me comments/analysis ke liye: pages_manage_engagement, read_insights, instagram_manage_comments, instagram_manage_insights.)
3. App settings > Privacy policy URL (hamari site ka), phir app ko Live karo. Development mode me post sirf app ke logon ko dikhti hai (Meta docs, App Modes).
4. Business settings > System users: ek system user banao, use Page, Instagram account aur app do, phir token banao (upar ki permissions, expiry "never").
5. Apne terminal me: `python scripts/social/meta_post.py setup`, token wahin paste karo. Token chat, git ya log me KABHI nahi. File: C:/Users/DELL/.daan-social/meta.json.

## Uske baad (Claude)
`check` > `plan` > ek test post `fb --go`, dekhna ki public hai > poora hafta.
Instagram API me schedule nahi hota: `ig --go` ko 09:00 aur 19:00 par chalna padta hai. PC band ho to nahi chalega, isliye server cron chahiye (execution window, owner ki haan). Tab tak Instagram Business Suite se.
28 Dec-5 Jan ki posts done.json me darj hain, isliye tool unhe dobara nahi bhejega.

## GitHub par kya mila (27 Dec)
- thenavidm/facebook-mcp-cli: official API, Facebook schedule karta hai; 4 star, account Sept 2026 ka. thenavidm/instagram-mcp: Instagram, schedule nahi.
- jlbadano/ig-mcp (224 star): sirf Instagram.
- gitroomhq/postiz-app (44,582 star): poora scheduler, par apna server chahiye.
- Hao0321/claude-skill-social-post (951 star): khud Chrome se chalta hai.
Install kuch nahi kiya: in sab me bhi yahi app + token lagta hai, aur token kisi aur ke code ko dena padta.
