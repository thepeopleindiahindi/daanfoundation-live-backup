# Google aur AI me hum kahan hain (27 Dec 2026)
Tareeka: Google, India-wide setting (gl=in, pws=0, uule=India), owner ke Chrome se. Jagah = page par dikhe result ka kram, ek din ka number, badalta rehta hai. 12 sawaal ke baad Google ne jaanch rok di (403); captcha nahi chhua. GSC ka access is account se nahi.

| Sawaal | Google | AI Overview me hum |
|---|---|---|
| donate ration kit | 1 | haan, pehla naam |
| monthly ration sponsorship for poor family | 1 | haan |
| iftar donation india | 1 | haan |
| ration donation | 6 | haan |
| ration daan | 6 | haan |
| ration kit price | 6 | nahi |
| donate food online india | nahi | nahi |
| blanket donation india | nahi | nahi |
| sponsor a family in india | nahi | nahi (upar child sponsorship wale bade NGO) |
| garib ko ration dena hai | nahi | nahi (sarkari ration ki khabrein) |
| राशन दान करना है | nahi | nahi |
| garib ko khana khilana hai donate | nahi | nahi |
| ration dena hai (Amroha/account ke asar ke saath) | web list ke dekhe hisse me nahi | haan, pehla naam |

12 me 6 pehle page par, 5 AI me. 
Bing/DuckDuckGo: "donate ration kit india" par 2 aur 4. ChatGPT aur Perplexity ke jawab nahi dekhe (Perplexity ne login maanga). Claude ki apni web search ke 3 sawaalon me hum nahi aaye.

## Kyon nahi aate
1. "ration dena hai" ko Google sarkari ration card samajhta hai, isliye web list me sarkari site aur khabar.
2. Hindi me sirf /rashan-kit-daan/ hai; title Roman me aur "rashan" likha hai, "ration dena" nahi. Devanagari title wala koi page nahi.
3. "donate food online", "blanket donation": Akshaya Patra, Milaap, Give jaise bade naam; hamare page hain par bahar se link kam (national-seo-plan Phase 3).
4. Google/AI purana daam ₹1,536 aur 18 kg dikhate hain. Site ke 174 page me 1,536 ab kahin nahi. Google ko dobara padhwana hai.

## Technical
- robots.txt, llms.txt, canonical, index: theek. OAI-SearchBot, ChatGPT-User, PerplexityBot, ClaudeBot naam se jaanch: 200.
- GPTBot aur meta-externalagent naam se: 429, robots.txt aur photo par bhi, yaani Hostinger server par, hamare code me nahi. Asli OpenAI IP se jaanch nahi ho sakti. GPTBot OpenAI ka training bot hai; ChatGPT search ka bot (OAI-SearchBot) khula hai. Hostinger kehta hai Meta/AWS/Microsoft wali server seema ek site ke liye band nahi hoti; GPTBot ka naam wahan nahi, isliye support se poochhna hai.
- bingbot/Googlebot ka nakli naam: 403 (nakli bot ki pehchaan lagti hai). Asli Bing hamare page list karta hai.
- IndexNow chalu. 27 Dec ko 7 page dobara bheje (home, ration product, hub, ration FAQ, rashan-kit-daan, monthly sponsorship, blanket): jawab 200.

## Kaam ki list
| Kya | Kaun | Kab |
|---|---|---|
| GSC: Request indexing /product/ration-kit-donation/ aur /ration-kit-distribution-india/ | owner | HO GAYA 27 Dec (dono pehle se index the, dobara request ki) |
| Hostinger support ko message | owner | HO GAYA 27 Dec, jawab neeche |
| Naya page "Sponsor a Family" (docs/drafts/FAMILY-PLAN-PAGE.md) | is window se | owner ki haan |
| Hindi lekh, Devanagari title: "राशन दान कैसे करें" (keyword: राशन दान) | article window | owner ki haan |
| /rashan-kit-daan/ ka title "ration dena" ke hisaab se | SEO phase, owner ki haan (D-082b) | |
| /garibon-ko-khana-khilana/ (7786): title pehle se sahi; andar ke link aur baahri link | SEO phase | |
| "donate food online in india" guide (8164) | pehle se 6 Jan | |
| Bharat ki sansthaon se link (Darpan profile, listing) | owner + thinking | har mahine 2 |
| Dobara naap, yahi 13 sawaal | 26 Jan 2027 | |

## Hostinger ka jawab (27 Dec, owner ne bheja)
429 server ki saanjhi seema hai, GPTBot par bhi. CDN is domain par band hai; robots.txt sahi hai. Ek site ya plan ke liye chhoot nahi milti; wo VPS ka raasta batate hain. Unki gehri jaanch ka doosra sandesh baaki.
Salah: sirf iske liye VPS nahi. GPTBot training ka bot hai; search wale bot khule hain. Mudda band, jab tak doosra sandesh kuch naya na kahe.
