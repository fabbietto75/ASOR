<?php
declare(strict_types=1);

function g_menu(): array
{
    return [
        'index' => ['Cruscotto', 'M3 13h8V3H3zm0 8h8v-6H3zm10 0h8V11h-8zm0-18v6h8V3z', ['admin', 'segreteria']],
        'visite' => ['Visite al sito', 'M3 3v18h18v-2H5V3zm4 12 4-4 3 3 5-6 1.4 1.4L14 16l-3-3-2.6 2.6z', ['admin']],
        'campagne' => ['Campagne Google Ads', 'M12 2 1 21h22zm0 4.5L19.5 19h-15z', ['admin']],
        'parole' => ['Claude: parole chiave', 'M12 2a7 7 0 0 0-4 12.7V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.3A7 7 0 0 0 12 2zm-3 18h6v2H9z', ['admin']],
        'articoli' => ['Articoli e pagine', 'M4 4h16v2H4zm0 4h10v2H4zm0 4h16v2H4zm0 4h10v2H4zm13-1 3-3 1.4 1.4L17 18l-2.4-2.4L16 14.2z', ['admin']],
        'clienti' => ['Clienti e contatti', 'M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-8 0a3 3 0 1 0-3-3 3 3 0 0 0 3 3zm0 2c-2.3 0-7 1.2-7 3.5V19h7v-2.5c0-.9.4-1.8 1-2.5a10 10 0 0 0-1-.1zm8 0c-2.7 0-8 1.3-8 4v2h16v-2c0-2.7-5.3-4-8-4z', ['admin', 'segreteria']],
        'banner' => ['Banner', 'M3 5h18v14H3zm2 2v10h14V7zm2 8 3-4 2 3 2-2 3 3z', ['admin']],
        'report' => ['Report da inviare', 'M6 2h9l5 5v15H6zm8 1.5V8h4.5zM8 12h8v2H8zm0 4h8v2H8z', ['admin']],
        'google-ads' => ['Collegamento Ads', 'M10.6 13.4a1 1 0 0 1 0-1.4l3.5-3.5a3 3 0 1 1 4.2 4.2l-1.8 1.8-1.4-1.4 1.8-1.8a1 1 0 1 0-1.4-1.4l-3.5 3.5a1 1 0 0 1-1.4 0zm2.8-2.8a1 1 0 0 1 0 1.4l-3.5 3.5a3 3 0 1 1-4.2-4.2l1.8-1.8 1.4 1.4-1.8 1.8a1 1 0 1 0 1.4 1.4l3.5-3.5a1 1 0 0 1 1.4 0z', ['admin']],
        'impostazioni' => ['Impostazioni', 'M19.4 13a7.5 7.5 0 0 0 0-2l2.1-1.6-2-3.5-2.5 1a7 7 0 0 0-1.7-1L15 3h-4l-.4 2.9a7 7 0 0 0-1.7 1l-2.5-1-2 3.5L6.6 11a7.5 7.5 0 0 0 0 2l-2.1 1.6 2 3.5 2.5-1a7 7 0 0 0 1.7 1L11 21h4l.4-2.9a7 7 0 0 0 1.7-1l2.5 1 2-3.5zM13 15.5a3.5 3.5 0 1 1 3.5-3.5 3.5 3.5 0 0 1-3.5 3.5z', ['admin']],
    ];
}

function g_icon(string $d, int $s = 20): string
{
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="' . $d . '"/></svg>';
}

function g_head(string $titolo, string $attiva): void
{
    $u = g_user();
    $cfg = g_config();
    $flash = g_flash();
    ?><!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($titolo) ?> · Gestionale <?= e($cfg['nome_sito']) ?></title>
<link rel="icon" href="<?= e($cfg['logo']) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css?family=Playfair+Display:600|Poppins:400,600,700&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/gestionale.css?v=4">
<style>:root{--blu:<?= e($cfg['colore_blu']) ?>;--oro:<?= e($cfg['colore_oro']) ?>}</style>
</head>
<body>
<div class="g-app">
  <aside class="g-side" id="g-side">
    <a class="g-brand" href="index.php">
      <img src="<?= e($cfg['logo']) ?>" alt="" width="40" height="40">
      <span><b><?= e($cfg['marchio']) ?></b><small>Gestionale</small></span>
    </a>
    <nav class="g-nav">
      <?php foreach (g_menu() as $k => [$label, $ic, $ruoli]):
          if (!in_array($u['ruolo'], $ruoli, true)) continue; ?>
        <a href="<?= $k ?>.php" class="<?= $k === $attiva ? 'is-on' : '' ?>"><?= g_icon($ic) ?><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="g-side__foot">
      <span><?= e($u['nome']) ?></span>
      <a href="logout.php">Esci</a>
    </div>
  </aside>
  <div class="g-main">
    <header class="g-top">
      <button class="g-burger" type="button" aria-label="Menu" onclick="document.getElementById('g-side').classList.toggle('is-open')">☰</button>
      <h1><?= e($titolo) ?></h1>
      <a class="g-top__site" href="/" target="_blank" rel="noopener"><?= e($cfg['dominio']) ?> ↗</a>
    </header>
    <main class="g-content">
    <?php if ($flash): ?><div class="g-flash g-flash--<?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif;
    if ($u['ruolo'] === 'admin' && $attiva !== 'parole' && g_get('analisi_da_vedere') === '1'): ?><div class="g-flash g-flash--ok">✦ È pronta la nuova analisi settimanale delle parole chiave. <a href="parole.php"><b>Guardala e approvala →</b></a></div><?php endif;
}

function g_foot(): void
{
    ?>
    </main>
  </div>
</div>
<script src="assets/gestionale.js?v=4"></script>
</body>
</html><?php
}

/** Selettore del periodo, mantiene gli altri parametri. */
function g_periodo_form(string $da, string $a, array $extra = []): string
{
    $h = '<form class="g-period" method="get">';
    foreach ($extra as $k => $v) {
        $h .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    }
    $oggi = date('Y-m-d');
    $pre = [
        'Ultimi 7 giorni' => [date('Y-m-d', strtotime('-6 days')), $oggi],
        'Ultimi 30 giorni' => [date('Y-m-d', strtotime('-29 days')), $oggi],
        'Questo mese' => [date('Y-m-01'), $oggi],
        'Mese scorso' => [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('last day of last month'))],
    ];
    $h .= '<div class="g-period__quick">';
    foreach ($pre as $l => [$x, $y]) {
        $q = http_build_query(array_merge($extra, ['da' => $x, 'a' => $y]));
        $on = ($x === $da && $y === $a) ? ' is-on' : '';
        $h .= '<a class="g-chip' . $on . '" href="?' . e($q) . '">' . e($l) . '</a>';
    }
    $h .= '</div><label>Dal <input type="date" name="da" value="' . e($da) . '"></label>'
        . '<label>al <input type="date" name="a" value="' . e($a) . '"></label>'
        . '<button class="g-btn g-btn--ghost">Mostra</button></form>';
    return $h;
}

/** Grafico a barre in SVG (nessuna libreria esterna). $serie = [etichetta => valore] */
function g_chart_bars(array $serie, string $colore = '#1c2b3a', int $h = 180, ?array $serie2 = null, string $colore2 = '#c29032'): string
{
    $n = max(1, count($serie));
    $max = max(1, max(array_values($serie) ?: [0]), $serie2 ? max(array_values($serie2) ?: [0]) : 0);
    $w = 720;
    $pad = 28;
    $bw = ($w - $pad) / $n;
    $svg = '<svg class="g-chart" viewBox="0 0 ' . $w . ' ' . ($h + 26) . '" preserveAspectRatio="none" role="img">';
    foreach ([0, .5, 1] as $f) {
        $y = $h - $f * ($h - 10);
        $svg .= '<line x1="' . $pad . '" x2="' . $w . '" y1="' . $y . '" y2="' . $y . '" class="g-chart__grid"/>'
            . '<text x="' . ($pad - 6) . '" y="' . ($y + 4) . '" text-anchor="end" class="g-chart__ax">' . num($max * $f) . '</text>';
    }
    $i = 0;
    $step = (int) ceil($n / 10);
    foreach ($serie as $lab => $v) {
        $bh = ($v / $max) * ($h - 10);
        $x = $pad + $i * $bw + $bw * .15;
        $bwi = $bw * .7;
        if ($serie2 !== null) {
            $v2 = (float) ($serie2[$lab] ?? 0);
            $bh2 = ($v2 / $max) * ($h - 10);
            $svg .= '<rect x="' . round($x, 1) . '" y="' . round($h - $bh, 1) . '" width="' . round($bwi / 2, 1) . '" height="' . round($bh, 1) . '" fill="' . $colore . '" rx="2"><title>' . e($lab) . ': ' . num($v) . '</title></rect>';
            $svg .= '<rect x="' . round($x + $bwi / 2, 1) . '" y="' . round($h - $bh2, 1) . '" width="' . round($bwi / 2, 1) . '" height="' . round($bh2, 1) . '" fill="' . $colore2 . '" rx="2"><title>' . e($lab) . ': ' . num($v2) . '</title></rect>';
        } else {
            $svg .= '<rect x="' . round($x, 1) . '" y="' . round($h - $bh, 1) . '" width="' . round($bwi, 1) . '" height="' . round($bh, 1) . '" fill="' . $colore . '" rx="2"><title>' . e($lab) . ': ' . num($v) . '</title></rect>';
        }
        if ($i % $step === 0) {
            $svg .= '<text x="' . round($x + $bwi / 2, 1) . '" y="' . ($h + 18) . '" text-anchor="middle" class="g-chart__ax">' . e($lab) . '</text>';
        }
        $i++;
    }
    return $svg . '</svg>';
}

function g_kpi(string $valore, string $etichetta, string $nota = ''): string
{
    return '<div class="g-kpi"><b>' . $valore . '</b><span>' . e($etichetta) . '</span>' . ($nota !== '' ? '<small>' . $nota . '</small>' : '') . '</div>';
}
