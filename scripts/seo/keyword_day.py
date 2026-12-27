"""Daily keyword check. Data: docs/seo/keywords/keywords.csv
  next [N]                         today's N (8) keywords: never checked on Google first (by importance), then the oldest check
  save NO POS AI [URL] [DATE]      POS = number or nahi; AI = haan / nahi / none (no AI Overview); URL = our path
  report                           counts and the weak list by importance"""
import csv, datetime, os, sys, urllib.parse
P = os.path.join(os.path.dirname(__file__), '..', '..', 'docs', 'seo', 'keywords', 'keywords.csv')
R = list(csv.DictReader(open(P, encoding='utf-8-sig'))); c, *a = sys.argv[1:]
if c == 'next':
    for r in sorted(R, key=lambda r: (r['check_date'], int(r['no'])))[:int(a[0]) if a else 8]:
        print(r['no'], '|', r['keyword'], '|', r['page'], '|', r['check_date'] or 'new')
        print('  https://www.google.com/search?' + urllib.parse.urlencode(dict(q=r['keyword'], gl='in', hl='en', pws=0, uule='w CAIQICIFSW5kaWE')))
elif c == 'save':
    r = next(r for r in R if r['no'] == a[0] or r['keyword'] == a[0])
    assert (a[1].isdigit() or a[1] == 'nahi') and a[2] in ('haan', 'nahi', 'none'), 'POS number|nahi, AI haan|nahi|none'
    r.update(google_pos=a[1], ai_overview=a[2], google_url=a[3] if len(a) > 3 else '', check_date=a[4] if len(a) > 4 else datetime.date.today().isoformat())
    with open(P, 'w', encoding='utf-8-sig', newline='') as f: w = csv.DictWriter(f, R[0].keys()); w.writeheader(); w.writerows(R)
    print('saved', r['keyword'], a[1], a[2])
elif c == 'report':
    g = [r for r in R if r['check_date']]; top = lambda x: x.isdigit() and int(x) <= 10
    print(f"Google: {len(g)} of {len(R)} checked, page one {sum(top(r['google_pos']) for r in g)}, AI Overview names us {sum(r['ai_overview'] == 'haan' for r in g)}")
    b = [r for r in R if r['bing_date']]; print(f"Bing side: {len(b)} checked, top ten {sum(top(r['bing_pos']) for r in b)}")
    for t in '123':
        n = [r for r in b if r['tier'] == t]; print(' tier', t, len(n), 'top ten', sum(top(r['bing_pos']) for r in n))
    print('Weak on Google (by importance):'); [print(' ', r['no'], r['keyword'], '|', r['google_pos'], '| AI', r['ai_overview'], '|', r['page']) for r in g if not top(r['google_pos']) or r['ai_overview'] == 'nahi']
