"""Search Console export (Performance > Export > zip) into keywords.csv: impressions and average position.
Run: python -X utf8 scripts/seo/import_gsc.py EXPORT.zip  then build_keywords.py"""
import csv, io, os, sys, zipfile
P = os.path.join(os.path.dirname(__file__), '..', '..', 'docs', 'seo', 'keywords', 'keywords.csv')
z = zipfile.ZipFile(sys.argv[1]); rd = lambda n: list(csv.reader(io.TextIOWrapper(z.open(n), 'utf-8-sig')))
q = {r[0].lower(): r for r in rd('Queries.csv')[1:]}; c = rd('Chart.csv')[1:]; period = c[0][0] + '..' + c[-1][0]
R = list(csv.DictReader(open(P, encoding='utf-8-sig'))); n = 0
for r in R:
    x = q.get(r['keyword'].lower())
    r['gsc_impr'], r['gsc_pos'], r['gsc_period'] = (x[2].replace(',', ''), x[4], period) if x else ('', '', period); n += bool(x)
with open(P, 'w', encoding='utf-8-sig', newline='') as f: w = csv.DictWriter(f, R[0].keys()); w.writeheader(); w.writerows(R)
print(period, len(q), 'queries,', n, 'of', len(R), 'keywords matched')
