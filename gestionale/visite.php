<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/stats.php';
g_require(['admin']);
[$da, $a] = g_periodo();
$vista = in_array($_GET['vista'] ?? '', ['pagine', 'ingresso', 'fonti', 'aree', 'parole', 'orari'], true) ? $_GET['vista'] : 'pagine';
$v = st_visite($da, $a);
$pdo = db();

g_head('Visite al sito', 'visite');
echo g_periodo_form($da, $a, ['vista' => $vista]);
?>
<div class="g-kpis">
  <?= g_kpi(num($v['v'] ?? 0), 'Visitatori') ?>
  <?= g_kpi(num($v['pv'] ?? 0), 'Pagine viste', ($v['v'] ?? 0) ? num(($v['pv'] ?? 0) / max(1, $v['v']), 1) . ' pagine per visitatore' : '') ?>
  <?= g_kpi(num($v['tel'] ?? 0), 'Clic su Chiama') ?>
  <?= g_kpi(num($v['wa'] ?? 0), 'Clic su WhatsApp') ?>
  <?= g_kpi(num($v['form'] ?? 0), 'Moduli inviati') ?>
</div>
<section class="g-card">
  <nav class="g-tabs">
    <?php foreach (['pagine' => 'Pagine più viste', 'ingresso' => 'Pagine di ingresso', 'fonti' => 'Fonti', 'aree' => 'Aree legali', 'parole' => 'Parole cercate', 'orari' => 'Orari'] as $k => $l): ?>
      <a href="?<?= e(http_build_query(['vista' => $k, 'da' => $da, 'a' => $a])) ?>" class="<?= $k === $vista ? 'is-on' : '' ?>"><?= e($l) ?></a>
    <?php endforeach; ?>
  </nav>
<?php
if ($vista === 'orari') {
    $q = $pdo->prepare("SELECT ora, COUNT(*) pv, SUM(evento IN ('tel','wa','mail','form')) az FROM visite WHERE giorno BETWEEN ? AND ? GROUP BY ora");
    $q->execute([$da, $a]);
    $s1 = $s2 = [];
    for ($h = 0; $h < 24; $h++) { $s1[sprintf('%02d', $h)] = 0; $s2[sprintf('%02d', $h)] = 0; }
    foreach ($q as $r) { $s1[sprintf('%02d', $r['ora'])] = (int) $r['pv']; $s2[sprintf('%02d', $r['ora'])] = (int) $r['az']; }
    echo '<p class="g-sub">Quando arrivano visite e contatti: utile per scegliere gli orari degli annunci, quando lo Studio può rispondere.</p>';
    echo g_chart_bars($s1, '#1c2b3a', 200, $s2, '#c29032');
    echo '<div class="g-legend"><span><i style="background:#1c2b3a"></i>Pagine viste</span><span><i style="background:#c29032"></i>Azioni di contatto</span></div>';
} else {
    $col = ['pagine' => 'path', 'ingresso' => 'landing', 'fonti' => 'fonte', 'aree' => 'area', 'parole' => 'termine'][$vista];
    $righe = st_per($col, $da, $a, 100);
    $note = [
        'pagine' => 'Tutte le pagine viste e le azioni fatte su ciascuna.',
        'ingresso' => 'La prima pagina vista da chi arriva: è quella che "vende". Le azioni sono di tutta la visita.',
        'fonti' => 'Google Ads, Google gratuito, Google Maps, social, diretto.',
        'aree' => 'Area legale ricavata dalla pagina: mostra quali categorie interessano di più.',
        'parole' => 'Parola cercata su Google da chi arriva dagli annunci (serve il suffisso dell\'URL indicato in "Collegamento Ads").',
    ][$vista];
    echo '<p class="g-sub">' . e($note) . '</p>';
    $max = max(1, ...array_map(fn($r) => (int) $r['v'], $righe) ?: [1]);
    ?>
    <div class="g-table-wrap"><table class="g-table">
      <thead><tr><th><?= e(['path' => 'Pagina', 'landing' => 'Pagina di ingresso', 'fonte' => 'Fonte', 'area' => 'Area', 'termine' => 'Parola cercata'][$col]) ?></th>
        <th class="n">Visitatori</th><th class="n">Pagine viste</th><th class="n">Chiama</th><th class="n">WhatsApp</th><th class="n">Moduli</th><th class="n">Conversione</th></tr></thead>
      <tbody>
      <?php if (!$righe): ?><tr><td colspan="7" class="g-empty">Nessun dato nel periodo scelto.</td></tr><?php endif; ?>
      <?php foreach ($righe as $r): ?>
        <tr><td><?php if (in_array($col, ['path', 'landing'], true)): ?><a href="<?= e($r['k']) ?>" target="_blank" rel="noopener"><?= e($r['k']) ?></a><?php else: ?><b><?= e($r['k']) ?></b><?php endif; ?>
            <div class="g-bar"><i style="width:<?= round(100 * $r['v'] / $max) ?>%"></i></div></td>
          <td class="n"><?= num((float) $r['v']) ?></td><td class="n"><?= num((float) $r['pv']) ?></td><td class="n"><?= num((float) $r['tel']) ?></td>
          <td class="n"><?= num((float) $r['wa']) ?></td><td class="n"><?= num((float) $r['form']) ?></td><td class="n"><b><?= st_pct((float) $r['az'], (float) $r['v']) ?></b></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
<?php } ?>
</section>
<p class="g-note">Misurazione senza cookie e senza indirizzi IP: ogni visitatore è un codice anonimo che cambia ogni giorno. Bot e motori di ricerca sono esclusi.</p>
<?php g_foot();
