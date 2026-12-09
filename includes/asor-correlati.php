<?php
/**
 * Riquadri "Leggi anche": 3 articoli collegati, in fondo agli articoli e alle FAQ,
 * subito prima della fascia A.SO.R e del piè di pagina.
 * Prima gli articoli dello stesso tema, poi le guide principali degli altri temi.
 */
if (defined('ASOR_CORRELATI_RENDERED')) {
    return;
}
define('ASOR_CORRELATI_RENDERED', true);

$asor_art = include __DIR__ . '/asor-articoli-dati.php';
$asor_path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$asor_path = preg_replace('/\.php$/', '.html', $asor_path);

$asor_self = null;
foreach ($asor_art as $a) {
    if ($a['u'] === $asor_path) { $asor_self = $a; break; }
}
$asor_topic = $asor_self ? $asor_self['topic'] : '';
// ordine stabile ma diverso da pagina a pagina
$asor_seed = crc32($asor_path);
$asor_rank = function ($a) use ($asor_seed) { return crc32($a['u'] . $asor_seed); };

$asor_same = array();
$asor_other = array();
foreach ($asor_art as $a) {
    if ($a['u'] === $asor_path) { continue; }
    if ($asor_topic !== '' && $a['topic'] === $asor_topic) { $asor_same[] = $a; }
    elseif ($a['guida']) { $asor_other[] = $a; }
}
usort($asor_same, function ($x, $y) use ($asor_rank) { return ($y['guida'] <=> $x['guida']) ?: ($asor_rank($x) <=> $asor_rank($y)); });
usort($asor_other, function ($x, $y) use ($asor_rank) { return $asor_rank($x) <=> $asor_rank($y); });

$asor_pick = array();
$asor_seen = array($asor_self ? mb_strtolower($asor_self['t']) : '' => true);
$asor_topics_used = array();
$asor_imgs = array($asor_self ? $asor_self['img'] : '' => true);
foreach (array_merge(array_slice($asor_same, 0, 2), $asor_other, $asor_same) as $a) {
    $k = mb_strtolower($a['t']);
    if (isset($asor_seen[$k]) || isset($asor_imgs[$a['img']])) { continue; }
    // dagli altri temi, al massimo una scheda per tema
    if ($a['topic'] !== $asor_topic) {
        if (isset($asor_topics_used[$a['topic']])) { continue; }
        $asor_topics_used[$a['topic']] = true;
    }
    $asor_seen[$k] = true;
    $asor_imgs[$a['img']] = true;
    $asor_pick[] = $a;
    if (count($asor_pick) === 3) { break; }
}
if (count($asor_pick) === 0) { return; }
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<section class="asor-correlati" aria-labelledby="asor-correlati-titolo">
	<div class="asor-correlati__inner">
		<p class="asor-correlati__kicker">Continua a leggere</p>
		<h2 class="asor-correlati__title" id="asor-correlati-titolo">Leggi anche</h2>
		<div class="asor-correlati__grid">
			<?php foreach ($asor_pick as $a) : ?>
			<article class="asor-correlati__card">
				<a class="asor-correlati__link" href="<?php echo $h($a['u']); ?>" data-asor-cta="correlati">
					<span class="asor-correlati__img"><img src="<?php echo $h($a['img']); ?>" alt="" loading="lazy" width="400" height="250" /></span>
					<span class="asor-correlati__body">
						<span class="asor-correlati__cat"><?php echo $h($a['cat']); ?></span>
						<span class="asor-correlati__name"><?php echo $h($a['t']); ?></span>
						<span class="asor-correlati__more">Leggi l&rsquo;articolo <span aria-hidden="true">&rarr;</span></span>
					</span>
				</a>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
