# Keyword ka roz ka kaam (owner, 27 Dec 2026)
Lakshya: har zaroori sawaal par Google aur AI me Daan Foundation dikhe. Jahan kamzor, wahan kaam.

## Files
- LIST.md: padhne wali list, importance ke kram me (apne aap banti hai). keywords.csv: poora data, Excel me khulti hai.
- master-source.txt: naya keyword yahan jodo (sahi product, bhasha, irada ke neeche), phir build.
- scripts/seo/: build_keywords.py, keyword_day.py, import_gsc.py, check_bing.py.

## Kram kaise bana
Irada (3 abhi dena hai, 2 kaise/kitna, 1 jaankari) x 10 + Google India ke sujhav (0-5) + Bharat ka donor pakka (5) + Search Console me pehle se dikhe (0-3) + mausam (iftar 2, kambal 1). Search ki asli ginti (volume) hamare paas nahi; ye kram anumaan hai.

## Roz ka kaam (8 keyword)
1. `python -X utf8 scripts/seo/keyword_day.py next` : aaj ke 8, link ke saath.
2. Har link owner ke Chrome me ek-ek karke kholo, beech me 20 second ya zyada. Captcha ya 403 aaye to usi waqt ruko, chakma mat do, bache hue kal. (27 Dec: 12 ke baad rok lagi.)
3. Dekho: hum kis jagah (alag site ginkar), AI Overview me "Daan Foundation" hai ya nahi, upar kaun hai.
4. `keyword_day.py save NO JAGAH AI [PAGE]` (JAGAH number ya nahi; AI haan/nahi/none).
5. Kamzor ho to niche ki table se ek kaam chuno aur "Kaam ki list" me likho. Live badlav sirf niyam ke hisaab se.
6. log.md, commit, push. Owner ko 5 line.
Pehla chakkar 28 Dec 2026 se 28 Jan 2027 (256 keyword). Phir tier 1 har mahine dobara. Kisi din window na khule to agle din wahi 8 aage badhte hain.

## Search Console (sabse pakka)
Owner har Somvar export de: Performance > Last 28 days > Export. `import_gsc.py ZIP`, phir `build_keywords.py`. Data 2 din peeche rehta hai. "Last 3 months" me chhota sudhaar chhup jata hai, isliye 28 din.

## AI (ChatGPT, Perplexity)
Hafte me ek baar, tier 1 ke 5 sawaal owner ke login wale app me; login na ho to "nahi jaancha" likho.

## Kamzor ho to kya
| Haal | Kaam |
|---|---|
| Page hai, jagah 11-20 | Andar ke link, FAQ me wahi sawaal; title badalna sirf SEO Phase + owner ki haan (D-082b) |
| Page hai, 20 ke baad | Upar ke 3 page se tulna (kya jawab chhoota), phir Bhartiya sansthaon se link |
| Page hi nahi | KEYWORD-MAP dekho, article window ke liye order; ek irada = ek page |
| Google me hain, AI me nahi | Pehle paragraph me seedha 2 line ka jawab, asli number, FAQ |

## Nahi karenge
Sheher ke nakli page, "near me", 80G/tax, videsh, zakat/sadaqah ke daan-page (niyam), ek irade par do page. Kannada, Telugu, Tamil wagairah ke page tabhi jab us bhasha ka jaankar jaanch le: machine ki galat bhasha bharosa todti hai.

## Haal, 27 Dec 2026 (256 keyword)
Pata: 62. Pehla page 32, 20 ke baad 24, nahi 6. Baaki 194 ka pata roz ki jaanch se chalega.
Nichod: jaankari wale sawaal par hum pehle page par, par "donation / pay / in india" wale paisa wale sawaal par 30-70 par.
| Kram | Page | Kamzor sawaal | Pehla kaam |
|---|---|---|---|
| 1 | /ramadan/ | iftar donation ~35, iftar meals donation ~53, donate iftar meal ~50 | Ramadan lagbhag 8 Feb: abhi se |
| 2 | /ration-kit-distribution-india/ | ration kit donation ~35 (86 baar dikhe) | "donate ration kit" par 1; hub ko link |
| 3 | /product/community-kitchen/ | food donation in india ~44, food donation india ~31, food charity india ~21 | guide 8164 (6 Jan) se link |
| 4 | /kaffarah/ | kaffarah donation ~43, pay kaffarah ~56, donate kaffarah ~52 | andar ke 15 lekh se link |
| 5 | /donate/ | donate india ~22, online donation india ~39, donations in india ~56 | bahar ke link zaroori |
| 6 | /rashan-kit-daan/, /garibon-ko-khana-khilana/, /kambal-daan/ | राशन दान, गरीबों को खाना, कंबल दान | Naya lekh NAHI: teeno irade ke page pehle se hain (kambal par owner ka faisla 15 Dec). Inhi ke title me Hindi shabd, SEO Phase me, owner ki haan se |

### Roz ki jaanch, 28 Dec 2026 (8 keyword, koi rok nahi)
- Pehle 3 me: iftar donation 2, pay kaffarah 2, kaffarah donation 2, iftar meals donation 2, ration kit donation 2, donate iftar 3. AI jawab me naam: 7 of 8.
- Dhyan: owner ke login wale Chrome me dekha; Search Console ka 3 mahine ka ausat inhi par 35-56 hai. Asli sudhaar 4 Jan ke 28 din wale export se pakka karna.
- Kaam: "kambal daan" (pehle page par nahi, AI me naam nahi): 27 Dec ko indexing maangi hai; 4 Jan ko dobara dekho. Tab bhi na ho to /kambal-daan/ ke shuru me 2 line ka seedha jawab, owner ki haan se.
- Kaam: "ration kit" (akela shabd): upar dukaanein aur bechne wale; AI me naam hai. Abhi kuch nahi, "donate ration kit" par zor.

### Roz ki jaanch, 30 Dec 2026 (8 poore)
- 9 "ration kit for donation": 2, AI ke dikhne wale hisse me naam nahi (jawab poora khola nahi gaya, agli baar kholna). 10 "food donation ngo": pehle page par nahi, AI me nahi. 11 "sponsor iftar": 7, AI me naam hai.
- Shaam ko baaki 5 bhi ho gaye (captcha nahi aaya): 12 "donate iftar meal" 2 (home page), AI me sabse pehla naam. 15 "donate kaffarah" 3, AI me naam aur Rs 2,400. 13 "ramzan ration kit", 14 "food donation in india", 16 "donations in india": pehle page par nahi, AI me nahi.
- 13 me upar dukaanein, reels aur bechne wale hain (kharidne wala sawaal): abhi kuch nahi. 14 aur 16 me bade naam (Feeding India, Akshaya Patra, Give.do): bahar ke link aur 6 Jan wale guide 8164 se kaam. AI jawab wahan 80G aur bade ankde dekhta hai.
- 29 Dec ko jaanch nahi hui.

## Hafte ka hisaab (Google, sab sawaal)
| Hafta | Click | Dikhe |
|---|---|---|
| 26 Sep-2 Oct | 41 | 1,640 |
| 14-20 Nov | 38 | 1,920 |
| 28 Nov-4 Dec | 41 | 3,932 |
| 5-11 Dec | 41 | 7,349 |
| 12-18 Dec | 59 | 6,332 |
| 19-25 Dec | 54 | 6,424 |
Index page: 4 Oct 56, 21 Dec 133.
