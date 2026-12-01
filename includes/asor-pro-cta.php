<?php
/**
 * ASOR – contatti rapidi (novembre 2026)
 * - Mobile: barra fissa in basso con Chiama / WhatsApp / Richiamami
 * - Desktop: pulsante WhatsApp flottante
 * - Ogni clic invia un evento a Google Analytics (cta_click) per misurare le chiamate.
 *
 * WHATSAPP: inserire il numero in formato internazionale, solo cifre (es. 393331234567).
 * Se resta vuoto, il pulsante WhatsApp non viene mostrato.
 */
$asor_whatsapp_number = '';
$asor_whatsapp_text = rawurlencode('Buongiorno Avvocato, vorrei un primo contatto per una questione legale.');
$asor_contact_url = !empty($asor_is_home) ? '#ja_quicks_contact' : '/contattaci.html';
?>
<nav class="asor-pro-actionbar" aria-label="Contatti rapidi">
  <a class="asor-pro-actionbar__btn asor-pro-actionbar__btn--call" href="tel:+390686872978" data-asor-cta="call_bar">
    <span class="asor-pro-actionbar__ico" aria-hidden="true">&#9742;</span><span>Chiama</span>
  </a>
<?php if ($asor_whatsapp_number !== '') : ?>
  <a class="asor-pro-actionbar__btn asor-pro-actionbar__btn--wa" href="https://wa.me/<?php echo htmlspecialchars($asor_whatsapp_number, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo $asor_whatsapp_text; ?>" target="_blank" rel="noopener" data-asor-cta="whatsapp_bar">
    <span class="asor-pro-actionbar__ico" aria-hidden="true">
      <svg viewBox="0 0 32 32" width="18" height="18" fill="currentColor"><path d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8S23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.8-1.7l-.4-.3-3.8 1.2 1.2-3.7-.3-.4c-1.2-1.8-1.9-3.8-1.9-6 0-5.9 4.9-10.6 11-10.6s11 4.8 11 10.6-4.9 10.9-11 10.9zm6-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.7s1.2 3.1 1.4 3.4c.2.2 2.4 3.6 5.7 5 2.8 1.1 3.4.9 4 .8.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4z"/></svg>
    </span><span>WhatsApp</span>
  </a>
<?php endif; ?>
  <a class="asor-pro-actionbar__btn asor-pro-actionbar__btn--form" href="<?php echo $asor_contact_url; ?>" data-asor-cta="form_bar">
    <span class="asor-pro-actionbar__ico" aria-hidden="true">&#9993;</span><span>Richiamami</span>
  </a>
</nav>
<?php if ($asor_whatsapp_number !== '') : ?>
<a class="asor-pro-wa-float" href="https://wa.me/<?php echo htmlspecialchars($asor_whatsapp_number, ENT_QUOTES, 'UTF-8'); ?>?text=<?php echo $asor_whatsapp_text; ?>" target="_blank" rel="noopener" data-asor-cta="whatsapp_float" aria-label="Scrivi su WhatsApp all'Avvocato Martinelli">
  <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8S23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.8-1.7l-.4-.3-3.8 1.2 1.2-3.7-.3-.4c-1.2-1.8-1.9-3.8-1.9-6 0-5.9 4.9-10.6 11-10.6s11 4.8 11 10.6-4.9 10.9-11 10.9zm6-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.3.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.7s1.2 3.1 1.4 3.4c.2.2 2.4 3.6 5.7 5 2.8 1.1 3.4.9 4 .8.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4z"/></svg>
</a>
<?php endif; ?>
<script>
(function () {
  // Misura ogni clic su telefono, WhatsApp e modulo (Google Analytics 4: evento "cta_click")
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href^="tel:"], a[href*="wa.me/"], [data-asor-cta]') : null;
    if (!a || typeof window.gtag !== 'function') return;
    var kind = a.getAttribute('data-asor-cta') ||
      (a.href.indexOf('tel:') === 0 ? 'call_link' : (a.href.indexOf('wa.me') > -1 ? 'whatsapp_link' : 'link'));
    window.gtag('event', 'cta_click', { cta_type: kind, page_path: location.pathname });
  }, true);
})();
</script>
<script>
(function () {
  // Menu: evidenzia la voce della pagina in cui ci si trova (prima restava sempre "HOME")
  function mark(selector, path) {
    var items = document.querySelectorAll(selector);
    var best = null, bestLen = 0;
    items.forEach(function (li) {
      li.querySelectorAll('a[href]').forEach(function (a) {
        var h = (a.getAttribute('href') || '').replace(/index\.php$/, '');
        if (h.charAt(0) !== '/' || h === '/') return;
        if ((path === h || path.indexOf(h.replace(/\.php$/, '')) === 0) && h.length > bestLen) { best = li; bestLen = h.length; }
      });
    });
    if (!best) return;
    items.forEach(function (li) { li.classList.remove('current', 'active'); });
    best.classList.add('current', 'active');
  }
  function run() {
    var path = location.pathname.replace(/index\.php$/, '');
    if (path === '/') return;
    mark('.t3-megamenu .level0 > li', path);
    mark('#t3-off-canvas .menu > li', path);
  }
  run();
  window.addEventListener('load', function () { setTimeout(run, 50); });
})();
</script>
<script>
(function () {
  // Menu desktop "sticky": quando si scorre, compare una barra compatta con menu e pulsante Chiama
  if (!window.matchMedia) return;
  var mq = window.matchMedia('(min-width: 1100px)');
  var src = document.querySelector('.t3-megamenu > ul.level0');
  if (!src) return;
  var bar = document.createElement('div');
  bar.className = 'asor-pro-sticky';
  bar.setAttribute('aria-hidden', 'true');
  bar.innerHTML =
    '<div class="asor-pro-sticky__inner">' +
      '<a class="asor-pro-sticky__brand" href="/" tabindex="-1"><img src="/images/Logo-ASOR-200px.png" alt="" width="40" height="40"><span>ASOR<small>Avv. Domenico Martinelli</small></span></a>' +
      '<nav class="asor-pro-sticky__nav t3-megamenu"></nav>' +
      '<a class="asor-pro-sticky__call asor-pro-btn asor-pro-btn--gold" href="tel:+390686872978" data-asor-cta="call_sticky" tabindex="-1" aria-label="Chiama 06 86872978"><span class="asor-pro-ico" aria-hidden="true">&#9742;</span><span class="asor-pro-sticky__num">06 86872978</span></a>' +
    '</div>';
  var clone = src.cloneNode(true);
  clone.removeAttribute('itemscope'); clone.removeAttribute('itemtype');
  clone.querySelectorAll('[itemprop],[itemscope]').forEach(function (n) { n.removeAttribute('itemprop'); n.removeAttribute('itemscope'); n.removeAttribute('itemtype'); });
  clone.querySelectorAll('a').forEach(function (a) { a.setAttribute('tabindex', '-1'); a.removeAttribute('data-toggle'); });
  bar.querySelector('nav').appendChild(clone);
  document.body.appendChild(bar);
  function syncActive() {
    var a = src.querySelectorAll(':scope > li'), b = clone.querySelectorAll(':scope > li');
    for (var i = 0; i < a.length && i < b.length; i++) b[i].className = a[i].className.replace(/\bopen\b/, '');
  }
  var shown = false, ticking = false;
  function update() {
    ticking = false;
    var y = Math.max(window.pageYOffset || 0, document.documentElement.scrollTop || 0, document.body.scrollTop || 0);
    var show = mq.matches && y > 420;
    if (show === shown) return;
    shown = show;
    if (show) syncActive();
    bar.classList.toggle('is-visible', show);
    bar.setAttribute('aria-hidden', show ? 'false' : 'true');
    bar.querySelectorAll('a').forEach(function (x) { show ? x.removeAttribute('tabindex') : x.setAttribute('tabindex', '-1'); });
  }
  // il sito scorre dentro <body> (non nella finestra): ascoltiamo lo scroll di tutto il documento
  document.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true, capture: true });
  window.addEventListener('resize', update);
  window.addEventListener('load', function () { syncActive(); update(); });
})();
</script>
