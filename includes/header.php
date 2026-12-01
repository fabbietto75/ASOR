<?php
if (!function_exists('asor_email_link_attrs')) {
    require_once __DIR__ . '/asor-email-link.php';
}
$asor_request_uri = $_SERVER['REQUEST_URI'] ?? '';
$asor_home_url = '/';
if (
  strpos($asor_request_uri, '/ASOR%20HTML/site') !== false ||
  strpos($asor_request_uri, '/ASOR HTML/site') !== false
) {
  $asor_home_url = '/ASOR%20HTML/site/';
}
$asor_is_home = !empty($asor_is_home);
?>

<div class="t3-wrapper"> <!-- Need this wrapper for off-canvas menu. Remove if you don't use of-canvas -->

<!-- TOPBAR (stesso markup home e pagine interne) -->
<div class="ja-topbar clearfix">
	<div class="container asor-topbar-row">
				<div class="topbar-left pull-left ">
			

<div class="customtopbar-min913px"  >
	<p><span class="topbar-icon" aria-hidden="true">&#9716;</span> Da Lun a Ven: 09:00 - 20:30 / Sab: 09:00 - 13:00</p></div>


<div class="customtopbar-max912px"  >
	<div class="asor-mobile-topbar-stack">
		<div class="asor-mobile-topbar-meta">
			<p class="asor-topbar-orari-email-line">
  <span class="asor-topbar-email-inline"><!--email_off--><a <?php echo asor_email_link_attrs('asor-topbar-email-link'); ?>><span class="topbar-icon topbar-icon--email" aria-hidden="true">&#9993;</span> asor@asor.info</a><!--/email_off--></span>
  <span class="asor-topbar-orari-text"><span class="topbar-icon" aria-hidden="true">&#9716;</span> Da Lun a Ven: 09:00 - 20:30 / Sab: 09:00 - 13:00</span>
			</p>
		</div>
		<div class="asor-mobile-numero-floating">
			<?php $asor_nb_modifier = 'asor-numero-blu-forma--compact asor-numero-blu-forma--floating'; include __DIR__ . '/numero-blu-header.php'; ?>
		</div>
		<div class="asor-mobile-hamburger-slot"></div>
	</div>
</div>

		</div>

		<div class="asor-topbar-call-wrap asor-topbar-call-wrap--wide asor-topbar-numero-center" aria-label="Chiama l&#39;Avvocato Martinelli">
			<?php $asor_nb_modifier = ''; include __DIR__ . '/numero-blu-header.php'; ?>
		</div>

				<div class="topbar-right pull-right ">
			

<div class="custom"  >
	<ul class="topbar-list">
  <li class="email-item">
    <!--email_off--><a <?php echo asor_email_link_attrs('asor-topbar-email-link asor-topbar-email-link--desktop'); ?>>
      <span class="email-icon" aria-hidden="true">&#9993;</span>
      asor@asor.info
    </a><!--/email_off-->
  </li>
</ul>



</div>

		</div>
			</div>
</div>
<!-- TOPBAR -->

<!-- HEADER -->
<header id="t3-header" class="t3-header<?php echo $asor_is_home ? ' asor-joomla-home-header' : ''; ?>">
	<div class="container">
		<div class="row">
			<!-- LOGO (come Joomla ja_lawfirm) -->
			<div class="col-xs-6 col-sm-3 logo">
				<div class="logo-image">
					<a href="<?php echo $asor_home_url; ?>" title="Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti">
						<img class="logo-img" src="/images/Logo-ASOR-200px.png" alt="ASOR - Avvocati Solidali Riuniti – Avv. Domenico Martinelli" loading="lazy" />
						<span>ASOR - Avvocati Solidali Riuniti</span>
					</a>
					<small class="site-slogan">Avv. Domenico Martinelli</small>
				</div>
			</div>
			<!-- //LOGO -->

			<!-- MAIN NAVIGATION -->
			<nav id="t3-mainnav" class="navbar navbar-default t3-mainnav col-xs-6 col-sm-9">
				<!-- Brand and toggle get grouped for better mobile display -->
				<div class="navbar-header">

<button aria-label="Apri menu" class="btn btn-primary off-canvas-toggle" type="button" data-pos="right" data-nav="#t3-off-canvas" data-effect="off-canvas-effect-4">
  <span class="asor-hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
</button>

<!-- OFF-CANVAS SIDEBAR -->
<div id="t3-off-canvas" class="t3-off-canvas ">

  <div class="t3-off-canvas-header">
    <p class="t3-off-canvas-header-title" id="asor-off-canvas-label">Menu</p>
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
  </div>

  <div class="t3-off-canvas-body">
    <div class="t3-module module " id="Mod120"><div class="module-inner"><div class="module-ct"><ul class="nav nav-pills nav-stacked menu">
<li class="item-101 default current active"><a href="<?php echo $asor_home_url; ?>" class="" title="Avvocato Roma – Avv. Martinelli">Home</a></li><li class="item-139"><a href="/avvocato-roma/" class="" title="Avvocato Roma">Avvocato Roma</a></li><li class="item-140"><a href="/avvocato-domenico-martinelli/" class="" title="Avvocato Domenico Martinelli">Avv. Martinelli</a></li><li class="item-141 deeper dropdown parent"><a href="/funzionamento.html" class=" dropdown-toggle" data-toggle="dropdown">Come funziona<em class="caret"></em></a><ul class="dropdown-menu"><li class="item-173"><a href="/funzionamento.html" class="">Primo contatto</a></li><li class="item-151"><a href="/funzionamento/codice-etico.html" class="">Codice etico</a></li></ul></li><li class="item-120 deeper dropdown parent"><span class="nav-header ">Lo Studio</span>
<ul class="dropdown-menu"><li class="item-193"><a href="/lo-studio/avvocati.html" class="">Avvocati</a></li><li class="item-153"><a href="/lo-studio/sedi-operative.html" class="">Sede a Roma</a></li><li class="item-140b"><a href="/chi-siamo.html" class="">Chi siamo</a></li></ul></li><li class="item-184 deeper dropdown parent"><span class="nav-header ">Aree legali</span>
<ul class="dropdown-menu"><li class="item-181"><a href="/avvocato-diritto-civile-roma/" class="">Diritto civile</a></li><li class="item-182"><a href="/avvocato-del-lavoro-roma/" class="">Diritto del lavoro</a></li><li class="item-191"><a href="/avvocato-diritto-famiglia-roma/" class="">Diritto di famiglia</a></li><li class="item-192"><a href="/avvocato-sovraindebitamento-roma/" class="">Sovraindebitamento</a></li><li class="item-195"><a href="/avvocato-incidenti-stradali-roma/" class="">Incidenti stradali</a></li><li class="item-196"><a href="/avvocato-malasanita-roma/" class="">Malasanità</a></li><li class="item-901"><a href="/avvocato-cittadinanza-roma/" class="">Cittadinanza</a></li><li class="item-902"><a href="/avvocato-immigrazione-roma/" class="">Immigrazione</a></li><li class="item-197"><a href="/avvocato-recupero-crediti-roma/" class="">Recupero crediti</a></li></ul></li><li class="item-116 deeper dropdown parent"><span class="nav-header ">Approfondimenti</span>
<ul class="dropdown-menu"><li class="item-181b"><a href="/articoli/diritto-civile.html" class="">Articoli diritto civile</a></li><li class="item-182b"><a href="/articoli/lavoro.html" class="">Articoli diritto del lavoro</a></li><li class="item-191b"><a href="/articoli/diritto-di-famiglia.html" class="">Articoli diritto di famiglia</a></li><li class="item-192b"><a href="/articoli/sovraindebitamento.html" class="">Articoli sovraindebitamento</a></li><li class="item-195b"><a href="/articoli/infortunistica-stradale.html" class="">Infortunistica stradale</a></li></ul></li><li class="item-142"><a href="/domande-frequenti-f-a-q.html" class="">F.A.Q.</a></li><li class="item-121 deeper dropdown parent"><a href="/contattaci.html" class=" dropdown-toggle" title="Contatti – Avvocato Martinelli" data-toggle="dropdown">Contattaci<em class="caret"></em></a><ul class="dropdown-menu"><li class="item-160"><a href="/contattaci.html" class="" title="Contatti – Avvocato Martinelli">Chiama o richiedi richiamata</a></li><li class="item-162"><a href="/contattaci/privacy-cookies.html" class="">Privacy &amp; Cookies</a></li></ul></li></ul>
</div></div></div>
  </div>

</div>
<!-- //OFF-CANVAS SIDEBAR -->

					
				</div>

									<div class="t3-navbar-collapse navbar-collapse collapse"></div>
				
				<div class="t3-navbar navbar-collapse collapse">
					<div  class="t3-megamenu"  data-responsive="true">
<ul itemscope itemtype="http://www.schema.org/SiteNavigationElement" class="nav navbar-nav level0">
<li itemprop='name' class="current active" data-id="101" data-level="1">
<a itemprop='url' class=""  href="<?php echo $asor_home_url; ?>"  title="Avvocato Roma – Avv. Martinelli"   data-target="#">Home </a>

</li>
<li itemprop='name'  data-id="139" data-level="1">
<a itemprop='url' class=""  href="/avvocato-roma/"  title="Avvocato Roma"   data-target="#">Avvocato Roma </a>

</li>
<li itemprop='name'  data-id="140" data-level="1">
<a itemprop='url' class=""  href="/avvocato-domenico-martinelli/"  title="Avvocato Domenico Martinelli"   data-target="#">Avv. Martinelli </a>

</li>
<li itemprop='name' class="dropdown mega" data-id="141" data-level="1">
<a itemprop='url' class=" dropdown-toggle"  href="/funzionamento.html"   data-target="#" data-toggle="dropdown">Come funziona <em class="caret"></em></a>

<div class="nav-child dropdown-menu mega-dropdown-menu"  ><div class="mega-dropdown-inner">
<div class="row">
<div class="col-xs-12 mega-col-nav" data-width="12"><div class="mega-inner">
<ul itemscope itemtype="http://www.schema.org/SiteNavigationElement" class="mega-nav level1">
<li itemprop='name'  data-id="173" data-level="2">
<a itemprop='url' class=""  href="/funzionamento.html"   data-target="#">Primo contatto</a>

</li>
<li itemprop='name'  data-id="151" data-level="2">
<a itemprop='url' class=""  href="/funzionamento/codice-etico.html"   data-target="#">Codice etico </a>

</li>
</ul>
</div></div>
</div>
</div></div>
</li>
<li itemprop='name' class="dropdown mega" data-id="120" data-level="1">
<span class=" dropdown-toggle separator"   data-target="#" data-toggle="dropdown"> Lo Studio<em class="caret"></em></span>

<div class="nav-child dropdown-menu mega-dropdown-menu"  ><div class="mega-dropdown-inner">
<div class="row">
<div class="col-xs-12 mega-col-nav" data-width="12"><div class="mega-inner">
<ul itemscope itemtype="http://www.schema.org/SiteNavigationElement" class="mega-nav level1">
<li itemprop='name'  data-id="193" data-level="2">
<a itemprop='url' class=""  href="/lo-studio/avvocati.html"   data-target="#">Avvocati </a>

</li>
<li itemprop='name'  data-id="153" data-level="2">
<a itemprop='url' class=""  href="/lo-studio/sedi-operative.html"   data-target="#">Sede a Roma </a>

</li>
<li itemprop='name'  data-id="140b" data-level="2">
<a itemprop='url' class=""  href="/chi-siamo.html"   data-target="#">Chi siamo </a>

</li>
</ul>
</div></div>
</div>
</div></div>
</li>
<li itemprop='name' class="dropdown mega" data-id="184" data-level="1">
<span class=" dropdown-toggle separator"   data-target="#" data-toggle="dropdown"> Aree legali<em class="caret"></em></span>

<div class="nav-child dropdown-menu mega-dropdown-menu"  ><div class="mega-dropdown-inner">
<div class="row">
<div class="col-xs-12 mega-col-nav" data-width="12"><div class="mega-inner">
<ul itemscope itemtype="http://www.schema.org/SiteNavigationElement" class="mega-nav level1">
<li itemprop='name'  data-id="181" data-level="2">
<a itemprop='url' class=""  href="/avvocato-diritto-civile-roma/"   data-target="#">Diritto civile </a>

</li>
<li itemprop='name'  data-id="182" data-level="2">
<a itemprop='url' class=""  href="/avvocato-del-lavoro-roma/"   data-target="#">Diritto del lavoro </a>

</li>
<li itemprop='name'  data-id="191" data-level="2">
<a itemprop='url' class=""  href="/avvocato-diritto-famiglia-roma/"   data-target="#">Diritto di famiglia </a>

</li>
<li itemprop='name'  data-id="192" data-level="2">
<a itemprop='url' class=""  href="/avvocato-sovraindebitamento-roma/"   data-target="#">Sovraindebitamento </a>

</li>
<li itemprop='name'  data-id="195" data-level="2">
<a itemprop='url' class=""  href="/avvocato-incidenti-stradali-roma/"   data-target="#">Incidenti stradali </a>

</li>
<li itemprop='name'  data-id="196" data-level="2">
<a itemprop='url' class=""  href="/avvocato-malasanita-roma/"   data-target="#">Malasanità </a>

</li>
<li itemprop='name'  data-id="901" data-level="2">
<a itemprop='url' class=""  href="/avvocato-cittadinanza-roma/"   data-target="#">Cittadinanza </a>

</li>
<li itemprop='name'  data-id="902" data-level="2">
<a itemprop='url' class=""  href="/avvocato-immigrazione-roma/"   data-target="#">Immigrazione </a>

</li>
<li itemprop='name'  data-id="197" data-level="2">
<a itemprop='url' class=""  href="/avvocato-recupero-crediti-roma/"   data-target="#">Recupero crediti </a>

</li>
</ul>
</div></div>
</div>
</div></div>
</li>
<li itemprop='name' class="dropdown mega" data-id="116" data-level="1">
<span class=" dropdown-toggle separator"   data-target="#" data-toggle="dropdown"> Approfondimenti<em class="caret"></em></span>

<div class="nav-child dropdown-menu mega-dropdown-menu"  ><div class="mega-dropdown-inner">
<div class="row">
<div class="col-xs-12 mega-col-nav" data-width="12"><div class="mega-inner">
<ul itemscope itemtype="http://www.schema.org/SiteNavigationElement" class="mega-nav level1">
<li itemprop='name'  data-id="145" data-level="2">
<a itemprop='url' class=""  href="/articoli/diritto-civile.html"   data-target="#">Articoli diritto civile </a>

</li>
<li itemprop='name'  data-id="144" data-level="2">
<a itemprop='url' class=""  href="/articoli/lavoro.html"   data-target="#">Articoli diritto del lavoro </a>

</li>
<li itemprop='name'  data-id="143" data-level="2">
<a itemprop='url' class=""  href="/articoli/diritto-di-famiglia.html"   data-target="#">Articoli diritto di famiglia </a>

</li>
<li itemprop='name'  data-id="146" data-level="2">
<a itemprop='url' class=""  href="/articoli/sovraindebitamento.html"   data-target="#">Articoli sovraindebitamento </a>

</li>
<li itemprop='name'  data-id="147" data-level="2">
<a itemprop='url' class=""  href="/articoli/infortunistica-stradale.html"   data-target="#">Infortunistica stradale </a>

</li>
</ul>
</div></div>
</div>
</div></div>
</li>
<li itemprop='name'  data-id="142" data-level="1">
<a itemprop='url' class=""  href="/domande-frequenti-f-a-q.html"   data-target="#">F.A.Q. </a>

</li>
<li itemprop='name' class="dropdown mega" data-id="121" data-level="1">
<a itemprop='url' class=" dropdown-toggle"  href="/contattaci.html"  title="Contatti – Avvocato Martinelli"   data-target="#" data-toggle="dropdown">Contattaci <em class="caret"></em></a>

<div class="nav-child dropdown-menu mega-dropdown-menu"  ><div class="mega-dropdown-inner">
<div class="row">
<div class="col-xs-12 mega-col-nav" data-width="12"><div class="mega-inner">
<ul itemscope itemtype="http://www.schema.org/SiteNavigationElement" class="mega-nav level1">
<li itemprop='name'  data-id="160" data-level="2">
<a itemprop='url' class=""  href="/contattaci.html"  title="Contatti – Avvocato Martinelli"   data-target="#">Chiama o richiedi richiamata</a>

</li>
<li itemprop='name'  data-id="162" data-level="2">
<a itemprop='url' class=""  href="/contattaci/privacy-cookies.html"   data-target="#">Privacy &amp; Cookies </a>

</li>
</ul>
</div></div>
</div>
</div></div>
</li>
</ul>
</div>

				</div>
			</nav>
			<!-- //MAIN NAVIGATION -->
		</div>
	</div>
</header>
<!-- //HEADER -->

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {
  var body = document.body;
  var offCanvas = document.getElementById('t3-off-canvas');
  if (!offCanvas) return;

  // Desktop: open mega-menu on hover/focus instead of click.
  if (window.matchMedia('(min-width: 1025px)').matches) {
    var desktopMenu = document.querySelector('#t3-mainnav .t3-megamenu');
    if (desktopMenu) {
      var desktopDropdowns = desktopMenu.querySelectorAll('li.dropdown.mega');
      desktopDropdowns.forEach(function (item) {
        var trigger = item.querySelector(':scope > .dropdown-toggle');
        var panel = item.querySelector(':scope > .nav-child');
        if (!trigger || !panel) return;

        // Prevent Bootstrap click-toggle on desktop, keep normal link navigation.
        if (trigger.hasAttribute('data-toggle')) {
          trigger.setAttribute('data-original-toggle', trigger.getAttribute('data-toggle'));
          trigger.removeAttribute('data-toggle');
        }

        var openMenu = function () {
          item.classList.add('open');
          trigger.setAttribute('aria-expanded', 'true');
        };
        var closeMenu = function () {
          item.classList.remove('open');
          trigger.setAttribute('aria-expanded', 'false');
        };

        item.addEventListener('mouseenter', openMenu);
        item.addEventListener('mouseleave', closeMenu);
        item.addEventListener('focusin', openMenu);
        item.addEventListener('focusout', function (e) {
          if (!item.contains(e.relatedTarget)) closeMenu();
        });
      });
    }
  }

  function forceCloseOffCanvas() {
    body.classList.remove('off-canvas-open');
    var classes = body.className.split(/\s+/).filter(function (cls) {
      return cls && cls.indexOf('off-canvas-effect-') !== 0 && cls !== 'off-canvas-left' && cls !== 'off-canvas-right';
    });
    body.className = classes.join(' ');
    offCanvas.classList.remove('off-canvas-current');
    document.documentElement.classList.remove('noscroll');
    document.documentElement.style.top = '';
  }

  var closeBtn = offCanvas.querySelector('.close');
  if (closeBtn) {
    closeBtn.addEventListener('click', function (e) {
      e.preventDefault();
      forceCloseOffCanvas();
    });
  }

  offCanvas.addEventListener('click', function (e) {
    var clickedLink = e.target.closest('a');
    if (!clickedLink) return;
    if (clickedLink.getAttribute('data-toggle') === 'dropdown') return;
    forceCloseOffCanvas();
  });

  var isHomeLayout = !!document.querySelector('.t3-wrapper > .wrap.t3-slideshow');

  // Mobile/tablet: stesso comportamento pagine interne (hamburger in topbar).
  if (window.matchMedia('(max-width: 1024px)').matches) {
    if (!isHomeLayout) {
      var duplicatedTopNumber = document.querySelector('.ja-topbar .topbar-right .topbar-list .logo-item');
      if (duplicatedTopNumber) {
        duplicatedTopNumber.remove();
      }
    }

    var toggleBtn = document.querySelector('#t3-header .off-canvas-toggle');
    var slot = document.querySelector('.asor-mobile-topbar-stack .asor-mobile-hamburger-slot');
    if (!slot) {
      var stack = document.querySelector('.asor-mobile-topbar-stack');
      if (stack) {
        slot = document.createElement('div');
        slot.className = 'asor-mobile-hamburger-slot';
        stack.appendChild(slot);
      }
    }
    if (toggleBtn && slot && !slot.contains(toggleBtn)) {
      slot.appendChild(toggleBtn);
    }

    if (!isHomeLayout) {
      var legacyHeader = document.getElementById('t3-header');
      var legacyLogoCol = document.querySelector('#t3-header .logo');
      var legacyRow = document.querySelector('#t3-header > .container > .row');
      if (legacyLogoCol) {
        legacyLogoCol.remove();
      }
      if (legacyRow) {
        legacyRow.style.border = '0';
        legacyRow.style.background = 'transparent';
        legacyRow.style.minHeight = '0';
        legacyRow.style.height = '0';
        legacyRow.style.overflow = 'hidden';
      }
      if (legacyHeader) {
        legacyHeader.style.border = '0';
        legacyHeader.style.background = 'transparent';
        legacyHeader.style.minHeight = '0';
        legacyHeader.style.height = '0';
        legacyHeader.style.overflow = 'hidden';
      }
    }

    if (offCanvas && offCanvas.parentNode !== document.body) {
      document.body.appendChild(offCanvas);
    }
  }

  function asorClearForcedHeaderStyles() {
    ['padding-top', 'margin-top', 'padding', 'margin', 'height', 'min-height', 'top', 'display'].forEach(function (prop) {
      document.documentElement.style.removeProperty(prop);
      document.body.style.removeProperty(prop);
    });
    var wrapper = document.querySelector('.t3-wrapper');
    var topbar = document.querySelector('.ja-topbar');
    var homeHeader = document.querySelector('#t3-header.t3-header');
    var row = document.querySelector('.ja-topbar .container.asor-topbar-row');
    var logo = document.querySelector('.ja-topbar .asor-mobile-topbar-logo-link');
    [wrapper, topbar, homeHeader, row, logo].forEach(function (el) {
      if (!el) return;
      ['padding-top', 'margin-top', 'padding', 'margin', 'height', 'min-height', 'top', 'display', 'width', 'left', 'position'].forEach(function (prop) {
        el.style.removeProperty(prop);
      });
    });
  }

  function asorForceMobileHeaderLayout() {
    if (!window.matchMedia('(max-width: 991px)').matches) {
      asorClearForcedHeaderStyles();
      return;
    }
    var topbar = document.querySelector('.ja-topbar');
    if (topbar) {
      topbar.style.setProperty('height', 'auto', 'important');
      topbar.style.setProperty('min-height', '0', 'important');
      topbar.style.setProperty('padding', '0', 'important');
      topbar.style.setProperty('margin', '0', 'important');
      topbar.style.setProperty('overflow', 'visible', 'important');
    }
    document.querySelectorAll('.ja-topbar .asor-topbar-call-wrap, .ja-topbar .customtopbar-min913px, .ja-topbar .topbar-right.pull-right').forEach(function (el) {
      el.style.setProperty('display', 'none', 'important');
      el.style.setProperty('height', '0', 'important');
    });
    var row = document.querySelector('.ja-topbar .container.asor-topbar-row');
    if (row) {
      row.style.setProperty('display', 'block', 'important');
      row.style.setProperty('min-height', '0', 'important');
      row.style.setProperty('padding', '0 6px 2px', 'important');
      row.style.setProperty('overflow', 'visible', 'important');
    }
    var logo = document.querySelector('.ja-topbar .asor-mobile-topbar-logo-link');
    if (logo) {
      logo.style.setProperty('display', 'none', 'important');
    }
    var stack = document.querySelector('.ja-topbar .asor-mobile-topbar-stack');
    if (stack) {
      stack.style.setProperty('display', 'grid', 'important');
      stack.style.setProperty('grid-template-columns', 'minmax(0, 1fr) 44px', 'important');
      stack.style.setProperty('grid-template-rows', 'auto auto', 'important');
      stack.style.setProperty('align-items', 'start', 'important');
      stack.style.setProperty('position', 'relative', 'important');
      stack.style.setProperty('min-height', '0', 'important');
      stack.style.setProperty('padding', '6px 10px 8px', 'important');
    }
    document.querySelectorAll('.ja-topbar .asor-topbar-orari-text').forEach(function (el) {
      el.style.setProperty('display', 'none', 'important');
    });
    var floating = document.querySelector('.ja-topbar .asor-mobile-numero-floating');
    if (floating) {
      floating.style.setProperty('display', 'flex', 'important');
      floating.style.setProperty('position', 'static', 'important');
      floating.style.setProperty('grid-column', '1', 'important');
      floating.style.setProperty('grid-row', '2', 'important');
      floating.style.setProperty('justify-content', 'flex-start', 'important');
      floating.style.setProperty('left', 'auto', 'important');
      floating.style.setProperty('top', 'auto', 'important');
      floating.style.setProperty('right', 'auto', 'important');
      floating.style.setProperty('bottom', 'auto', 'important');
      floating.style.setProperty('transform', 'none', 'important');
      floating.style.setProperty('margin', '6px 0 0 0', 'important');
      floating.style.setProperty('z-index', '2', 'important');
    }
    var topbarEl = document.querySelector('.ja-topbar');
    if (topbarEl) {
      topbarEl.style.setProperty('min-height', '0', 'important');
      topbarEl.style.setProperty('height', 'auto', 'important');
    }
    var slot = document.querySelector('.ja-topbar .asor-mobile-hamburger-slot');
    if (slot) {
      slot.style.setProperty('z-index', '400', 'important');
      slot.style.setProperty('grid-column', '2', 'important');
      slot.style.setProperty('grid-row', '1', 'important');
      slot.style.setProperty('flex', '0 0 44px', 'important');
      slot.style.setProperty('margin-left', '0', 'important');
      slot.style.setProperty('justify-self', 'end', 'important');
    }
    var meta = document.querySelector('.ja-topbar .asor-mobile-topbar-meta');
    if (meta) {
      meta.style.setProperty('grid-column', '1', 'important');
      meta.style.setProperty('grid-row', '1', 'important');
      meta.style.setProperty('z-index', '3', 'important');
      meta.style.setProperty('max-width', 'none', 'important');
      meta.style.setProperty('overflow', 'visible', 'important');
    }
    document.querySelectorAll('.ja-topbar .asor-topbar-email-inline a.asor-topbar-email-link').forEach(function (el) {
      el.style.setProperty('overflow', 'visible', 'important');
      el.style.setProperty('text-overflow', 'clip', 'important');
      el.style.setProperty('max-width', 'none', 'important');
      el.style.setProperty('white-space', 'nowrap', 'important');
    });
    var nb = document.querySelector('.ja-topbar .asor-mobile-numero-floating .asor-numero-blu-forma');
    if (nb) {
      nb.style.setProperty('border-radius', '0', 'important');
      nb.style.setProperty('overflow', 'visible', 'important');
      nb.style.setProperty('padding', '0', 'important');
      nb.style.setProperty('background', 'transparent', 'important');
      nb.style.setProperty('border', '0', 'important');
      nb.style.setProperty('box-shadow', 'none', 'important');
    }
    document.querySelectorAll('nav.wrap.t3-navhelper .asor-numero-blu-forma').forEach(function (el) {
      el.style.setProperty('border-radius', '10px', 'important');
      el.style.setProperty('overflow', 'hidden', 'important');
      el.style.setProperty('background', '#fff', 'important');
      el.style.setProperty('border', '1px solid #1d428a', 'important');
      el.style.setProperty('padding', '0', 'important');
    });
  }

  asorForceMobileHeaderLayout();
  window.addEventListener('resize', asorForceMobileHeaderLayout);
});
</script>
