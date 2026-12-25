import html,io,sys
from data import *
e=html.escape
def q(f): return ('%g'%f)
OPEN=['/kaffarah/ ke hero ke liye photo, aur asli blanket ki 1-2 photo (bina chehre). Blanket page par abhi lihaf ki photo hai.',
'Home par "One ration kit, one family\'s month" likha hai. Kya 20 kg ki kit sach me ek parivar ka mahina chalati hai? Record nahi mila, isliye naye text me "mahina" nahi likha.',
'Ab tak kitni ration kit, lihaf aur blanket di gayi, iska pakka number ho to bhejein. Website ke orders me ye ginti bahut chhoti hai, isliye koi number nahi likha.',
'/appeals/ ki meta description badalni hai ya nahi (alag haan).']
rows=''.join(f'<a class="r" href="#{p["key"]}"><b>{e(p["name"])}</b><span class="bar"><i style="width:{sc(p["new"])*10}%"></i><u style="width:{sc(p["old"])*10}%"></u></span><span class="n">{q(sc(p["old"]))} → {q(sc(p["new"]))}</span><span class="n">{p["rules"]}</span></a>' for p in P)
def pair(w,o,n):
    c=' class="none"' if o==NONE else ''
    return f'<div class="pair"><h3>{e(w)}</h3><div class="old"><small>Purana</small><p{c}>{e(o)}</p></div><div class="new"><small>Naya</small><p>{e(n)}</p></div></div>'
secs=''.join(f'<section id="{p["key"]}"><h2>{e(p["name"])}</h2><p class="meta"><a href="https://daanfoundation.in{e(p["url"].split(" ")[0])}">{e(p["url"])}</a><span>Rules {p["rules"]}/10</span><span>Convincing {q(sc(p["old"]))} → {q(sc(p["new"]))}</span></p><p>{e(p["why"])}</p>'+''.join(pair(*b) for b in p['blocks'])+(('<ul class="todo">'+''.join(f'<li>{e(t)}</li>' for t in p['todo'])+'</ul>') if p['todo'] else '')+'</section>' for p in P)
nav=''.join(f'<a href="#{p["key"]}">{e(p["name"])}</a>' for p in P)+'<a href="#order">Kaffarah: "order" ki jagah</a>'
H=f'''<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daan product pages v2</title>
<meta name="claude:search" content="Review and copy preview for Daan Foundation donation pages. Shows a score for each page and the current text beside the proposed text, section by section, plus a list of kaffarah wording changes. An old and new copy comparison in orange and white.">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;800&display=swap">
<style>:root{{color-scheme:light dark;--bg:light-dark(#fff,#17110d);--ink:light-dark(#1f2937,#f3ebe4);--soft:light-dark(#fff3e8,#2b1d13);--grey:light-dark(#f1f1f1,#25211e);--mut:light-dark(#57606c,#b9aca1);--o:light-dark(#c2410c,#fb9a5b);--line:light-dark(#dcdcdc,#463a31)}}
:root[data-theme=light]{{color-scheme:light}}:root[data-theme=dark]{{color-scheme:dark}}*{{box-sizing:border-box;min-width:0}}html{{scroll-padding-top:16px}}
body{{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 "Open Sans",Arial,sans-serif;overflow-x:clip}}
header{{background:#b93c09;color:#fff}}header a{{color:#fff}}.w{{max-width:1180px;margin:auto;padding:0 max(4vw,16px)}}header .w{{padding-block:36px 30px}}h1{{font-size:clamp(30px,5vw,46px);line-height:1.08;margin:0 0 12px;font-weight:800}}header p{{max-width:66ch;margin:0}}
h2{{font-size:26px;line-height:1.2;margin:0 0 6px;font-weight:800}}h3{{font-size:15px;margin:0;grid-column:1/-1;color:var(--o)}}
.r{{display:grid;grid-template-columns:minmax(0,15em) minmax(0,1fr) 6.5em 3em;gap:14px;align-items:center;padding:9px 0;border-bottom:1px solid var(--line);color:inherit;text-decoration:none}}.r:hover b{{text-decoration:underline}}.r b{{font-weight:600}}.n{{font-variant-numeric:tabular-nums;white-space:nowrap}}
.bar{{position:relative;height:18px;background:var(--grey);border-radius:4px;overflow:hidden}}.bar i,.bar u{{position:absolute;inset:0 auto 0 0}}.bar i{{background:light-dark(#fdba8c,#8a4318)}}.bar u{{background:var(--o)}}.hd{{color:var(--mut);font-size:14px}}
nav{{display:flex;gap:8px;overflow-x:auto;padding-block:20px}}nav a{{flex:none;padding:10px 14px;border-radius:99px;background:var(--soft);color:var(--ink);text-decoration:none;font-size:14px}}
section{{padding-block:34px;border-top:1px solid var(--line)}}.meta{{display:flex;flex-wrap:wrap;gap:4px 20px;margin:0;color:var(--mut);font-size:14px}}.meta a{{color:var(--o);overflow-wrap:anywhere}}
.pair{{display:grid;grid-template-columns:1fr 1fr;gap:8px 14px;margin:20px 0}}.old,.new{{padding:14px 16px;border-radius:10px;background:var(--grey)}}.new{{background:var(--soft)}}.pair p{{margin:2px 0 0;overflow-wrap:break-word}}.old p{{color:var(--mut)}}.none{{font-style:italic}}small{{font-size:13px;font-weight:600}}
.todo,ol{{padding-left:22px}}li{{margin:6px 0;max-width:75ch}}@media(max-width:640px){{.pair{{grid-template-columns:1fr}}.r{{grid-template-columns:minmax(0,1fr) auto auto;gap:4px 12px}}.r .bar{{grid-column:1/-1;grid-row:2}}}}</style></head><body>
<header><div class="w"><h1>Daan ke product pages: purana aur naya text</h1><p>Site par kuch nahi badla. Sabhi {len(P)} pages ka Convincing score 8 se kam nikla. Neeche har page ka purana aur naya text saath me hai. Tareekh: 25 December 2026.</p></div></header>
<main class="w"><nav aria-label="Pages">{nav}</nav>
<p class="hd">Convincing /10: gehra rang = abhi, halka rang = naye text ke baad (desk ka andaza). Aakhri number = Rules /10.</p>{rows}
<h2 style="margin-top:34px">Owner se chahiye</h2><ol>{''.join(f"<li>{e(o)}</li>" for o in OPEN)}</ol>
<p>Jahan "₹1,586", "₹60" jaise daam hain, wo live page par setting se aayenge. Ramadan ke liye kitchen wali lines ka iftar wala roop live karte waqt banega. H1, URL, title aur Qur'an/fatwa ke shabd nahi badalte.</p>
{secs}<section id="order"><h2>Kaffarah: "order" aur "donation" ki jagah "your kaffarah"</h2><p>Sirf donor ko dikhne wale shabd. Staff screen, Telegram aur MIS waise hi rahenge. N = number.</p>{''.join(pair(*x) for x in ORD)}<ul class="todo"><li>6812 ka SEO title "Kaffarah (Qasam) Donation, ₹2,400" me bhi "Donation" hai. Title nahi chheda; badalna ho to alag se kahein.</li></ul></section></main></body></html>'''
io.open('index.html','w',encoding='utf-8',newline='\n').write(H)
m='''# Review: product aur donation pages, "Convincing" (E-1226-K, D-098)

- Tareekh: 2026-12-25
- Window: execution
- Kya: %d live pages, owner ke naam liye hue (D-098, D-098a). Sirf review aur draft; live kuch nahi badla.
- Checklist: checklists/donation-page.md + 8 "Convincing" sawaal (prompt E-1226-K)
- Chhode gaye (301): fitrana-ration-kit, ration-kit-interest-money, sadaqah, sadaqah-jariyah, bank-interest, education-aid.
- Tareeka: Convincing = 8 sawaal, har ek 0 / 0.5 / 1, kul x 1.25 = /10. "Naya" score desk ka andaza hai, naapa hua nahi.
- Preview (purana | naya): docs/drafts/e1226k/index.html

## Score
| Page | Rules /10 | Convincing abhi | Naye text ke baad (andaza) |
|---|---|---|---|
'''%len(P)+''.join(f'| {p["url"]} | {p["rules"]} | {q(sc(p["old"]))} | {q(sc(p["new"]))} |\n' for p in P)
m+='\n## 8 sawaal, page ke hisaab se (abhi)\n| Page | '+' | '.join(CR)+' |\n|---'+'|---'*8+'|\n'+''.join(f'| {p["name"]} | '+' | '.join(q(x) for x in p['old'])+' |\n' for p in P)
m+='\n## Har page\n'+''.join(f'### {p["name"]} ({p["url"]})\n- RULES: {p["rn"]}\n- Convincing: {p["why"]}\n'+''.join(f'- Baaki kaam: {t}\n' for t in p['todo'])+'\n' for p in P)
m+='''## Saare pages me ek jaisi kami
- Trust line button ke paas lagbhag kahin nahi ([donation-page 6](../principles/donation-page.md)).
- Button par sirf "Donate" ([buttons-and-cta 1](../principles/buttons-and-cta.md)).
- Pehla para sanstha ya process ka, ek insaan ka nahi ([donor-psychology 1](../principles/donor-psychology.md)).
- Donor ko baad me kya milega, ye step 4 me chhupa hai ([donor-psychology 3](../principles/donor-psychology.md), [trust-and-honesty 2](../principles/trust-and-honesty.md)).
- Asli ginti (kitni kit, lihaf, blanket di gayi) kahin nahi. Website ke completed orders me ginti bahut chhoti hai, isliye koi number nahi likha.
- Purani galti (scope se bahar, nahi chheda): home ke "Serving Humanity" para me "feeds 100-120 people every day" ke saath "outside Ramadan" nahi.

## Naye text ki Rules jaanch
Koi "buy/order", 80G, NRI, jhoothi urgency, gadha naam ya nayi ginti nahi. Kitchen "every day" ke saath "outside Ramadan". Kit aur lihaf ke wazan ke saath ±2% (D-097c). Update mail ke saath "for most donations". Paise ka istemal Terms 20.2 / 20.3 se.

## Owner se chahiye
'''+''.join(f'{i}. {o}\n' for i,o in enumerate(OPEN,1))+'\n## Faisla\nDesk sujhav deti hai; aakhri faisla owner ka. Owner ki "haan" ke bina kuch live nahi.\n'
io.open('../../../psychology-desk/reviews/2026-12-26-product-pages-convincing.md','w',encoding='utf-8',newline='\n').write(m)
for p in P: print(p['key'],p['rules'],sc(p['old']),sc(p['new']))
