<!DOCTYPE html>
<?php
require_once __DIR__ . '/asor-root.php';
$asor_html_classes = array();
if (!empty($asor_is_home)) {
    $asor_html_classes = array('com_content', 'view-featured', 'itemid-101', 'home');
}
?>
<html lang="it"<?php echo $asor_html_classes ? ' class="' . htmlspecialchars(implode(' ', $asor_html_classes), ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>
<head>
<meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<meta name="generator" content="ASOR static PHP" />
	<?php $page_title = $page_title ?? "ASOR - Avvocati Solidali Riuniti"; ?>
<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, "UTF-8"); ?></title>
<?php
$site_url = 'https://asor.info';
$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$request_path = preg_replace('/\?.*/', '', $request_uri);
// Canonical allineato a Google: home = / (non /index.php), host senza www
if ($request_path === '/index.php' || $request_path === '/index.html') {
    $request_path = '/';
}
// Indirizzi pubblici sempre .html (anche se la pagina viene aperta come .php)
$request_path = preg_replace('/\.php$/', '.html', $request_path);
// Opzionale: nelle singole pagine puoi impostare $canonical_url prima di include head.php
if (empty($canonical_url)) {
    $canonical_url = $site_url . $request_path;
}
$default_description = 'Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti: assistenza legale a Roma in diritto civile, famiglia, lavoro, sovraindebitamento e risarcimento danni.';
$default_keywords = 'avvocato martinelli roma, ASOR, avvocati roma, diritto civile, diritto del lavoro, diritto di famiglia, sovraindebitamento';
$page_description = $page_description ?? $default_description;
$page_keywords = $page_keywords ?? $default_keywords;
$og_image = $og_image ?? '/images/Logo-ASOR-200px.png';
if (strpos($og_image, 'http://') !== 0 && strpos($og_image, 'https://') !== 0) {
    $og_image = $site_url . $og_image;
}

// Fallback SEO: se una pagina non imposta meta dedicate, creiamo valori piu utili per Google.
if (!isset($page_title) || trim((string) $page_title) === '') {
    $page_title = 'ASOR - Avvocati Solidali Riuniti';
}

$path_section = trim((string) strtok($request_path, '/'));
$is_article_page = preg_match('#^/articoli/[^/]+/[^/]+\.php$#', $request_path) === 1;
$section_labels = array(
  'articoli' => 'articoli legali',
  'servizi' => 'servizi legali',
  'lo-studio' => 'studio legale',
  'funzionamento' => 'funzionamento del servizio',
  'contattaci' => 'contatti',
);
$section_label = $section_labels[$path_section] ?? 'consulenza legale';
$title_plain = trim(preg_replace('/\s+\|\s+ASOR$/i', '', strip_tags((string) $page_title)));

// Algoritmo SEO dinamico: leggero, riusabile e centralizzato.
// Obiettivo: rafforzare intento di ricerca (informativo + commerciale locale)
// senza appesantire i template delle singole pagine.
$seo_cluster_map = array(
  'diritto-civile' => array(
    'label' => 'diritto civile',
    'local' => 'avvocato civilista roma',
    'intent' => 'causa civile'
  ),
  'lavoro' => array(
    'label' => 'diritto del lavoro',
    'local' => 'avvocato lavoro roma',
    'intent' => 'licenziamento illegittimo'
  ),
  'diritto-di-famiglia' => array(
    'label' => 'diritto di famiglia',
    'local' => 'avvocato matrimonialista roma',
    'intent' => 'separazione e divorzio'
  ),
  'infortunistica-stradale' => array(
    'label' => 'infortunistica stradale',
    'local' => 'avvocato risarcimento danni roma',
    'intent' => 'incidente stradale'
  ),
  'sovraindebitamento' => array(
    'label' => 'sovraindebitamento',
    'local' => 'avvocato sovraindebitamento roma',
    'intent' => 'esdebitazione'
  ),
  'normativa' => array(
    'label' => 'normativa legale',
    'local' => 'consulenza legale roma',
    'intent' => 'aggiornamenti giuridici'
  ),
  'news' => array(
    'label' => 'news legali',
    'local' => 'avvocato roma consulenza rapida',
    'intent' => 'tutela legale'
  )
);

$request_segments = array_values(array_filter(explode('/', trim($request_path, '/'))));
$article_cluster = $request_segments[1] ?? '';
$seo_cluster = $seo_cluster_map[$article_cluster] ?? null;

$truncate_meta = function ($value, $max_len = 160) {
  $clean = trim((string) $value);
  if (function_exists('mb_strlen') && function_exists('mb_substr')) {
    if (mb_strlen($clean, 'UTF-8') <= $max_len) {
      return $clean;
    }
    $cut = mb_substr($clean, 0, $max_len - 3, 'UTF-8');
    $last_space = mb_strrpos($cut, ' ', 0, 'UTF-8');
    if ($last_space !== false) {
      $cut = mb_substr($cut, 0, $last_space, 'UTF-8');
    }
    return rtrim($cut, " ,;:.") . '...';
  }
  if (strlen($clean) <= $max_len) {
    return $clean;
  }
  $cut = substr($clean, 0, $max_len - 3);
  $last_space = strrpos($cut, ' ');
  if ($last_space !== false) {
    $cut = substr($cut, 0, $last_space);
  }
  return rtrim($cut, " ,;:.") . '...';
};

if (!isset($page_description) || trim((string) $page_description) === '' || $page_description === $default_description) {
    $page_description = $title_plain . ' - ASOR: supporto e assistenza legale in ' . $section_label . '. Contenuti aggiornati, approccio pratico e tutela personalizzata a Roma.';
}

if ($seo_cluster !== null && $is_article_page) {
    $dynamic_description = $title_plain . ': guida rapida su ' . $seo_cluster['intent'] . ', tempi e possibili azioni. '
      . 'Supporto ASOR con ' . $seo_cluster['local'] . ' e contatto immediato.';
    $page_description = $truncate_meta($dynamic_description, 160);
}

if (!isset($page_keywords) || trim((string) $page_keywords) === '' || $page_keywords === $default_keywords) {
    $keywords_parts = array_filter(array_unique(array(
      strtolower($title_plain),
      'asor',
      'avvocati roma',
      'consulenza legale',
      $section_label
    )));
    $page_keywords = implode(', ', $keywords_parts);
}

if ($seo_cluster !== null && $is_article_page) {
    $existing_keywords = array_filter(array_map('trim', explode(',', (string) $page_keywords)));
    $boost_keywords = array(
      strtolower($title_plain),
      $seo_cluster['label'],
      $seo_cluster['local'],
      $seo_cluster['intent'],
      'avvocato roma',
      'consulenza legale',
      'chiama avvocato'
    );
    $page_keywords = implode(', ', array_values(array_unique(array_filter(array_merge($existing_keywords, $boost_keywords)))));
}

$og_type = $is_article_page ? 'article' : 'website';
$document_root = $_SERVER['DOCUMENT_ROOT'] ?? '';
$current_file_path = $document_root . $request_path;
$page_modified_iso = gmdate('c');
if ($current_file_path && is_file($current_file_path)) {
    $page_modified_iso = gmdate('c', (int) filemtime($current_file_path));
}
?>
<meta name="description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>" />
<meta name="keywords" content="<?php echo htmlspecialchars($page_keywords, ENT_QUOTES, 'UTF-8'); ?>" />
<link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:type" content="<?php echo htmlspecialchars($og_type, ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:site_name" content="Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti" />
<meta property="og:title" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:url" content="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>" />
<?php if ($is_article_page) : ?>
<meta property="article:modified_time" content="<?php echo htmlspecialchars($page_modified_iso, ENT_QUOTES, 'UTF-8'); ?>" />
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>" />
<meta name="twitter:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>" />
<meta name="twitter:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>" />
<script type="application/ld+json">
<?php
$organization_schema = array(
  '@context' => 'https://schema.org',
  '@type' => 'LegalService',
  'name' => 'ASOR - Avvocati Solidali Riuniti',
  'alternateName' => array(
    'Avv. Domenico Martinelli – ASOR',
    'Avvocati Solidali Riuniti'
  ),
  'url' => $site_url,
  'logo' => $site_url . '/images/Logo-ASOR-200px.png',
  'image' => $site_url . '/images/Logo-ASOR-200px.png',
  'email' => 'asor@asor.info',
  'telephone' => '+39 06 86872978',
  'priceRange' => '$$',
  'address' => array(
    '@type' => 'PostalAddress',
    'streetAddress' => "Viale Delle Medaglie D'Oro, 175",
    'addressLocality' => 'Roma',
    'postalCode' => '00136',
    'addressRegion' => 'RM',
    'addressCountry' => 'IT'
  ),
  'geo' => array(
    '@type' => 'GeoCoordinates',
    'latitude' => 41.91646414501528,
    'longitude' => 12.442404006800261
  ),
  'areaServed' => array(
    '@type' => 'City',
    'name' => 'Roma'
  ),
  'openingHoursSpecification' => array(
    array(
      '@type' => 'OpeningHoursSpecification',
      'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
      'opens' => '09:00',
      'closes' => '20:30'
    ),
    array(
      '@type' => 'OpeningHoursSpecification',
      'dayOfWeek' => 'Saturday',
      'opens' => '09:00',
      'closes' => '13:00'
    )
  ),
  'employee' => array(
    '@type' => 'Attorney',
    'name' => 'Domenico Martinelli',
    'jobTitle' => 'Avvocato',
    'worksFor' => array(
      '@type' => 'LegalService',
      'name' => 'ASOR - Avvocati Solidali Riuniti'
    ),
    'address' => array(
      '@type' => 'PostalAddress',
      'streetAddress' => "Viale Delle Medaglie D'Oro, 175",
      'addressLocality' => 'Roma',
      'postalCode' => '00136',
      'addressCountry' => 'IT'
    ),
    'telephone' => '+39 06 86872978',
    'url' => $site_url . '/avvocato-domenico-martinelli/'
  ),
  'sameAs' => array(
    'https://www.facebook.com/asor/'
  )
);
echo json_encode($organization_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>
<script type="application/ld+json">
<?php
$website_schema = array(
  '@context' => 'https://schema.org',
  '@type' => 'WebSite',
  'name' => 'ASOR - Avvocati Solidali Riuniti',
  'url' => $site_url,
  'inLanguage' => 'it-IT'
);
echo json_encode($website_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>
<?php if ($is_article_page) : ?>
<script type="application/ld+json">
<?php
$article_schema = array(
  '@context' => 'https://schema.org',
  '@type' => 'Article',
  'mainEntityOfPage' => array(
    '@type' => 'WebPage',
    '@id' => $canonical_url
  ),
  'headline' => $page_title,
  'description' => $page_description,
  'image' => array($og_image),
  'author' => array(
    '@type' => 'Person',
    'name' => 'Avv. Domenico Martinelli'
  ),
  'publisher' => array(
    '@type' => 'Organization',
    'name' => 'ASOR - Avvocati Solidali Riuniti – Avv. Domenico Martinelli',
    'logo' => array(
      '@type' => 'ImageObject',
      'url' => $site_url . '/images/Logo-ASOR-200px.png'
    )
  ),
  'dateModified' => $page_modified_iso,
  'inLanguage' => 'it-IT'
);
echo json_encode($article_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>
<?php endif; ?>
<?php if (isset($faq_schema) && is_array($faq_schema) && count($faq_schema) > 0) : ?>
<script type="application/ld+json">
<?php
$faq_items = array();
foreach ($faq_schema as $faq) {
  if (!is_array($faq)) {
    continue;
  }
  $question = trim((string) ($faq['question'] ?? ''));
  $answer = trim((string) ($faq['answer'] ?? ''));
  if ($question === '' || $answer === '') {
    continue;
  }
  $faq_items[] = array(
    '@type' => 'Question',
    'name' => $question,
    'acceptedAnswer' => array(
      '@type' => 'Answer',
      'text' => $answer
    )
  );
}
if (count($faq_items) > 0) {
  $faq_schema_ld = array(
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faq_items
  );
  echo json_encode($faq_schema_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}
?>
</script>
<?php endif; ?>
	<link href="/?format=feed&amp;type=rss" rel="alternate" type="application/rss+xml" title="RSS 2.0" />
	<link href="/?format=feed&amp;type=atom" rel="alternate" type="application/atom+xml" title="Atom 1.0" />
	<link rel="icon" href="/images/favicon/favicon.ico?v=asor-logo" sizes="any" />
	<link rel="icon" href="/images/favicon/favicon-32x32.png?v=asor-logo" type="image/png" sizes="32x32" />
	<link rel="icon" href="/images/favicon/favicon-16x16.png?v=asor-logo" type="image/png" sizes="16x16" />
	<link rel="apple-touch-icon" href="/images/favicon/apple-touch-icon.png?v=asor-logo" />
	<link rel="shortcut icon" href="/templates/ja_lawfirm/favicon.ico?v=asor-logo" type="image/x-icon" />
<?php require_once __DIR__ . '/asor-perf-helpers.php'; ?>
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link rel="dns-prefetch" href="https://www.googletagmanager.com" />
<?php if (!empty($asor_is_home)) : ?>
	<link rel="preload" as="image" href="/images/foto-di-sfondo-slideshow-home.jpg" fetchpriority="high" />
<?php endif; ?>
<?php
asor_preload_stylesheet('/templates/ja_lawfirm/local/css/bootstrap.css');
asor_preload_stylesheet('/templates/ja_lawfirm/local/css/template.css');
asor_preload_stylesheet('/templates/ja_lawfirm/css/custom.css?v=20260604-contatti-numero');
?>
	<link href="/templates/ja_lawfirm/css/asor-performance.css?v=20260604-perf-seo" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/local/css/bootstrap.css" rel="stylesheet" type="text/css" />
	<link href="/media/system/css/system.css" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/local/css/legacy-grid.css" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/fonts/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/local/css/template.css" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/local/css/megamenu.css" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/local/css/off-canvas.css" rel="stylesheet" type="text/css" />
	<link rel="preload" href="https://fonts.googleapis.com/css?family=Playfair+Display|Poppins:400,600,700&amp;display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'" />
	<noscript><link href="https://fonts.googleapis.com/css?family=Playfair+Display|Poppins:400,600,700&amp;display=swap" rel="stylesheet" /></noscript>
	<link href="/templates/ja_lawfirm/fonts/icofont/css/icofont.css" rel="stylesheet" type="text/css" />
<?php
asor_defer_stylesheet('/templates/ja_lawfirm/js/swiper/swiper.css');
asor_defer_stylesheet('/templates/ja_lawfirm/js/gray-gh-pages/css/gray.min.css');
?>
	<link href="/templates/ja_lawfirm/css/custom.css?v=20260604-contatti-numero" rel="stylesheet" type="text/css" />
<?php if (!empty($asor_is_home)) : ?>
	<link href="/templates/ja_lawfirm/css/custom-joomla-home.css?v=20260604-slide-transparent" rel="stylesheet" type="text/css" />
<?php endif; ?>
<?php
asor_defer_stylesheet('/templates/ja_lawfirm/local/css/layouts/docs.css');
asor_defer_stylesheet('/plugins/system/jabuilder/assets/css/jabuilder.css');
asor_defer_stylesheet('https://fonts.googleapis.com/icon?family=Material+Icons');
asor_defer_stylesheet('https://asor.info/media/com_acymailing/css/module_default.css?v=1536556626');
asor_defer_stylesheet('/templates/ja_lawfirm/local/acm/features-intro/css/style.css');
asor_defer_stylesheet('/modules/mod_jaquickcontact/assets/css/style.css');
asor_defer_stylesheet('/templates/ja_lawfirm/local/acm/slideshow/css/style.css');
asor_defer_stylesheet('/plugins/system/cookiehint/css/style.css?e99df8d39d4660262449280a283399ba');
?>
	<link href="/templates/ja_lawfirm/css/asor-desktop-topbar.css?v=20260607-numero-plus20" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-topbar-joomla-sizes.css?v=20260520-2140-joomla-sizes" rel="stylesheet" type="text/css" />
<?php if (!empty($asor_is_home)) : ?>
<?php
asor_defer_stylesheet('/templates/ja_lawfirm/css/asor-mobile-home-layout.css?v=20260604-perf-seo');
asor_defer_stylesheet('/templates/ja_lawfirm/css/asor-features-92-storia.css?v=20260604-safari-no-h3');
asor_defer_stylesheet('/templates/ja_lawfirm/css/asor-features-95-perche.css?v=20260604-perf-seo');
?>
	<link href="/templates/ja_lawfirm/css/asor-features-94-cover.css?v=20260604-ultime-novita-joomla" rel="stylesheet" type="text/css" />
<?php endif; ?>
	<style type="text/css">
#toTop {width:100px;z-index: 10;border: 1px solid #333; background:#121212; text-align:center; padding:5px; position:fixed; bottom:0px; right:0px; cursor:pointer; display:none; color:#fff;text-transform: lowercase; font-size: 0.7em;}
#redim-cookiehint-bottom {position: fixed; z-index: 99999; left: 0px; right: 0px; bottom: 0px; top: auto !important;}
	</style>
	
	
	
	
	

	
<!-- META FOR IOS & HANDHELD -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
	<style type="text/stylesheet">
		@-webkit-viewport   { width: device-width; }
		@-moz-viewport      { width: device-width; }
		@-ms-viewport       { width: device-width; }
		@-o-viewport        { width: device-width; }
		@viewport           { width: device-width; }
	</style>
	
<meta name="HandheldFriendly" content="true"/>
<meta name="apple-mobile-web-app-capable" content="YES"/>
<!-- //META FOR IOS & HANDHELD -->




<!-- Le HTML5 shim and media query for IE8 support -->
<!--[if lt IE 9]>


<![endif]-->

<!-- Google tag (gtag.js): GA4 + Google Ads — un solo dataLayer -->
<!-- Event snippet: gtag_report_conversion() su click “chiama ora” (contattaci.php) -->

<script src="/media/zen/js/jquery/jquery-1.8.2.min.js" type="text/javascript"></script>
<script src="/media/zen/js/jquery/jquery-noconflict.js" type="text/javascript"></script>
<script src="/t3-assets/js/js-05cb0-26200.js" defer type="text/javascript"></script>
<script src="/media/com_acymailing/js/acymailing_module.js?v=580" defer type="text/javascript"></script>
<script src="/t3-assets/js/js-dbe19-26200.js" defer type="text/javascript"></script>
<!--[if lt IE 9]>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js" type="text/javascript"></script>
<script src="/plugins/system/t3/base-bs3/js/respond.min.js" type="text/javascript"></script>
<![endif]-->
<script src="https://www.googletagmanager.com/gtag/js?id=G-F69V2JLSJG" async type="text/javascript"></script>
<script data-cfasync="false" src="/includes/asor-email-mailto.js?v=20260515-mobile-header" type="text/javascript"></script>
<script data-cfasync="false" src="/includes/asor-contact-form.js?v=20260515-captcha2" defer type="text/javascript"></script>
<script type="text/javascript">window.JoomlaConfig={"csrf.token":"57e5a084214f983ef669080767c21f26","system.paths":{"root":"","base":""}};</script>
<script type="text/javascript">
jQuery(window).on('load',  function() {
				new JCaption('img.caption');
			});
(function($) {	$(document).ready(function() {		$(".zen-container").fitVids();	});})(jQuery);
	if(typeof acymailingModule == 'undefined'){
				var acymailingModule = Array();
			}
			
			acymailingModule['emailRegex'] = /^[a-z0-9!#$%&\'*+\/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&\'*+\/=?^_`{|}~-]+)*\@([a-z0-9-]+\.)+[a-z0-9]{2,10}$/i;

			acymailingModule['NAMECAPTION'] = 'Name';
			acymailingModule['NAME_MISSING'] = 'Please enter your name';
			acymailingModule['EMAILCAPTION'] = 'E-mail';
			acymailingModule['VALID_EMAIL'] = 'Please enter a valid e-mail address';
			acymailingModule['ACCEPT_TERMS'] = 'Please check the Terms and Conditions';
			acymailingModule['CAPTCHA_MISSING'] = 'The captcha is invalid, please try again';
			acymailingModule['NO_LIST_SELECTED'] = 'Please select the lists you want to subscribe to';
		
jQuery(function($) {
      var runTooltipInit = function () {
			 $('.hasTip').each(function() {
				var title = $(this).attr('title');
				if (title) {
					var parts = title.split('::', 2);
					var mtelement = document.id(this);
					mtelement.store('tip:title', parts[0]);
					mtelement.store('tip:text', parts[1]);
				}
			});
			var JTooltips = new Tips($('.hasTip').get(), {"maxTitleChars": 50,"fixed": false});
      };
      if (window.requestIdleCallback) {
        window.requestIdleCallback(runTooltipInit, { timeout: 2000 });
      } else {
        window.setTimeout(runTooltipInit, 600);
      }
		});
	</script>
<script type="text/javascript">
		//<![CDATA[
		if (navigator.userAgent.match(/IEMobile\/10\.0/)) {
			var msViewportStyle = document.createElement("style");
			msViewportStyle.appendChild(
				document.createTextNode("@-ms-viewport{width:auto!important}")
			);
			document.getElementsByTagName("head")[0].appendChild(msViewportStyle);
		}
		//]]>
	</script>
<script type="text/javascript">
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('set', 'allow_ad_personalization_signals', false);
  gtag('js', new Date());
  gtag('config', 'G-F69V2JLSJG');
  gtag('config', 'G-74E6FYF615');
  gtag('config', 'AW-11040668482');
  gtag('config', 'AW-11040668482/zqv7CNWFjvIYEML2zJAp', {
    'phone_conversion_number': '06 86 872 978'
  });
  function gtag_report_conversion(url) {
    var callback = function () {
      if (typeof url !== 'undefined') {
        window.location = url;
      }
    };
    gtag('event', 'conversion', {
      'send_to': 'AW-11040668482/LgJKCIe6j_IYEML2zJAp',
      'event_callback': callback
    });
    return false;
  }
</script>
<style id="asor-desktop-numero-center">
@media (min-width: 993px) {
  html body .ja-topbar .container.asor-topbar-row,
  html.itemid-101.home .ja-topbar .container.asor-topbar-row {
    display: flex !important;
    justify-content: space-between !important;
    position: relative !important;
  }
  html body .ja-topbar .asor-topbar-call-wrap,
  html body .ja-topbar .asor-topbar-call-wrap--wide,
  html body .ja-topbar .asor-topbar-call-wrap.asor-topbar-numero-center,
  html.itemid-101.home .ja-topbar .asor-topbar-call-wrap,
  html.itemid-101.home .ja-topbar .asor-topbar-call-wrap.asor-topbar-numero-center {
    position: absolute !important;
    left: 50% !important;
    top: 50% !important;
    transform: translate(-50%, -50%) !important;
    -webkit-transform: translate(-50%, -50%) !important;
    grid-column: unset !important;
    justify-self: unset !important;
    margin: 0 !important;
  }
  html body .ja-topbar .topbar-right.pull-right,
  html.itemid-101.home .ja-topbar .topbar-right.pull-right {
    grid-column: unset !important;
  }
}
</style>
	<link href="/templates/ja_lawfirm/css/asor-mobile-overrides-final.css?v=20260604-mobile-numero-left" rel="stylesheet" type="text/css" />
<?php if (!empty($asor_is_home)) : ?>
	<link href="/templates/ja_lawfirm/css/asor-mobile-features129-swiper.css?v=20260604-mobile-1slide" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-mobile-form-ja.css?v=20260603-form-tel" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-mobile-joomla-sync.css?v=20260603-hero-desc-gap" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-hero-logo-form-fix.css?v=20260608-form-black-text2" rel="stylesheet" type="text/css" />
<?php endif; ?>
	<link href="/templates/ja_lawfirm/css/asor-navhelper-cta.css?v=20260604-btn-346x58" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-sidebar-restore.css?v=20260520-sidebar-restore" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-icons-fix.css?v=20260603-numero-up20-r20-fix" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-responsive-universal.css?v=20260603-responsive" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-legacy-browser-fix.css?v=20260607-cedim-single-logo" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-tablet-home-fix.css?v=20260604-mobile-photo-70pct" rel="stylesheet" type="text/css" />
<?php if (!empty($asor_is_home)) : ?>
	<link href="/templates/ja_lawfirm/css/asor-features-129-no-blue-box.css?v=20260604-joomla-436a8a-bar" rel="stylesheet" type="text/css" />
	<link href="/templates/ja_lawfirm/css/asor-features-129-final.css?v=20260604-fascia-495d6a" rel="stylesheet" type="text/css" />
<style id="asor-129-no-blue-inline">
/* Ultima regola sync: slide/link foto trasparenti (batte custom-joomla-home e features-intro defer) */
html body.itemid-101.home.asor-home #acm-features-129 .swiper-slide.col,
html body.itemid-101 #acm-features-129.acm-features.style-1 .swiper-slide,
html body #acm-features-129 .swiper-slide > a,
html body #acm-features-129 .asor-129-photo,
html body #acm-features-129 .asor-129-photo a,
html body .t3-wrapper:has(> .wrap.t3-slideshow) #acm-features-129 .container,
html body .t3-wrapper:has(> .wrap.t3-slideshow) #acm-features-129 .relative,
html body .t3-wrapper:has(> .wrap.t3-slideshow) #acm-features-129 .swiper-wrapper,
html body .t3-wrapper:has(> .wrap.t3-slideshow) #acm-features-129 .swiper-container,
html body .t3-wrapper:has(> .wrap.t3-slideshow) #acm-features-129.acm-features.style-1,
body.itemid-101 #acm-features-129 .container,
body.itemid-101 #acm-features-129 .relative,
body.itemid-101 #acm-features-129 .swiper-wrapper,
body.itemid-101 #acm-features-129 .swiper-container {
  background: transparent !important;
  background-color: transparent !important;
  background-image: none !important;
}
html body #acm-features-129.acm-features.style-1 {
  padding-top: 0 !important;
  padding-bottom: 0 !important;
}
html body #acm-features-129 .features-item,
html body #acm-features-129 .asor-129-label.features-item {
  background-color: rgba(36, 59, 85, 0.78) !important;
  background: rgba(36, 59, 85, 0.78) !important;
  padding: 19px 5px 0 5px !important;
  margin: -26px auto 0 auto !important;
  margin-left: auto !important;
  margin-right: auto !important;
  display: block !important;
  width: 300px !important;
  max-width: 300px !important;
  min-width: 300px !important;
  position: relative !important;
  text-align: center !important;
}
html body #acm-features-129 .features-title,
html body #acm-features-129 .features-title a {
  color: #c29032 !important;
  background: transparent !important;
}
</style>
<?php endif; ?>
<?php if (!empty($asor_is_home)) : ?>
<style id="asor-features-92-safari-kill">
/* Home "Una storia unica": niente logo da ::before (Safari mostra ? se content:url fallisce) */
html.itemid-101.home.asor-home #acm-features-92.asor-home-storia-unica h3::before,
html.itemid-101.home.asor-home #acm-features-92.asor-home-storia-unica h3::after,
body.asor-home.itemid-101 #acm-features-92.asor-home-storia-unica h3::before,
body.asor-home.itemid-101 #acm-features-92.asor-home-storia-unica h3::after {
  content: "" !important;
  display: none !important;
  width: 0 !important;
  height: 0 !important;
  max-width: 0 !important;
  max-height: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  border: 0 !important;
  background: none !important;
  background-image: none !important;
  visibility: hidden !important;
  opacity: 0 !important;
  overflow: hidden !important;
  pointer-events: none !important;
}
html.itemid-101.home.asor-home #acm-features-92.asor-home-storia-unica .block-divider {
  display: block !important;
  width: 72px !important;
  height: 3px !important;
  margin: 10px auto 14px !important;
  background: #d4b56a !important;
  background-image: none !important;
  border: 0 !important;
}
</style>
<?php endif; ?>
	<link href="/templates/ja_lawfirm/css/asor-desktop-crossbrowser-fix.css?v=20260608-avvocati-intro3" rel="stylesheet" type="text/css" />
<?php if (!empty($asor_is_home)) : ?>
<style id="asor-hero-cedim-single-logo">
/* Hero CEDIM: un solo logo (img) — batte custom.css @media 1770–1930px su monitor 21,5" */
html.itemid-101.home #acm-slideshow-89 .slider-content-inner.container.asor-hero-cedim::before,
html.itemid-101 #acm-slideshow-89 .slider-content-inner.container.asor-hero-cedim::before,
body.asor-home.itemid-101 #acm-slideshow-89 .slider-content-inner.container.asor-hero-cedim::before,
body.asor-home #acm-slideshow-89 .asor-hero-cedim::before,
html.itemid-101.home #acm-slideshow-89 .asor-hero-cedim h1::before,
body.asor-home #acm-slideshow-89 .asor-hero-cedim h1::before {
  display: none !important;
  visibility: hidden !important;
  content: none !important;
  width: 0 !important;
  height: 0 !important;
  max-width: 0 !important;
  max-height: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: hidden !important;
  position: absolute !important;
  pointer-events: none !important;
  opacity: 0 !important;
  background: none !important;
  background-image: none !important;
}
html.itemid-101.home #acm-slideshow-89 .asor-hero-cedim .asor-hero-logo,
body.asor-home #acm-slideshow-89 .asor-hero-cedim .asor-hero-logo {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
}
</style>
<style id="asor-hero-cards-center">
/* 4 foto hero: stesso asse del logo/testo (container 1140px centrato) */
@media (min-width: 992px) {
  html.itemid-101.home #acm-features-129.acm-features.style-1,
  html.itemid-101 #acm-features-129.acm-features.style-1,
  body.asor-home #acm-features-129.acm-features.style-1,
  .itemid-101 #acm-features-129 {
    width: 100% !important;
    max-width: 100% !important;
    margin-left: auto !important;
    margin-right: auto !important;
  }
  html.itemid-101.home #acm-features-129 .container,
  html.itemid-101 #acm-features-129 .container,
  body.asor-home #acm-features-129 .container {
    margin-left: auto !important;
    margin-right: auto !important;
    max-width: 1140px !important;
    width: 100% !important;
    float: none !important;
  }
  html.itemid-101.home #acm-features-129 .swiper-wrapper,
  html.itemid-101 #acm-features-129 .swiper-wrapper,
  body.asor-home #acm-features-129 .swiper-wrapper {
    display: flex !important;
    justify-content: center !important;
    transform: none !important;
    width: 100% !important;
  }
  html.itemid-101.home #acm-features-129 .asor-129-slide,
  html.itemid-101 #acm-features-129 .asor-129-slide,
  body.asor-home #acm-features-129 .asor-129-slide {
    flex: 0 0 25% !important;
    width: 25% !important;
    max-width: 25% !important;
    text-align: center !important;
    align-items: center !important;
  }
  html.itemid-101.home #acm-features-129 .asor-129-photo,
  html.itemid-101 #acm-features-129 .asor-129-photo,
  body.asor-home #acm-features-129 .asor-129-photo,
  html.itemid-101.home #acm-features-129 .features-image,
  body.asor-home #acm-features-129 .features-image {
    margin-left: auto !important;
    margin-right: auto !important;
    object-position: center center !important;
  }
}
</style>
<style id="asor-hero-books-after-num">
/* Ultima regola: niente fascia #495d6a tra hero e numeri */
html body .t3-wrapper:has(> .wrap.t3-slideshow) section.wrap.t3-sections > .section-inner:first-of-type,
html.itemid-101.home body.asor-home section.wrap.t3-sections > .section-inner:first-of-type,
body.asor-home.itemid-101 section.wrap.t3-sections > .section-inner:first-of-type {
  background: transparent !important;
  background-color: transparent !important;
}
html body .t3-wrapper:has(> .wrap.t3-slideshow) #acm-features-129.acm-features.style-1,
html.itemid-101.home body.asor-home #acm-features-129.acm-features.style-1,
body.asor-home.itemid-101 #acm-features-129.acm-features.style-1 {
  background: transparent !important;
  background-color: transparent !important;
}
</style>
<?php endif; ?>
<style id="asor-form-black-text">
/* Form home — testi sempre neri (batte CSS bianchi / cache / fogli differiti) */
div#ja-form .ja-contact-form .block-title,
div#ja-form .ja-contact-form .form-info,
div#ja-form .ja-contact-form .form-info p,
div#ja-form .ja-contact-form .form-info a,
div#ja-form .ja-contact-form label,
div#ja-form .ja-contact-form .asor-math-captcha-label,
div#ja-form .ja-contact-form .asor-math-captcha-label strong,
div#ja-form #ja_quicks_contact label,
div#ja-form #row_term_condition label,
div#ja-form #row_term_condition label a,
div#ja-form ul.form-list li label,
div#ja-form .asor-math-captcha-label,
div#ja-form .asor-form-phone-link,
div#ja-form .asor-form-phone-number,
html body #ja-form .ja-contact-form a:not(.btn-primary):not(.btn) {
  color: #000000 !important;
}
div#ja-form ul.form-list li .btn-primary,
div#ja-form #ac-submit {
  color: #ffffff !important;
}
</style>
	<script>!function(e){"use strict";var t=function(t,n){var o,i=e.document,r=i.createElement("link");if(n)o=n;else{var a=(i.body||i.getElementsByTagName("head")[0]).childNodes;o=a[a.length-1]}var l=i.styleSheets;r.rel="stylesheet",r.href=t,r.media="only x",function e(t){if(i.body)return t();setTimeout(function(){e(t)})}(function(){o.parentNode.insertBefore(r,n?o:o.nextSibling)});var f=function(e){for(var t=r.href,n=l.length;n--;)if(l[n].href===t)return e();setTimeout(function(){f(e)})};return r.addEventListener&&r.addEventListener("load",function(){this.media="all"}),r.onloadcssdefined=f,f(function(){r.media="all"}),r};"undefined"!=typeof exports?exports.loadCSS=t:e.loadCSS=t}("undefined"!=typeof global?global:this);</script>
<link href="/templates/ja_lawfirm/css/asor-pro-2026.css?v=20261130-menu3" rel="stylesheet" type="text/css" />
<link href="/templates/ja_lawfirm/css/asor-home-2026-12.css?v=20261209-12" rel="stylesheet" type="text/css" />
</head>
