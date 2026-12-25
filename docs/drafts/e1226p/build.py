import html,io,re,sys,os
from data import *
LIVE=sys.argv[1]; e=html.escape; q=lambda f:'–' if f is None else '%g'%f
sc=lambda v:None if v is None else round(sum(v)*1.25+1e-9,1)
# 1) every old text must be on the live page; 2) rule scan of every new text
nz=lambda s:re.sub(r'[\s‘’]+',lambda m:"'" if re.search('[‘’]',m[0]) else ' ',s).strip().lower()
raw=lambda f:open(os.path.join(LIVE,f),encoding='utf-8').read()
home=raw('home.html'); hf=re.sub(r'\s+',' ',html.unescape(re.sub('<[^>]+>',' ',home)))
fr=open('../../../wp-content/themes/daan-custom/front-page.php',encoding='utf-8').read()
bad=0
for p in P:
    t=nz(re.sub(r'\s+',' ',raw(p['f']+'.txt')) if p['f'] else hf)
    for w,o,n in p['blocks']:
        if o!=NONE:
            for s in o.split('…'):
                s=nz(s)
                if s and s not in t and s not in nz(hf) and s not in nz(re.sub(r'\s+',' ',fr)): bad+=1; print('OLD NOT LIVE',p['key'],w,'|',s[:110])
        if n.startswith('('): continue
        sec=p['key'] in('ramadan',)
        for k,r in {'D-100':r'\b(sadaqah|zakat|kaffarah|fidya|fitrana|allah|amanah|hadith|qur|prophet|islamic|roza|eid)\b','D-101':r'(?=.*kitchen)(?=.*(iftar|ramadan))','big':r'hunger-free|no one|every single|across india|buy a|purchase|month of|for weeks|abroad|NRI'}.items():
            if re.search(r,n,re.I): print('RULE',k,p['key'],w,'|',n[:120])
print('old checks failed:',bad)
OPEN=['/where-we-work/: South India ke 5 rajya aur Moradabad, Sambhal, Rampur me sach me kaam hua hai? Saboot na ho to naam hatenge.',
'Footer ka QR: rakhna hai (receipt nahi milti) ya hatana? Terms 40G abhi sirf checkout wale QR ko sahi maanta hai.',
'/orphan-sponsorship/ se hadith hatani hai (D-100)? Aur H1 "Sponsor an Orphan" ko "Orphan Sponsorship (Planned)" karna hai?',
'/our-work/annual-report/: saal ka asli hisaab (kharch, kitne khane, kitni kit) de sakte hain?',
'/our-work/community-trust/ ke 13 logon ki pehchaan aur ijazat pakki hai? "Chhoti Aapa" do pages par alag tarah se hain.',
'Refund: "2 business days" ya "2 days"? Page aur Terms alag kehte hain.',
'Neeche ki 8 title/meta: kaun si badlun? Har ek par alag haan.']
gs=[]; [gs.append(p['g']) for p in P if p['g'] not in gs]
def row(p):
    o,n=sc(p['old']),sc(p['new']); bar='' if o is None else f'<i style="width:{n*10}%"></i><u style="width:{o*10}%"></u>'
    return f'<a class="r" href="#{p["key"]}"><b>{e(p["name"])}</b><span class="bar">{bar}</span><span class="n">{q(o)} → {q(n)}</span><span class="n">{p["rules"]}</span></a>' if o is not None else f'<a class="r" href="#{p["key"]}"><b>{e(p["name"])}</b><span class="hd">sirf Rules aur saaf bhasha</span><span class="n">–</span><span class="n">{p["rules"]}</span></a>'
def pair(w,o,n):
    c=' class="none"' if o==NONE else ''; d=' class="none"' if n.startswith('(') else ''
    return f'<div class="pair"><h4>{e(w)}</h4><div class="old"><small>Purana</small><p{c}>{e(o)}</p></div><div class="new"><small>Naya</small><p{d}>{e(n)}</p></div></div>'
gid=lambda g:'g'+str(gs.index(g)+1)
table=''.join(f'<h3 class="gh">{e(g)}</h3>'+''.join(row(p) for p in P if p['g']==g) for g in gs)
def sect(p):
    u=f'<a href="https://daanfoundation.in{p["url"]}">{p["url"]}</a>' if p['url'].startswith('/') else f'<span>{e(p["url"])}</span>'
    return f'<section id="{p["key"]}"><h3 class="pn">{e(p["name"])}</h3><p class="meta">{u}<span>Rules {p["rules"]}/10</span>'+(f'<span>Convincing {q(sc(p["old"]))} → {q(sc(p["new"]))}</span>' if p['old'] else '')+f'</p><p><b>Kami:</b> {e(p["why"])}</p><p><b>Niyam:</b> {e(p["rn"])}</p>'+''.join(pair(*b) for b in p['blocks'])+('<ul>'+''.join(f'<li>{e(t)}</li>' for t in p['todo'])+'</ul>' if p['todo'] else '')+'</section>'
body=''.join(f'<h2 class="g" id="{gid(g)}">{e(g)}</h2>'+''.join(sect(p) for p in P if p['g']==g) for g in gs)
nav=''.join(f'<a href="#{gid(g)}">{e(g)}</a>' for g in gs)+'<a href="#facts">Bina saboot</a><a href="#seo">Title / meta</a>'
css=re.search(r'<style>(.*?)</style>',open('../e1226k/index.html',encoding='utf-8').read(),re.S)[1]
css=css.replace('h3{font-size:15px;margin:0;grid-column:1/-1;color:var(--o)}','h4{font-size:15px;margin:0;grid-column:1/-1;color:var(--o)}.gh{font-size:17px;margin:26px 0 4px}.pn{font-size:24px;line-height:1.2;margin:0 0 6px}.g{font-size:32px;margin:0;padding:40px 0 14px}nav{position:sticky;top:0;background:var(--bg);z-index:1;padding-block:10px}').replace('scroll-padding-top:16px','scroll-padding-top:76px')
li=lambda a,t='ul':f'<{t}>'+''.join(f'<li>{e(x)}</li>' for x in a)+f'</{t}>'
low=[p for p in P if p['old'] and sc(p['old'])<8]
H=f'''<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daan donor pages v2</title>
<meta name="claude:search" content="Copy review for the Daan Foundation website: home sections, menu, footer and every page linked from them. Shows a score for each page and the current text beside the proposed text, then unproven facts and title suggestions. An old and new text comparison in orange and white.">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;800&display=swap"><style>{css}</style></head><body>
<header><div class="w"><h1>Donor jahan-jahan pahunchta hai: purana aur naya text</h1><p>Site par kuch nahi badla. Home ke {sum(p["g"]=="Home" for p in P)} hisse, menu, footer aur unse khulne wale pages dekhe. Jin {len([p for p in P if p["old"]])} par Convincing score laga, unme {len(low)} abhi 8 se kam hain. Tareekh: 25 December 2026.</p></div></header>
<main class="w"><nav aria-label="Hisse">{nav}</nav><h2>Aapse chahiye</h2>{li(OPEN,'ol')}
<h2 style="margin-top:34px">Score</h2><p class="hd">Convincing /10: gehra rang = abhi, halka rang = naye text ke baad (desk ka andaza, naapa hua nahi). Aakhri number = Rules /10.</p>{table}
<p>Naye text me ₹60, ₹91, ₹385, ₹450 aur ₹1,586 live page par setting se aayenge. URL aur title nahi badalte. (Bracket) me likhi baat hidayat hai, page ka text nahi.</p>
{body}<h2 class="g" id="facts">Bina saboot ki baatein</h2><p>Inka record mujhe nahi mila. Saboot dein to rahengi, warna naye text me nahi hain.</p>{li(UNPROVEN)}
<h2 class="g" id="seo">Title aur meta ke sujhav</h2><p>Kuch nahi badla. Har ek par aapki alag haan chahiye.</p>{li(SEO)}
<h2 class="g">E-1226-K ke 14 pages, dobara jaanch</h2>{li([a+': '+b for a,b in RECHECK])}</main></body></html>'''
io.open('index.html','w',encoding='utf-8',newline='\n').write(H)
m='''# Review: donor ke raaste ke sab pages (E-1226-P, D-098c)

- Tareekh: 2026-12-25
- Window: execution
- Kya: home ka har hissa, header/menu/footer, aur unse khulne wale pages. Sirf review aur draft; live kuch nahi badla.
- Checklist: donation-page + website-text + 8 "Convincing" sawaal (E-1226-K wala tareeka). Convincing = 8 x (0 / 0.5 / 1) x 1.25. "Naya" = desk ka andaza.
- Preview (purana | naya): docs/drafts/e1226p/index.html

## Score
| Hissa | Page | Rules /10 | Convincing abhi | Naye text ke baad (andaza) |
|---|---|---|---|---|
'''+''.join(f'| {p["g"]} | {p["name"]} ({p["url"]}) | {p["rules"]} | {q(sc(p["old"]))} | {q(sc(p["new"]))} |\n' for p in P)
m+='\n## 8 sawaal (abhi)\n| Page | '+' | '.join(CR)+' |\n|---'+'|---'*8+'|\n'+''.join(f'| {p["name"]} | '+' | '.join(q(x) for x in p['old'])+' |\n' for p in P if p['old'])
m+='\n## Har page\n'+''.join(f'### {p["name"]} ({p["url"]})\n- RULES: {p["rn"]}\n- Kami: {p["why"]}\n'+''.join(f'- Baaki kaam: {t}\n' for t in p['todo'])+'\n' for p in P)
m+='## Philosophy jaanch\nIzzat: "poor, needy and vulnerable", "beneficiaries", "on the brink of collapse" hataye. Dar, daya ya jaldi ka dabaav nahi. Bade vaade ("no one sleeps hungry", "maximum impact for every rupee") hataye. 80G ka dawa nahi, India-only.\n\n## Bina saboot\n'+''.join(f'- {x}\n' for x in UNPROVEN)+'\n## Title / meta sujhav (alag haan)\n'+''.join(f'- {x}\n' for x in SEO)+'\n## E-1226-K ke 14 pages, dobara jaanch\n'+''.join(f'- {a}: {b}\n' for a,b in RECHECK)+'\n## Owner se chahiye\n'+''.join(f'{i}. {o}\n' for i,o in enumerate(OPEN,1))+'\n## Faisla\nDesk sujhav deti hai; aakhri faisla owner ka. Owner ki "haan" ke bina kuch live nahi.\n'
io.open('../../../psychology-desk/reviews/2026-12-26-donor-path-pages.md','w',encoding='utf-8',newline='\n').write(m)
for p in P: print(p['key'],p['rules'],sc(p['old']),sc(p['new']))
print(len(P),'scored',len([p for p in P if p['old']]),'low',len(low),'pairs',sum(len(p['blocks']) for p in P))
