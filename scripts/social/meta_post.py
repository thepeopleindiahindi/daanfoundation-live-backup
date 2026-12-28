"""Daan Foundation: post to Facebook + Instagram through Meta's official Graph API (no Chrome, no third party).

  python scripts/social/meta_post.py setup            owner pastes the token once (hidden); saved outside the repo
  python scripts/social/meta_post.py check            read-only: token, permissions, Page, Instagram account
  python scripts/social/meta_post.py plan  posts.json checks every post, sends nothing
  python scripts/social/meta_post.py fb    posts.json --go    schedules on Facebook (Facebook holds the posts)
  python scripts/social/meta_post.py ig    posts.json --go    publishes the Instagram posts that are due NOW

posts.json: list of {date: dd/mm/yyyy, hour, minute?, text, file? (jpg/mp4), link?, to?: ["fb","ig"]}. Times are IST.
Instagram's API has no scheduling, so "ig" must be run at posting time (cron); it posts what is due, max 3 hours late.
"""
import datetime as dt, getpass, json, mimetypes, os, re, sys, time, urllib.error, urllib.parse, urllib.request, uuid
from pathlib import Path

GRAPH = os.environ.get('DAAN_GRAPH', 'https://graph.facebook.com/v25.0')
HOME = Path(os.environ.get('DAAN_SOCIAL_HOME', Path.home() / '.daan-social'))
CONF, LEDGER = HOME / 'meta.json', HOME / 'done.json'
PAGE, IST = '542919585570236', dt.timezone(dt.timedelta(hours=5, minutes=30))
NEED = {'pages_show_list', 'pages_read_engagement', 'pages_manage_posts', 'instagram_basic', 'instagram_content_publish'}
BAD = [(r'₹|\bRs\.?\s*\d|\d\s*(रुपये|रुपए|rupees)', 'price'),
       (r'(?<!\d)(\+?91[\s-]?)?[6-9]\d{4}[\s-]?\d{5}(?!\d)', 'phone number'),
       (r'रमज़ान के अलावा|outside ramadan', 'Ramadan + kitchen')]


def call(method, path, token, params=None, file=None, headers=None, raw=None):
    url = path if path.startswith('http') else f'{GRAPH}/{path}'
    h, body = {'Authorization': f'Bearer {token}', **(headers or {})}, raw
    p = {k: json.dumps(v) if isinstance(v, (dict, list, bool)) else str(v) for k, v in (params or {}).items()}
    if file:
        b = uuid.uuid4().hex
        parts = [f'--{b}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode() for k, v in p.items()]
        t = mimetypes.guess_type(file)[0] or 'application/octet-stream'
        parts.append(f'--{b}\r\nContent-Disposition: form-data; name="source"; filename="{Path(file).name}"\r\n'
                     f'Content-Type: {t}\r\n\r\n'.encode() + Path(file).read_bytes() + f'\r\n--{b}--\r\n'.encode())
        body, h['Content-Type'] = b''.join(parts), f'multipart/form-data; boundary={b}'
    elif method == 'GET' and p:
        url += '?' + urllib.parse.urlencode(p)
    elif p:
        body = urllib.parse.urlencode(p).encode()
    try:
        with urllib.request.urlopen(urllib.request.Request(url, data=body, headers=h, method=method), timeout=300) as r:
            return json.load(r)
    except urllib.error.HTTPError as e:
        msg = e.read().decode('utf8', 'replace')
        try: msg = json.loads(msg)['error']['message']
        except Exception: pass
        raise SystemExit(f'STOPPED: Meta said {e.code}: {msg}'.replace(token, '***'))


def conf():
    if not CONF.exists():
        raise SystemExit('No token yet. The owner runs: python scripts/social/meta_post.py setup')
    return json.loads(CONF.read_text())['token']


def page(token):
    r = call('GET', PAGE, token, {'fields': 'name,access_token,instagram_business_account{id,username}'})
    if 'access_token' not in r: raise SystemExit('This token cannot manage the Page.')
    return r


def when(p):
    d = dt.datetime.strptime(p['date'], '%d/%m/%Y')
    return d.replace(hour=int(p['hour']), minute=int(p.get('minute', 0)), tzinfo=IST)


def key(p, net): return f"{net}|{when(p):%Y-%m-%d %H:%M}"
def to(p): return p.get('to') or (['fb'] if p.get('link') else ['fb', 'ig'])
def done(): return json.loads(LEDGER.read_text()) if LEDGER.exists() else {}


def mark(k, v):
    HOME.mkdir(exist_ok=True); LEDGER.write_text(json.dumps({**done(), k: v}, indent=1))


def text(p, net):
    """D-111: every post leads to the website and WhatsApp (added above the hashtags when missing)."""
    t, add = p['text'].rstrip(), []
    if net == 'fb':
        if not re.search(r'daanfoundation\.in(?!/whatsapp)', t): add.append('Website: daanfoundation.in')
        if 'daanfoundation.in/whatsapp' not in t: add.append('WhatsApp: daanfoundation.in/whatsapp')
    elif 'bio में' not in t: add.append('Website और WhatsApp, दोनों के link bio में हैं।')
    m = re.search(r'\n\s*#\w[^\n]*\Z', t)
    i = m.start() if m else len(t)
    return t if not add else t[:i].rstrip() + '\n\n' + '\n'.join(add) + ('\n\n' + t[i:].strip() if m else '')


def wa_live():
    class Stay(urllib.request.HTTPRedirectHandler):
        def redirect_request(self, *a): return None
    try: urllib.request.build_opener(Stay).open('https://daanfoundation.in/whatsapp/', timeout=20)
    except urllib.error.HTTPError as e: return 'wa.me/' in (e.headers.get('Location') or '')
    except OSError: pass
    return False


def problems(posts):
    out, seen = [], set()
    for p in posts:
        w, e = when(p), []
        e += [n for rx, n in BAD if re.search(rx, p['text'], re.I)]
        if '#DaanFoundation' not in p['text']: e.append('no #DaanFoundation')
        if p.get('file'):
            if not Path(p['file']).exists(): e.append('file missing')
            elif Path(p['file']).suffix.lower() not in ('.jpg', '.jpeg', '.mp4'): e.append('only jpg/mp4')
        elif 'ig' in to(p): e.append('Instagram needs a photo or video')
        for n in to(p):
            if key(p, n) in seen: e.append('two posts at the same time')
            seen.add(key(p, n))
        out.append((p, w, e))
    return out


def fb(p, tok):
    s = {'published': False, 'scheduled_publish_time': int(when(p).timestamp())}
    f = p.get('file', '')
    if f.lower().endswith('.mp4'):
        v = call('POST', f'{PAGE}/video_reels', tok, {'upload_phase': 'start'})
        call('POST', v['upload_url'], tok, raw=Path(f).read_bytes(),
             headers={'Authorization': f'OAuth {tok}', 'offset': '0', 'file_size': str(os.path.getsize(f)), 'Content-Type': 'application/octet-stream'})
        call('POST', f'{PAGE}/video_reels', tok, {'upload_phase': 'finish', 'video_id': v['video_id'], 'video_state': 'SCHEDULED',
             'scheduled_publish_time': s['scheduled_publish_time'], 'description': text(p, 'fb')})
        return v['video_id']
    a = {'message': text(p, 'fb'), 'unpublished_content_type': 'SCHEDULED', **s}
    if f:
        a['attached_media'] = [{'media_fbid': call('POST', f'{PAGE}/photos', tok, {'published': False, 'temporary': True}, file=f)['id']}]
    elif p.get('link'): a['link'] = p['link']
    return call('POST', f'{PAGE}/feed', tok, a)['id']


def ig(p, tok, uid):
    f = p['file']
    if f.lower().endswith('.mp4'):
        c = call('POST', f'{uid}/media', tok, {'media_type': 'REELS', 'upload_type': 'resumable', 'caption': text(p, 'ig')})
        call('POST', c['uri'], tok, raw=Path(f).read_bytes(),
             headers={'Authorization': f'OAuth {tok}', 'offset': '0', 'file_size': str(os.path.getsize(f)), 'Content-Type': 'application/octet-stream'})
    else:  # Instagram takes photos only from a public URL: use Facebook's own copy of an unpublished photo
        pid = call('POST', f'{PAGE}/photos', tok, {'published': False, 'temporary': True}, file=f)['id']
        img = call('GET', pid, tok, {'fields': 'images'})['images'][0]['source']
        c = call('POST', f'{uid}/media', tok, {'image_url': img, 'caption': text(p, 'ig')})
    for _ in range(60):
        st = call('GET', c['id'], tok, {'fields': 'status_code'})['status_code']
        if st == 'FINISHED': return call('POST', f'{uid}/media_publish', tok, {'creation_id': c['id']})['id']
        if st in ('ERROR', 'EXPIRED'): raise SystemExit(f'STOPPED: Instagram could not process {f}: {st}')
        time.sleep(float(os.environ.get('DAAN_POLL', 5)))
    raise SystemExit('STOPPED: Instagram is still processing; nothing published.')


def main():
    sys.stdout.reconfigure(encoding='utf-8')
    a = sys.argv[1:]; cmd = a[0] if a else ''
    if cmd == 'setup':
        t = getpass.getpass('Paste the token (it will not show) and press Enter: ').strip()
        if not t: raise SystemExit('Nothing pasted.')
        HOME.mkdir(exist_ok=True); CONF.write_text(json.dumps({'token': t})); print('Saved in', CONF); cmd = 'check'
    if cmd == 'check':
        t = conf()
        have = {x['permission'] for x in call('GET', 'me/permissions', t)['data'] if x['status'] == 'granted'}
        pg = page(t); i = pg.get('instagram_business_account')
        print('Page:', pg['name'], '| Instagram:', i['username'] if i else 'NOT CONNECTED', '| missing permissions:', ', '.join(sorted(NEED - have)) or 'none')
        print('Note: posts are public only if the Meta app is in Live mode.')
        return
    if cmd not in ('plan', 'fb', 'ig') or len(a) < 2: raise SystemExit(__doc__)
    rows, now = problems(json.loads(Path(a[1]).read_text(encoding='utf-8'))), dt.datetime.now(IST)
    bad = [r for r in rows if r[2]]
    if cmd == 'plan' or bad:
        for p, w, e in rows: print(f"{w:%d %b %H:%M}", '+'.join(to(p)), Path(p.get('file') or p.get('link') or 'text').name, 'PROBLEM: ' + ', '.join(e) if e else 'ok')
        print(len(rows), 'posts,', len(bad), 'with a problem. Nothing was sent.')
        sys.exit(1 if bad else 0)
    todo = []
    for p, w, _ in rows:
        if cmd not in to(p) or key(p, cmd) in done(): continue
        late = (now - w).total_seconds()
        if cmd == 'fb' and not -28 * 86400 < late < -900: print('skipped (Facebook allows 15 min to 28 days ahead):', f'{w:%d %b %H:%M}'); continue
        if cmd == 'ig' and not 0 <= late < 3 * 3600: continue
        todo.append(p)
    print(len(todo), 'to send on', cmd)
    if '--go' not in a or not todo: print('Nothing was sent.' + ('' if '--go' in a else ' Add --go to send.')); return
    if cmd == 'fb' and not wa_live(): raise SystemExit('STOPPED: daanfoundation.in/whatsapp does not open WhatsApp yet (D-111, prompt E-1228-B).')
    pg = page(conf()); tok = pg['access_token']
    if cmd == 'ig' and not pg.get('instagram_business_account'): raise SystemExit('Instagram is not connected to the Page.')
    for p in todo:
        k = key(p, cmd); mark(k, 'started')  # written first, so a crash can never post twice
        i = fb(p, tok) if cmd == 'fb' else ig(p, tok, pg['instagram_business_account']['id'])
        mark(k, i); print('done', k, i)


if __name__ == '__main__': main()
