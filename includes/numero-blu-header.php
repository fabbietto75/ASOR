<?php
/**
 * CTA telefono ASOR — grafica blu originale (PNG) per topbar, footer, navhelper, articoli.
 * $asor_nb_modifier: 'asor-numero-blu-forma--compact' | '--footer' | '--floating' | '--navhelper' | '--inline'
 * $asor_nb_loading: 'eager' (default, compatibile Safari vecchi) | 'lazy'
 */
if (!defined('ASOR_SITE_ROOT')) {
	require_once __DIR__ . '/asor-root.php';
}
$asor_nb_modifier = $asor_nb_modifier ?? '';
$asor_nb_loading = $asor_nb_loading ?? 'eager';
$asor_nb_class = trim('asor-numero-blu-forma ' . $asor_nb_modifier);
$asor_nb_src = '/images/numero_blu_asor_cta.png?v=20260603-blu-v3';
?>
<a href="tel:+390686872978" class="<?php echo htmlspecialchars($asor_nb_class, ENT_QUOTES, 'UTF-8'); ?>" title="Chiama l&#39;Avvocato Martinelli" aria-label="Chiama l&#39;Avvocato Martinelli allo 06 86872978">
	<img class="asor-numero-blu-img" src="<?php echo htmlspecialchars($asor_nb_src, ENT_QUOTES, 'UTF-8'); ?>" alt="Chiama l&#39;Avvocato Martinelli — 06 86872978" width="500" height="250" loading="<?php echo htmlspecialchars($asor_nb_loading, ENT_QUOTES, 'UTF-8'); ?>" decoding="sync" onerror="this.closest('.asor-numero-blu-forma').classList.add('asor-numero-blu-forma--img-failed'); this.style.display='none';" />
	<span class="asor-numero-blu-fallback" aria-hidden="true">06&nbsp;86872978</span>
</a>
