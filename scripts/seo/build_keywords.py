"""Build docs/seo/keywords/keywords.csv from master-source.txt: demand comes from Google India suggestions.
Keeps results already recorded. Run: python -X utf8 scripts/seo/build_keywords.py"""
import csv, json, os, re, time, urllib.parse, urllib.request
from concurrent.futures import ThreadPoolExecutor
D = os.path.join(os.path.dirname(__file__), '..', '..', 'docs', 'seo', 'keywords')
HL = dict(English='en', Hinglish='en', Hindi='hi', Urdu='ur', Kannada='kn', Telugu='te', Tamil='ta', Bangla='bn', Marathi='mr', Gujarati='gu', Malayalam='ml', Punjabi='pa', Odia='or')
F = ['no', 'tier', 'score', 'keyword', 'product', 'lang', 'intent', 'demand', 'fit', 'page', 'status', 'due', 'gsc_impr', 'gsc_pos', 'gsc_period', 'check_date', 'google_pos', 'google_url', 'ai_overview', 'bing_pos', 'bing_url', 'bing_date']
rows, head = [], None
for l in open(f'{D}/master-source.txt', encoding='utf-8'):
    l = l.strip()
    if not l or l[0] == '#': continue
    if l[0] == '@': head = l[1:].split('|'); continue
    rows.append(dict(keyword=l, product=head[0], lang=head[1], intent=int(head[2]), page=head[3]))
seen = [r['keyword'] for r in rows]
assert len(seen) == len(set(seen)), [k for k in seen if seen.count(k) > 1]
def suggest(r):
    u = 'https://suggestqueries.google.com/complete/search?' + urllib.parse.urlencode(dict(client='firefox', gl='in', hl=HL[r['lang']], ie='utf-8', oe='utf-8', q=r['keyword']))
    for _ in range(3):
        try:
            time.sleep(.3)
            return json.loads(urllib.request.urlopen(urllib.request.Request(u, headers={'User-Agent': 'Mozilla/5.0'}), timeout=12).read().decode())[1]
        except Exception: time.sleep(1.5)
    raise SystemExit('suggest failed: ' + r['keyword'])
with ThreadPoolExecutor(5) as x: S = list(x.map(suggest, rows))
old = {}
if os.path.exists(f'{D}/keywords.csv'): old = {r['keyword']: r for r in csv.DictReader(open(f'{D}/keywords.csv', encoding='utf-8-sig'))}
for r, s in zip(rows, S):
    k = r['keyword'].lower(); s = [x.lower() for x in s]
    longer = sum(1 for x in s if x.startswith(k + ' '))
    r['demand'] = (4 if k in s else 0) + min(longer, 6)          # 0-10: is it typed, and how many longer forms
    # India fit: an Indian donor is surely behind this search; plain English words ("donate blankets") are typed mostly abroad
    r['fit'] = 5 if r['lang'] != 'English' or re.search(r'\b(india|indian|ration|iftar|ramzan|kaffarah|upi|ngo|annadanam)\b', k) else 0
    r['fit'] -= 4 if 'near me' in k else 0                       # we work in one place, cannot win "near me"
    season = 2 if r['product'].startswith('Ram') else 1 if r['product'].startswith('Kam') else 0
    seen_n = int(old.get(r['keyword'], {}).get('gsc_impr') or 0)  # Google already shows us: real Indian demand
    r['score'] = (3 if seen_n >= 30 else 2 if seen_n >= 10 else 1 if seen_n else 0) + r['intent'] * 10 + r['demand'] // 2 + r['fit'] + season
    regional = r['lang'] not in ('English', 'Hinglish', 'Hindi')
    if regional or r['intent'] == 1 or (r['demand'] == 0 and r['intent'] < 3): r['tier'] = 3
    else: r['tier'] = 1 if r['intent'] == 3 and r['fit'] >= 5 and (r['demand'] >= 4 or seen_n >= 10) else 2
    for f in F[12:]: r[f] = old.get(r['keyword'], {}).get(f, '')
rows.sort(key=lambda r: (r['tier'], -r['score']))
import datetime
START, PER_DAY = datetime.date(2026, 12, 28), 8
for i, r in enumerate(rows, 1):
    r['no'] = i; r['due'] = (START + datetime.timedelta(days=(i - 1) // PER_DAY)).isoformat()
    seen = int(r['gsc_impr'] or 0)
    p = r['google_pos'] or r['gsc_pos']                          # a live check wins over the Search Console average
    r['status'] = 'pata nahi' if not p or (not r['google_pos'] and seen < 3) else 'nahi' if p == 'nahi' else 'pehla page' if float(p) <= 10.5 else 'paas (11-20)' if float(p) <= 20.5 else 'kamzor (20 ke baad)'
with open(f'{D}/keywords.csv', 'w', encoding='utf-8-sig', newline='') as f:
    w = csv.DictWriter(f, F); w.writeheader(); w.writerows(rows)
print(len(rows), 'keywords;', {t: sum(r['tier'] == t for r in rows) for t in (1, 2, 3)})

O = {'pehla page': 0, 'paas (11-20)': 1, 'kamzor (20 ke baad)': 2, 'nahi': 3, 'pata nahi': 4}
with open(f'{D}/LIST.md', 'w', encoding='utf-8', newline='\n') as f:
    f.write('# Keyword list, importance ke kram me\n\nApne aap banti hai (build_keywords.py); haath se mat badlo. Google = haath se dekhi jagah, warna Search Console ki ausat jagah (~).\n')
    for t, n in ((1, 'Sabse zaroori'), (2, 'Zaroori'), (3, 'Baad me (jaankari aur regional)')):
        f.write(f'\n## {t}. {n}\n| No | Keyword | Product | Bhasha | Google | AI | Haal | Page | Jaanch ki tareekh |\n|---|---|---|---|---|---|---|---|---|\n')
        for r in rows:
            if r['tier'] == t: f.write(f"| {r['no']} | {r['keyword']} | {r['product']} | {r['lang']} | {r['google_pos'] or ('~' + r['gsc_pos'] if r['gsc_pos'] else '')} | {r['ai_overview']} | {r['status']} | {r['page']} | {r['due']} |\n")
import collections
print(collections.Counter(r['status'] for r in rows)); print('last day', rows[-1]['due'])
