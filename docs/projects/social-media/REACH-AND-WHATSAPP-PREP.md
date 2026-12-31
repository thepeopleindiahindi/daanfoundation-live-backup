# Reach and WhatsApp: findings and preparation (31 December 2026)
Status: research only. Nothing installed, no setting changed, no message sent. Each step below waits for the owner's haan.

## A. Reach (Facebook, Instagram, YouTube)
**No setting or script makes reach jump.** Settings only remove obstacles; watch time and shares decide.

Our accounts, read on 31 Dec:
- Instagram: 7 followers, professional (non-profit), public. Account Status: "You don't have limits to your account reach". On: tags from everyone, story shares, posts to stories, reposts, suggestions on profiles, photos in search engines. Off: Website embeds.
- Facebook: 63 followers; last 30 days about 2K views (+58%), 102 engagements, 6 follows. Page recommendation status not found in the browser: check in the app.
- YouTube: 1 subscriber, 0 videos.

Prepared changes (need haan):
1. Instagram name field: "Daan Foundation | Ration Kit & Food NGO" (search reads the name; handle stays).
2. Instagram Website embeds: On.
3. Bio: website and WhatsApp links (phone app only, owner).
4. Phone app: Settings > media quality > upload at highest quality, if shown.
5. YouTube: upload the ready Shorts from the hub (YouTube/ folder); related video on each Short; audience "not made for kids".
6. Collab posts with friendly pages; owner and team share each day's best reel on WhatsApp status.
7. Reply to every comment in the first hour; one real question per caption. No "like and share" bait.
Later: Trial Reels (test on non-followers) reported from 200 followers for professional accounts (secondary sources).

GitHub:
| Repo | What | Decision |
|---|---|---|
| social-media-skills/skills (744 stars, MIT) | 106 skill texts, incl. instagram-growth, facebook-strategy, youtube-shorts | Best. Do not install all; publishing goes through a third service (WoopSocial). Take the ideas into .claude/skills/daan-social |
| blacktwist/social-media-skills (733, MIT) | writing and analysis | Not needed besides ours |
| adityaarsharma/youtube-marketing-skills (116, MIT) | YouTube analytics + titles, needs Google keys | Later, when the channel has videos |
| ScrapeCreators/social-media-research-skills (10.4K, MIT) | competitor research, paid key | No for now |
| Follow/like/comment bots | fake growth | Never (account loss) |

## B. WhatsApp from Claude Code
| Way | Example | Decision |
|---|---|---|
| Official Meta Cloud API | tkhattar14/whatsapp-business-mcp, FredShred7/whatsapp-mcp-server (small projects, MIT) | YES, but with our own small script on graph.facebook.com, like scripts/social/meta_post.py; no unknown code near donor data |
| WhatsApp Web based | lharries/whatsapp-mcp (7.1K), WAHA, GOWA, bulk senders | NO: against WhatsApp's terms, the number can be banned; ours is linked to the Page and donors |

Official rules:
- Contact only people who gave their number AND agreed to messages (WhatsApp Business Messaging Policy). Stop on request.
- First message = template approved by Meta; free text only within 24 hours of the person's last message.
- New business: 250 people per 24 hours, then 2,000 and more (Meta docs).
- Price India: utility Rs 0.115, marketing Rs 0.8631 per delivered message + 18% GST (secondary sources quoting Meta's card; confirm in the account).
- The number now used in the WhatsApp Business app can also be used by API only through a Meta partner (Meta docs). Without a partner: a separate new number.

Prepared plan (needs haan):
1. New SIM/number used only for this. 2. Owner adds the WhatsApp product to the Meta app "Daan Social", verifies the business, adds card and token himself. 3. Templates in simple English (D-112), desk check. 4. Script: sheet > check numbers, duplicates, consent column > test to the owner > one by one with a ledger, so nobody gets it twice > stop list. 5. Consent line on the donation form (execution window).
Free step until then: sheet > a private page with one "Send" button per person (wa.me with ready text); a person presses Send.
