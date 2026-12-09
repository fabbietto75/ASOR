<?php
/**
 * Rendering pagine SEO strategiche — riusa markup/layout esistenti (masthead, article, sidebar).
 * Variabili attese in $asor_landing (array).
 */
if (!isset($asor_landing) || !is_array($asor_landing)) {
    return;
}

$L = $asor_landing;
$page_title = (string) ($L['title'] ?? 'ASOR');
$page_description = (string) ($L['description'] ?? '');
$page_keywords = (string) ($L['keywords'] ?? '');
$canonical_url = (string) ($L['canonical'] ?? '');
$faq_schema = $L['faq'] ?? array();
$h1 = (string) ($L['h1'] ?? $page_title);
$masthead_default = $h1 !== '' ? $h1 : $page_title;
$masthead = (string) ($L['masthead'] ?? $masthead_default);
$intro = (string) ($L['intro'] ?? '');
$problema = (string) ($L['problema'] ?? '');
$per_chi = (string) ($L['per_chi'] ?? '');
$casi = isset($L['casi']) && is_array($L['casi']) ? $L['casi'] : array();
$documenti = isset($L['documenti']) && is_array($L['documenti']) ? $L['documenti'] : array();
$metodo = isset($L['metodo']) && is_array($L['metodo']) ? $L['metodo'] : array();
$related = isset($L['related']) && is_array($L['related']) ? $L['related'] : array();
$cta_label = (string) ($L['cta_label'] ?? 'Chiama ASOR');
?>
<?php include ASOR_SITE_ROOT . '/includes/head.php'; ?>
<body>
<?php include ASOR_SITE_ROOT . '/includes/header.php'; ?>

	<!-- MASTHEAD -->
	<div class="wrap t3-masthead ">
			<div class="ja-masthead has-bg " >
	    <div class="ja-masthead-detail">
		<h3 class="ja-masthead-title"><?php echo htmlspecialchars($masthead, ENT_QUOTES, 'UTF-8'); ?></h3>
        	</div>
</div>
	</div>
	<!-- //MASTHEAD -->

<div id="t3-mainbody" class="container t3-mainbody">
	<div class="row">

		<!-- MAIN CONTENT -->
		<div id="t3-content" class="t3-content col-xs-12 col-sm-8 col-md-9">

<div class="item-page clearfix">

<article itemscope itemtype="http://schema.org/Article">
  <meta itemscope itemprop="mainEntityOfPage" itemType="https://schema.org/WebPage" itemid="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>"/>
	<meta itemprop="inLanguage" content="it-IT" />

<?php if ($h1 !== '') : ?>
<header class="article-header clearfix">
	<?php if (!empty($L['h1_brand'])) : ?>
	<h1 class="article-title asor-h1-brand" itemprop="headline">
		<span class="asor-h1-brand__mark">A.SO.R</span>
		<span class="asor-h1-brand__name">Avvocati Solidali Riuniti</span>
	</h1>
	<?php else : ?>
	<h1 class="article-title" itemprop="headline">
		<?php echo htmlspecialchars($h1, ENT_QUOTES, 'UTF-8'); ?>
	</h1>
	<?php endif; ?>
</header>
<?php endif; ?>

<section class="article-content clearfix" itemprop="articleBody">
	<p style="text-align: justify;"><?php echo $intro; ?></p>

	<div class="asor-pro-cta-box">
		<div class="asor-pro-cta-box__text">
			<strong>Chiama ASOR</strong>
			<span>Lun&ndash;Ven 09:00&ndash;20:30 &middot; Sab 09:00&ndash;13:00 &middot; Viale delle Medaglie d&rsquo;Oro 175, Roma</span>
		</div>
		<div class="asor-pro-cta-box__actions">
			<a class="asor-pro-btn asor-pro-btn--gold" href="tel:+390686872978" data-asor-cta="call_landing_top"><span class="asor-pro-ico" aria-hidden="true">&#9742;</span> <?php echo htmlspecialchars($cta_label, ENT_QUOTES, 'UTF-8'); ?>: 06 86872978</a>
			<a class="asor-pro-btn asor-pro-btn--outline" href="/contattaci.html" data-asor-cta="form_landing_top">Richiedi di essere ricontattato</a>
		</div>
	</div>

	<?php if ($problema !== '') : ?>
	<h2>Il problema che affrontiamo</h2>
	<p style="text-align: justify;"><?php echo $problema; ?></p>
	<?php endif; ?>

	<?php if ($per_chi !== '') : ?>
	<h2>A chi è rivolto</h2>
	<p style="text-align: justify;"><?php echo $per_chi; ?></p>
	<?php endif; ?>

	<?php if (count($casi) > 0) : ?>
	<h2>Situazioni tipiche</h2>
	<ul>
		<?php foreach ($casi as $caso) : ?>
		<li><?php echo htmlspecialchars((string) $caso, ENT_QUOTES, 'UTF-8'); ?></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>

	<?php if (count($documenti) > 0) : ?>
	<h2>Documenti utili da preparare</h2>
	<ul>
		<?php foreach ($documenti as $doc) : ?>
		<li><?php echo htmlspecialchars((string) $doc, ENT_QUOTES, 'UTF-8'); ?></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>

	<?php if (count($metodo) > 0) : ?>
	<h2>Come funziona il primo contatto</h2>
	<ol>
		<?php foreach ($metodo as $step) : ?>
		<li><?php echo htmlspecialchars((string) $step, ENT_QUOTES, 'UTF-8'); ?></li>
		<?php endforeach; ?>
	</ol>
	<?php endif; ?>

	<?php if (is_array($faq_schema) && count($faq_schema) > 0) : ?>
	<h2>Domande frequenti</h2>
	<?php foreach ($faq_schema as $faq) :
		$q = trim((string) ($faq['question'] ?? ''));
		$a = trim((string) ($faq['answer'] ?? ''));
		if ($q === '' || $a === '') {
			continue;
		}
	?>
	<h3><?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?></h3>
	<p style="text-align: justify;"><?php echo htmlspecialchars($a, ENT_QUOTES, 'UTF-8'); ?></p>
	<?php endforeach; ?>
	<?php endif; ?>

	<h2>Studio a Roma</h2>
	<p style="text-align: justify;">
		<strong>Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti</strong><br />
		Viale delle Medaglie d&rsquo;Oro 175, 00136 Roma<br />
		Telefono: <a href="tel:+390686872978">06 86872978</a><br />
		Email: <!--email_off--><a href="mailto:asor@asor.info">asor@asor.info</a><!--/email_off-->
	</p>

	<?php if (count($related) > 0) : ?>
	<h2>Altre aree di assistenza</h2>
	<ul>
		<?php foreach ($related as $rel) :
			$rh = (string) ($rel['href'] ?? '');
			$rl = (string) ($rel['label'] ?? '');
			if ($rh === '' || $rl === '') {
				continue;
			}
		?>
		<li><a href="<?php echo htmlspecialchars($rh, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($rl, ENT_QUOTES, 'UTF-8'); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>

	<p style="text-align: justify;">
		<a class="btn btn-primary" href="tel:+390686872978"><?php echo htmlspecialchars($cta_label, ENT_QUOTES, 'UTF-8'); ?></a>
		&nbsp;
		<a class="btn btn-success" href="/contattaci.html">Richiedi di essere ricontattato</a>
	</p>

	<p style="text-align: justify;"><em>La comunicazione rispetta trasparenza e correttezza deontologica: nessuna promessa di risultato e nessun riferimento a clienti identificabili.</em></p>
</section>

</article>

</div>
		</div>
		<!-- //MAIN CONTENT -->

		<!-- SIDEBAR RIGHT -->
		<div class="t3-sidebar t3-sidebar-right col-xs-12 col-sm-4 col-md-3">
			<?php include ASOR_SITE_ROOT . '/includes/asor-sidebar-chiamsub.php'; ?>
		</div>
		<!-- //SIDEBAR RIGHT -->
	</div>
</div>

<?php include ASOR_SITE_ROOT . '/includes/asor-navhelper-cta.php'; ?>
<?php include ASOR_SITE_ROOT . '/includes/footer.php'; ?>
</body>
</html>
