"""Position of daanfoundation.in in DuckDuckGo (uses Bing results), region India. Writes bing_* columns.
Run: python -X utf8 scripts/seo/check_bing.py FROM TO"""
import csv, datetime, html, os, re, sys, time, urllib.parse, urllib.request
P = os.path.join(os.path.dirname(__file__), '..', '..', 'docs', 'seo', 'keywords', 'keywords.csv')
R = list(csv.DictReader(open(P, encoding='utf-8-sig'))); a, b = int(sys.argv[1]), int(sys.argv[2]); bad = 0
def save():
    with open(P, 'w', encoding='utf-8-sig', newline='') as f: w = csv.DictWriter(f, R[0].keys()); w.writeheader(); w.writerows(R)
for r in R[a - 1:b]:
    u = 'https://html.duckduckgo.com/html/?' + urllib.parse.urlencode(dict(q=r['keyword'], kl='in-en'))
    try: s = urllib.request.urlopen(urllib.request.Request(u, headers={'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/130 Safari/537.36'}), timeout=15).read().decode()
    except Exception as e: s = ''
    L = [urllib.parse.unquote(x) for x in re.findall(r'class="result__url" href="[^"]*?uddg=([^&"]+)', s)]
    if not L:
        bad += 1
        if bad >= 3: print('stopped: DuckDuckGo gives no results (blocked?) at', r['no']); break
        time.sleep(4); continue
    bad = 0; hit = next(((i, x) for i, x in enumerate(L, 1) if 'daanfoundation.in' in x), None)
    r['bing_pos'], r['bing_url'], r['bing_date'] = (hit[0], hit[1].split('daanfoundation.in')[1], None) if hit else ('nahi', '', None)
    r['bing_date'] = datetime.date.today().isoformat(); time.sleep(1.2)
save(); d = [r for r in R if r['bing_date']]
print(len(d), 'checked;', sum(r['bing_pos'] != 'nahi' for r in d), 'found in top 10')
