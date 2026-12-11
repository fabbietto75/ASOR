</div>
<?php require_once __DIR__ . '/asor-email-link.php'; ?>
<!-- /.t3-wrapper — chiuso prima del footer così #t3-footer è larghezza viewport su tutte le pagine (come home) -->

<!-- FOOTER -->
<footer id="t3-footer" class="wrap t3-footer asor-footer">

	<!-- FOOT NAVIGATION: tre colonne (contatti | logo | newsletter) -->
	<div class="container asor-footer-main">
		<div class="row asor-footer-grid">

			<div class="col-xs-12 col-sm-12 col-md-4 asor-footer-col asor-footer-col--contact">
				<div class="asor-footer-hours">
					<p><i class="fa fa-clock-o" aria-hidden="true"></i> Da Lun a Ven: 09:00 - 20:30 / Sab: 09:00 - 13:00</p>
				</div>
				<div class="asor-footer-numero">
					<?php $asor_nb_modifier = 'asor-numero-blu-forma--footer'; include __DIR__ . '/numero-blu-header.php'; ?>
				</div>
				<div class="asor-footer-email">
					<!--email_off--><a <?php echo asor_email_link_attrs(); ?>><i class="fa fa-envelope" aria-hidden="true"></i> asor@asor.info</a><!--/email_off-->
				</div>
				<ul class="asor-footer-social">
					<li><a aria-label="Facebook" href="https://www.facebook.com/asor/" title="Facebook" class="facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
				</ul>
			</div>

			<div class="col-xs-12 col-sm-12 col-md-4 asor-footer-col asor-footer-col--newsletter">
				<h3 class="asor-footer-newsletter-title"><span>Aree legali</span></h3>
				<ul class="asor-pro-footer-links">
					<li><a href="/avvocato-diritto-civile-roma/">Diritto civile</a></li>
					<li><a href="/avvocato-del-lavoro-roma/">Diritto del lavoro</a></li>
					<li><a href="/avvocato-diritto-famiglia-roma/">Separazione e divorzio</a></li>
					<li><a href="/avvocato-sovraindebitamento-roma/">Sovraindebitamento</a></li>
					<li><a href="/avvocato-incidenti-stradali-roma/">Incidenti stradali</a></li>
					<li><a href="/avvocato-malasanita-roma/">Malasanit&agrave;</a></li>
					<li><a href="/avvocato-recupero-crediti-roma/">Recupero crediti</a></li>
					<li><a href="/avvocato-cittadinanza-roma/">Cittadinanza</a></li>
					<li><a href="/avvocato-immigrazione-roma/">Immigrazione</a></li>
				</ul>
			</div>

			<div class="col-xs-12 col-sm-12 col-md-4 asor-footer-col asor-footer-col--brand">
				<div class="asor-footer-brand">
					<a href="/" class="asor-footer-brand-logo-wrap" title="ASOR - Avvocati Solidali Riuniti">
						<img class="asor-footer-brand-logo" src="/images/Logo-ASOR-200px.png" alt="ASOR - Avvocati Solidali Riuniti" loading="lazy" width="200" height="200" />
					</a>
					<span class="asor-footer-brand-tagline">A.SO.R<br />Avvocati Solidali Riuniti</span>
				</div>
			</div>

		</div>
	</div>

	<section class="t3-copyright text-center asor-footer-copyright">
		<div class="container">
			<div class="copyright asor-footer-copyright-inner">
				<p class="asor-footer-copy-title" aria-hidden="true">A.S.O.R</p>
				<p class="asor-footer-copy-line asor-footer-copy-line--lead">Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti</p>
				<p class="asor-footer-copy-line">© 2026 – Tutti i diritti riservati.<br />P.IVA 01388210666</p>
				<p class="asor-footer-copy-line">Viale delle Medaglie d&rsquo;Oro 175, Roma (RM) · <a href="tel:+390686872978">06 86872978</a></p>
				<p class="asor-footer-copy-line asor-footer-linkedin-line">
					<a class="asor-footer-linkedin" href="https://www.linkedin.com/in/domenico-martinelli-98b375bb/" target="_blank" rel="noopener" title="Avv. Domenico Martinelli su LinkedIn" aria-label="Profilo LinkedIn dell&#39;Avv. Domenico Martinelli (si apre in una nuova finestra)" data-asor-cta="linkedin_footer">
						<svg class="asor-footer-linkedin__ico" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
						<span>Avv. Domenico Martinelli su LinkedIn</span>
					</a>
				</p>
			</div>
		</div>
	</section>

</footer>
<!-- //FOOTER -->
<?php include __DIR__ . '/asor-pro-cta.php'; ?>
<script src="/includes/asor-assistente.js?v=20261201-4" data-wa="<?php echo htmlspecialchars(isset($asor_whatsapp_number) ? (string) $asor_whatsapp_number : '', ENT_QUOTES, 'UTF-8'); ?>" defer></script>


<div id="redim-cookiehint-bottom">
  <div id="redim-cookiehint">
    <div class="cookiecontent">
      <p>Utilizziamo i cookie sul nostro sito Web. Alcuni di essi sono essenziali per il funzionamento del sito, mentre altri ci aiutano a migliorare questo sito e l'esperienza dell'utente (cookie di tracciamento). Puoi decidere tu stesso se consentire o meno i cookie. Ti preghiamo di notare che se li rifiuti, potresti non essere in grado di utilizzare tutte le funzionalità del sito.</p>
    </div>
    <div class="cookiebuttons">
      <a id="cookiehintsubmit" href="#" role="button" class="btn">Ok</a>
      <a id="cookiehintsubmitno" href="#" role="button" class="btn">Rifiuta</a>
      <div class="text-center" id="cookiehintinfo">
        <a target="_self" href="/contattaci/privacy-cookies.html">Maggiori informazioni</a>
      </div>
    </div>
    <div class="clr"></div>
  </div>
</div>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script type="text/javascript">
  function getCookiePath() {
    var path = window.location.pathname || '/';
    var idx = path.indexOf('/index.php');
    if (idx >= 0) {
      return path.substring(0, idx + 1) || '/';
    }
    if (path.charAt(path.length - 1) === '/') {
      return path;
    }
    var slash = path.lastIndexOf('/');
    return slash >= 0 ? path.substring(0, slash + 1) : '/';
  }

  function getCookieValue(name) {
    var pattern = new RegExp('(?:^|; )' + name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '=([^;]*)');
    var match = document.cookie.match(pattern);
    return match ? decodeURIComponent(match[1]) : null;
  }

  function getStoredCookieChoice() {
    try {
      return localStorage.getItem('reDimCookieHint');
    } catch (e) {
      return null;
    }
  }

  function setCookieHint(value) {
    var expires = new Date();
    expires.setFullYear(expires.getFullYear() + 1);
    var path = getCookiePath();
    document.cookie =
      'reDimCookieHint=' + encodeURIComponent(String(value)) +
      '; expires=' + expires.toUTCString() +
      '; path=' + path +
      '; SameSite=Lax';
    try {
      localStorage.setItem('reDimCookieHint', String(value));
    } catch (e) {}
  }

  function hideCookieBanner() {
    var banner = document.getElementById('redim-cookiehint-bottom');
    if (!banner) return;
    banner.classList.add('asor-cookie-accepted');
    banner.style.display = 'none';
    banner.setAttribute('aria-hidden', 'true');
  }

  function cookieChoiceAlreadyMade() {
    var c = getCookieValue('reDimCookieHint');
    if (c === '1' || c === '-1') return true;
    var s = getStoredCookieChoice();
    return s === '1' || s === '-1';
  }

  function cookiehintsubmit(event) {
    if (event && event.preventDefault) event.preventDefault();
    setCookieHint(1);
    hideCookieBanner();
    return false;
  }

  function cookiehintsubmitno(event) {
    if (event && event.preventDefault) event.preventDefault();
    setCookieHint(-1);
    hideCookieBanner();
    return false;
  }

  document.addEventListener('DOMContentLoaded', function () {
    var banner = document.getElementById('redim-cookiehint-bottom');
    if (!banner) return;

    if (!navigator.cookieEnabled) {
      banner.remove();
      return;
    }

    var okBtn = document.getElementById('cookiehintsubmit');
    var noBtn = document.getElementById('cookiehintsubmitno');
    if (okBtn) {
      okBtn.addEventListener('click', cookiehintsubmit);
    }
    if (noBtn) {
      noBtn.addEventListener('click', cookiehintsubmitno);
    }

    if (cookieChoiceAlreadyMade()) {
      hideCookieBanner();
    }
  });

  // Rende cliccabili tutti i "numeri blu" ASOR e avvia la chiamata.
  document.addEventListener('click', function (event) {
    var target = event.target;
    if (!target || !target.closest) return;

    var numeroImg = target.closest(
      'img.asor-numero-blu-img, img[src*="/images/numero_blu_asor_cta."], img[src*="/images/numero_blu_asor_badge.png"], img[src*="/images/numero_blu_20260501.png"], img[src*="/images/numero_blu.png"]'
    );
    if (!numeroImg) return;

    event.preventDefault();
    event.stopPropagation();
    window.location.href = 'tel:+390686872978';
  }, true);

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('img.asor-numero-blu-img').forEach(function (img) {
      img.style.cursor = 'pointer';
    });
  });
</script>
<script src="/includes/asor-performance.js?v=20260604-perf-seo" defer></script>
<script src="/includes/asor-misura.js?v=20261211-1" defer></script>
