<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/stats.php';
$u = g_require();
[$da, $a] = g_periodo();
[$pda, $pa] = st_prima($da, $a);

$v = st_visite($da, $a);
$vp = st_visite($pda, $pa);
$c = st_clienti($da, $a);
$cp = st_clienti($pda, $pa);
$sp = st_spesa($da, $a);
$giorni = st_giorni($da, $a);
$admin = $u['ruolo'] === 'admin';

// Da richiamare
$q = db()->prepare("SELECT * FROM clienti WHERE stato IN ('nuovo','richiamato') AND (richiamare IS NULL OR richiamare='' OR richiamare<=?) ORDER BY CASE WHEN richiamare IS NULL OR richiamare='' THEN 1 ELSE 0 END, richiamare, creato DESC LIMIT 8");
$q->execute([date('Y-m-d')]);
$richiamare = $q->fetchAll();

g_head('Cruscotto', 'index');
echo g_periodo_form($da, $a);
?>
<div class="g-kpis">
  <?= g_kpi(num($v['v'] ?? 0), 'Visitatori', st_delta($v['v'] ?? 0, $vp['v'] ?? 0)) ?>
  <?= g_kpi(num($v['az'] ?? 0), 'Azioni di contatto', 'Chiama ' . num($v['tel'] ?? 0) . ' · WhatsApp ' . num($v['wa'] ?? 0) . ' · Moduli ' . num($v['form'] ?? 0)) ?>
  <?= g_kpi(num($c['tot']), 'Contatti registrati', st_delta($c['tot'], $cp['tot'])) ?>
  <?= g_kpi(num($c['app']), 'Appuntamenti e clienti', 'di cui clienti: ' . num($c['cli'])) ?>
  <?php if ($admin): ?>
  <?= g_kpi($sp['costo'] > 0 ? euro($sp['costo'], 0) : '–', 'Spesa Google Ads', $sp['costo'] > 0 && $c['tot'] > 0 ? 'Costo per contatto: <b>' . euro($sp['costo'] / max(1, $c['tot']), 0) . '</b>' : 'Carica il foglio da Google Ads') ?>
  <?php endif; ?>
</div>

<div class="g-grid g-grid--2" style="grid-template-columns:1.6fr 1fr">
  <section class="g-card">
    <h2>Andamento giorno per giorno</h2>
    <p class="g-sub">Visitatori del sito e azioni di contatto (Chiama, WhatsApp, email, moduli).</p>
    <?php
    $s1 = $s2 = [];
    foreach ($giorni as $g => [$vv, $aa]) { $l = date('d/m', strtotime($g)); $s1[$l] = $vv; $s2[$l] = $aa; }
    echo g_chart_bars($s1, '#1c2b3a', 190, $s2, '#c29032');
    ?>
    <div class="g-legend"><span><i style="background:#1c2b3a"></i>Visitatori</span><span><i style="background:#c29032"></i>Azioni di contatto</span></div>
  </section>
  <section class="g-card">
    <h2>Da richiamare</h2>
    <p class="g-sub">Contatti nuovi o con richiamata fissata per oggi.</p>
    <?php if (!$richiamare): ?><div class="g-empty">Nessuno da richiamare. 👍</div><?php else: ?>
    <table class="g-table"><tbody>
      <?php foreach ($richiamare as $r): ?>
      <tr><td><a href="cliente.php?id=<?= (int) $r['id'] ?>"><b><?= e($r['nome'] ?: 'Senza nome') ?></b></a><br><small class="g-hint"><?= e($r['area']) ?> · <?= e($r['provenienza']) ?></small></td>
        <td class="n"><?php if ($r['telefono']): ?><a class="g-btn g-btn--sm g-btn--ghost" href="tel:<?= e(preg_replace('/[^\d+]/', '', $r['telefono'])) ?>">Chiama</a><?php endif; ?></td></tr>
      <?php endforeach; ?>
    </tbody></table>
    <?php endif; ?>
    <p style="margin:12px 0 0"><a href="clienti.php">Tutti i contatti →</a></p>
  </section>
</div>

<section class="g-card">
  <h2>Imbuto delle conversioni</h2>
  <p class="g-sub">Quante persone passano da una visita a diventare clienti. Questi numeri sono vostri: restano anche senza Google Ads e Analytics.</p>
  <div class="g-funnel">
    <div><b><?= num($v['v'] ?? 0) ?></b><span>Visitatori</span></div>
    <div><b><?= num($v['az'] ?? 0) ?></b><span>Azioni di contatto</span><em><?= st_pct($v['az'] ?? 0, $v['v'] ?? 0) ?> dei visitatori</em></div>
    <div><b><?= num($c['tot']) ?></b><span>Contatti registrati</span><em><?= st_pct($c['tot'], $v['v'] ?? 0) ?> dei visitatori</em></div>
    <div><b><?= num($c['app']) ?></b><span>Appuntamenti</span><em><?= st_pct($c['app'], $c['tot']) ?> dei contatti</em></div>
    <div><b><?= num($c['cli']) ?></b><span>Clienti</span><em><?= st_pct($c['cli'], $c['tot']) ?> dei contatti</em></div>
  </div>
</section>

<?php if ($admin):
    $aree = st_per('area', $da, $a);
    $cliA = st_clienti($da, $a, 'area');
    $spA = st_spesa($da, $a, true);
    $chiavi = array_unique(array_merge(array_column($aree, 'k'), array_keys($cliA)));
    $byA = [];
    foreach ($aree as $r) { $byA[$r['k']] = $r; }
    $righe = [];
    foreach ($chiavi as $k) {
        $vis = $byA[$k] ?? ['v' => 0, 'az' => 0];
        $cl = $cliA[$k] ?? ['tot' => 0, 'app' => 0, 'cli' => 0];
        $righe[] = ['k' => $k, 'v' => (int) $vis['v'], 'az' => (int) $vis['az'], 'tot' => $cl['tot'], 'app' => $cl['app'], 'cli' => $cl['cli'], 'sp' => (float) ($spA[$k] ?? 0)];
    }
    usort($righe, fn($x, $y) => [$y['cli'], $y['tot'], $y['v']] <=> [$x['cli'], $x['tot'], $x['v']]);
    $maxv = max(1, ...array_column($righe, 'v') ?: [1]);

    $fonti = st_per('fonte', $da, $a);
    $cliF = st_clienti($da, $a, 'provenienza');
?>
<div class="g-grid g-grid--2" style="grid-template-columns:1.45fr 1fr">
  <section class="g-card">
    <h2>Per area legale</h2>
    <p class="g-sub">Quali categorie portano più contatti e clienti, e quanto costano in pubblicità.</p>
    <div class="g-table-wrap"><table class="g-table">
      <thead><tr><th>Area</th><th class="n">Visitatori</th><th class="n">Azioni</th><th class="n">Contatti</th><th class="n">Clienti</th><th class="n">Spesa Ads</th></tr></thead>
      <tbody>
      <?php if (!$righe): ?><tr><td colspan="6" class="g-empty">Ancora nessun dato nel periodo.</td></tr><?php endif; ?>
      <?php foreach ($righe as $r): ?>
        <tr><td><b><?= e($r['k']) ?></b><div class="g-bar"><i style="width:<?= round(100 * $r['v'] / $maxv) ?>%"></i></div></td>
          <td class="n"><?= num($r['v']) ?></td><td class="n"><?= num($r['az']) ?></td><td class="n"><?= num($r['tot']) ?></td>
          <td class="n"><b><?= num($r['cli']) ?></b></td><td class="n"><?= $r['sp'] > 0 ? euro($r['sp'], 0) : '–' ?></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
  </section>
  <section class="g-card">
    <h2>Da dove arrivano</h2>
    <p class="g-sub">Fonte della visita e percentuale di chi poi contatta lo Studio.</p>
    <div class="g-table-wrap"><table class="g-table">
      <thead><tr><th>Fonte</th><th class="n">Visitatori</th><th class="n">Azioni</th><th class="n">Conversione</th></tr></thead>
      <tbody>
      <?php if (!$fonti): ?><tr><td colspan="4" class="g-empty">Ancora nessun dato nel periodo.</td></tr><?php endif; ?>
      <?php foreach ($fonti as $r): ?>
        <tr><td><b><?= e($r['k']) ?></b></td><td class="n"><?= num((float) $r['v']) ?></td><td class="n"><?= num((float) $r['az']) ?></td><td class="n"><?= st_pct((float) $r['az'], (float) $r['v']) ?></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
  </section>
</div>
<?php endif; ?>
<?php g_foot();
