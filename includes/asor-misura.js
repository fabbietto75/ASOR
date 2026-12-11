/* ASOR – misurazione visite e conversioni per il gestionale (nessun cookie, nessun dato personale).
   Registra: pagine viste, clic su "Chiama", WhatsApp, email e invio moduli, con la fonte della visita.
   Mostra anche i banner gestiti dal gestionale. */
(function () {
  'use strict';
  var END = '/gestionale/t.php';
  var KEY = 'asorFonte';
  var ua = navigator.userAgent || '';
  if (/bot|crawl|spider|slurp|lighthouse|headless|preview|pingdom|gtmetrix/i.test(ua)) return;
  if (location.pathname.indexOf('/gestionale/') === 0) return;

  function consenso() {
    try {
      if (/(?:^|; )reDimCookieHint=1/.test(document.cookie)) return true;
      return localStorage.getItem('reDimCookieHint') === '1';
    } catch (e) { return false; }
  }
  function store(k, v) { try { if (v === undefined) return sessionStorage.getItem(k); sessionStorage.setItem(k, v); } catch (e) { return null; } }

  /* --- Fonte della visita, decisa alla prima pagina e tenuta per tutta la visita --- */
  var q = new URLSearchParams(location.search);
  function fonteDaArrivo() {
    var ref = '';
    try { ref = document.referrer ? new URL(document.referrer).hostname : ''; } catch (e) {}
    if (ref === location.hostname) ref = '';
    var src = (q.get('utm_source') || '').toLowerCase();
    var med = (q.get('utm_medium') || '').toLowerCase();
    var f = 'Diretto';
    if (q.get('gclid') || q.get('gbraid') || q.get('wbraid') || (src === 'google' && /cpc|ppc|paid|ads/.test(med))) f = 'Google Ads';
    else if (/maps|gbp|business/.test(med) || src === 'gbp') f = 'Google Maps';
    else if (/cpc|ppc|paid/.test(med)) f = 'Pubblicità';
    else if (med === 'email' || med === 'newsletter') f = 'Email';
    else if (/google\./.test(ref)) f = 'Google (gratuito)';
    else if (/bing\.|yahoo\.|duckduckgo\.|ecosia\.|qwant\./.test(ref)) f = 'Altri motori';
    else if (/facebook\.|instagram\.|linkedin\.|t\.co$|twitter\.|x\.com|whatsapp\.|tiktok\./.test(ref) || /facebook|instagram|social/.test(src)) f = 'Social';
    else if (ref) f = 'Altri siti';
    return {
      f: f, r: ref, l: location.pathname,
      c: (q.get('utm_campaign') || '').slice(0, 120),
      t: (q.get('utm_term') || q.get('keyword') || '').slice(0, 160)
    };
  }
  var fonte = null;
  try { fonte = JSON.parse(store(KEY) || 'null'); } catch (e) {}
  var nuova = !fonte || q.get('gclid') || q.get('utm_source');
  if (nuova) { fonte = fonteDaArrivo(); store(KEY, JSON.stringify(fonte)); }
  var gclid = q.get('gclid') || '';
  if (gclid && consenso()) store('asorGclid', gclid);
  if (!gclid && consenso()) gclid = store('asorGclid') || '';

  function invia(evento) {
    var dati = JSON.stringify({
      e: evento, p: location.pathname, f: fonte.f, r: fonte.r, l: fonte.l, c: fonte.c, t: fonte.t,
      m: /Mobi|Android|iPhone/i.test(ua) ? 1 : 0
    });
    try {
      if (navigator.sendBeacon) { navigator.sendBeacon(END, new Blob([dati], { type: 'text/plain' })); return; }
    } catch (e) {}
    try { fetch(END, { method: 'POST', body: dati, keepalive: true, headers: { 'Content-Type': 'text/plain' } }); } catch (e) {}
  }

  invia('pv');

  /* --- Clic che contano: telefono, WhatsApp, email --- */
  document.addEventListener('click', function (ev) {
    var el = ev.target && ev.target.closest ? ev.target.closest('a, img.asor-numero-blu-img, img[src*="numero_blu"]') : null;
    if (!el) return;
    var href = (el.getAttribute('href') || '').toLowerCase();
    if (el.tagName === 'IMG' || href.indexOf('tel:') === 0) invia('tel');
    else if (/wa\.me|whatsapp/.test(href)) invia('wa');
    else if (href.indexOf('mailto:') === 0) invia('mail');
  }, true);

  /* --- Moduli: aggiunge fonte, pagina di arrivo, parola cercata e gclid; conta l'invio --- */
  function campo(form, nome, val) {
    var i = form.querySelector('input[name="' + nome + '"]');
    if (!i) { i = document.createElement('input'); i.type = 'hidden'; i.name = nome; form.appendChild(i); }
    i.value = val || '';
  }
  document.addEventListener('submit', function (ev) {
    var form = ev.target;
    if (!form || !form.action || form.action.indexOf('send-contact') < 0) return;
    campo(form, 'asor_fonte', fonte.f);
    campo(form, 'asor_landing', fonte.l);
    campo(form, 'asor_termine', fonte.t || fonte.c);
    campo(form, 'asor_gclid', gclid);
    invia('form');
  }, true);

  /* --- Banner e pulsante WhatsApp, gestiti dal gestionale --- */
  function banner() {
    if (!window.fetch) return;
    var pos = location.pathname === '/' || /^\/index\./.test(location.pathname) ? 'home' : 'interne';
    fetch('/gestionale/b.php?pos=' + pos, { credentials: 'omit' }).then(function (r) { return r.ok ? r.json() : null; }).then(function (o) {
      if (!o) return;
      var b = o.banner;
      var dove = document.querySelector('[data-asor-banner]') || document.querySelector('.asor-correlati') || document.querySelector('nav.asor-navhelper-cta, #t3-footer');
      if (b && b.img && dove) {
        var box = document.createElement('div');
        box.className = 'asor-banner';
        box.innerHTML = '<div class="asor-banner__in"><a href="/gestionale/b.php?c=' + encodeURIComponent(b.id) + '" rel="sponsored noopener"' + (b.ext ? ' target="_blank"' : '') + '><img src="' + b.img + '" alt="' + (b.titolo || '').replace(/"/g, '&quot;') + '" loading="lazy"></a></div>';
        if (dove.hasAttribute('data-asor-banner')) dove.appendChild(box); else dove.parentNode.insertBefore(box, dove);
      }
      if (o.wa && o.wa.n && !document.querySelector('.asor-wa')) {
        var a = document.createElement('a');
        a.className = 'asor-wa';
        a.href = 'https://wa.me/' + o.wa.n + '?text=' + encodeURIComponent(o.wa.msg || '');
        a.target = '_blank'; a.rel = 'noopener';
        a.setAttribute('aria-label', 'Scrivici su WhatsApp');
        a.innerHTML = '<svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8.9 3.9.8a3.2 3.2 0 0 0 2.1-1.5 2.6 2.6 0 0 0 .2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg><span>WhatsApp</span>';
        document.body.appendChild(a);
      }
    }).catch(function () {});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', banner); else banner();
})();
