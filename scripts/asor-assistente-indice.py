#!/usr/bin/env python3
"""Rigenera l'indice di articoli e pagine dentro includes/asor-assistente.js.
Uso (dalla cartella del sito):  python3 scripts/asor-assistente-indice.py
Da rilanciare quando si aggiungono o rinominano articoli o pagine."""
import glob, html, json, os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.chdir(ROOT)
JS = 'includes/asor-assistente.js'
SALTA = {
    '/articoli/introduzione-diritto-civile.html', '/articoli/introduzione-diritto-del-lavoro.html',
    '/articoli/introduzione-diritto-della-famiglia.html', '/servizi/ci-occupiamo-di-tutto-noi.html',
    '/domande-frequenti-f-a-q.html',
    '/articoli/diritto-civile/74-richiedere-risarcimento-per-incidenti-causati-dalle-buche-sulla-strada-ecco-come-2.html',
    '/articoli/diritto-civile/75-truffa-alle-assicurazioni-e-falsi-incidenti-14-denunce-2.html',
}
NOMI = {'diritto-civile': 'Diritto civile', 'diritto-di-famiglia': 'Famiglia', 'infortunistica-stradale': 'Incidenti stradali',
        'lavoro': 'Lavoro', 'news': 'News', 'normativa': 'Normativa', 'sovraindebitamento': 'Debiti', 'area': 'Area legale',
        'servizi': 'Incidenti stradali', 'articoli': 'Articoli', 'chi-siamo': 'Lo studio', 'funzionamento': 'Lo studio', 'lo-studio': 'Lo studio'}
TITOLI = {'news': 'News legali', 'normativa': 'Normativa', 'Moto': 'Moto: morti in crescita e nuovi guardrail',
          'Helsinki come Oslo': 'Helsinki come Oslo: zero pedoni e ciclisti morti'}

def campo(s, nome):
    for pat in (r"\$%s\s*=\s*'((?:[^'\\]|\\.)*)'" % nome, r"'%s'\s*=>\s*'((?:[^'\\]|\\.)*)'" % nome.replace('page_', '')):
        m = re.search(pat, s)
        if m:
            return html.unescape(m.group(1).replace("\\'", "'"))
    return ''

def testo(s):
    m = re.search(r'itemprop="articleBody">(.*?)</section>', s, re.S) or re.search(r"'intro'\s*=>\s*'((?:[^'\\]|\\.)*)'", s, re.S)
    t = m.group(1) if m else ''
    t = re.sub(r'<\?php.*?\?>|<script.*?</script>|<style.*?</style>', '', t, flags=re.S)
    t = re.sub(r'<[^>]+>', ' ', t)
    return html.unescape(re.sub(r'\s+', ' ', t)).replace("\\'", "'").strip()

file = (sorted(glob.glob('articoli/**/*.php', recursive=True)) + sorted(glob.glob('servizi/*.php')) +
        sorted(glob.glob('avvocato-*/index.php')) +
        ['chi-siamo.php', 'funzionamento.php', 'funzionamento/codice-etico.php', 'lo-studio/avvocati.php',
         'lo-studio/sedi-operative.php', 'lo-studio/partners-aira.php', 'lo-studio/staff-tecnico-scientifico.php'])
indice = []
for f in file:
    if not os.path.exists(f):
        continue
    u = '/' + f.replace('/index.php', '/')
    if u in SALTA:
        continue
    s = open(f, encoding='utf-8').read()
    t = campo(s, 'page_title').split(' | ')[0].strip()
    d = re.split(r'\.\s+(Approfondimento|Guida|Analisi|Notizia|Raccolta)\b', campo(s, 'page_description'))[0].strip()
    if t.endswith('...'):
        t = (d.split(':')[0] if len(d.split(':')[0]) < 90 else d[:80]).strip()
    if t.isupper():
        t = t.capitalize()
    t = TITOLI.get(t, t)
    if d.rstrip('.').lower() == t.lower():
        d = ''
    c = f.split('/')[1] if f.startswith('articoli/') and f.count('/') >= 2 else ('area' if f.startswith('avvocato-') else f.split('/')[0].replace('.php', ''))
    indice.append({'t': t, 'u': u, 'd': d[:160], 'c': NOMI.get(c, c), 'b': testo(s)[:240]})

js = open(JS, encoding='utf-8').read()
nuovo = 'var INDICE = ' + json.dumps(indice, ensure_ascii=False) + ';'
js2, n = re.subn(r'var INDICE = .*?;\n', lambda m: nuovo + '\n', js, count=1, flags=re.S)
if n != 1:
    sys.exit('Riga "var INDICE = ..." non trovata in ' + JS)
open(JS, 'w', encoding='utf-8').write(js2)
print('Indice aggiornato:', len(indice), 'pagine e articoli')
