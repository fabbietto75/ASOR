<?php
/**
 * Articolo SEO conversion — riusa layout esistente (niente CSS nuovi).
 * Variabili in $asor_article (array).
 */
if (!isset($asor_article) || !is_array($asor_article)) {
    return;
}

$A = $asor_article;
$page_title = (string) ($A['title'] ?? 'ASOR');
$page_description = (string) ($A['description'] ?? '');
$page_keywords = (string) ($A['keywords'] ?? '');
$canonical_url = (string) ($A['canonical'] ?? '');
$faq_schema = isset($A['faq']) && is_array($A['faq']) ? $A['faq'] : array();
$h1 = (string) ($A['h1'] ?? $page_title);
$masthead = (string) ($A['masthead'] ?? $h1);
$masthead_desc = (string) ($A['masthead_desc'] ?? '');
$body_html = (string) ($A['body_html'] ?? '');
$cta_service = (string) ($A['cta_service'] ?? '/avvocato-domenico-martinelli/');
$cta_service_label = (string) ($A['cta_service_label'] ?? 'Parla con l\'Avvocato Martinelli');
?>
<?php include ASOR_SITE_ROOT . '/includes/head.php'; ?>
<body>
<?php include ASOR_SITE_ROOT . '/includes/header.php'; ?>

	<div class="wrap t3-masthead ">
			<div class="ja-masthead has-bg " >
	    <div class="ja-masthead-detail">
		<h3 class="ja-masthead-title"><?php echo htmlspecialchars($masthead, ENT_QUOTES, 'UTF-8'); ?></h3>
		<?php if ($masthead_desc !== '') : ?>
		  <div class="ja-masthead-description"><?php echo htmlspecialchars($masthead_desc, ENT_QUOTES, 'UTF-8'); ?></div>
		<?php endif; ?>
        	</div>
</div>
	</div>

<div id="t3-mainbody" class="container t3-mainbody">
	<div class="row">
		<div id="t3-content" class="t3-content col-xs-12 col-sm-8 col-md-9">
<div class="item-page clearfix">
<article itemscope itemtype="http://schema.org/Article">
  <meta itemscope itemprop="mainEntityOfPage" itemType="https://schema.org/WebPage" itemid="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>"/>
	<meta itemprop="inLanguage" content="it-IT" />

<header class="article-header clearfix">
	<h1 class="article-title" itemprop="headline"><?php echo htmlspecialchars($h1, ENT_QUOTES, 'UTF-8'); ?></h1>
</header>

<section class="article-content clearfix" itemprop="articleBody">
<?php echo $body_html; ?>

<p style="text-align:justify">
<strong>Hai bisogno di assistenza adesso?</strong><br />
Chiama l&rsquo;<strong>Avvocato Domenico Martinelli</strong> &ndash; ASOR Avvocati Solidali Riuniti:<br />
<a href="tel:+390686872978"><strong>06 86872978</strong></a> &middot; Lun&ndash;Ven 09:00&ndash;20:30 &middot; Sab 09:00&ndash;13:00<br />
Studio a Roma: Viale delle Medaglie d&rsquo;Oro 175<br />
<a href="<?php echo htmlspecialchars($cta_service, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($cta_service_label, ENT_QUOTES, 'UTF-8'); ?></a>
&nbsp;|&nbsp;
<a href="/contattaci.html">Richiedi di essere ricontattato</a>
</p>

<p style="text-align:justify"><em>Informazioni generali a scopo orientativo. Nessuna promessa di risultato. I dettagli del caso si affrontano direttamente con il professionista, nel rispetto del Codice Deontologico Forense.</em></p>
</section>
</article>
</div>
		</div>
		<div class="t3-sidebar t3-sidebar-right col-xs-12 col-sm-4 col-md-3">
			<?php include ASOR_SITE_ROOT . '/includes/asor-sidebar-chiamsub.php'; ?>
		</div>
	</div>
</div>

<?php include ASOR_SITE_ROOT . '/includes/asor-correlati.php'; ?>
<?php include ASOR_SITE_ROOT . '/includes/asor-navhelper-cta.php'; ?>
<?php include ASOR_SITE_ROOT . '/includes/footer.php'; ?>
</body>
</html>
