<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
g_require();
$pdo = db();

$f = [
    'cerca' => trim((string) ($_GET['cerca'] ?? '')),
    'stato' => array_key_exists($_GET['stato'] ?? '', G_STATI) ? $_GET['stato'] : '',
    'area' => in_array($_GET['area'] ?? '', g_aree(), true) ? $_GET['area'] : '',
    'prov' => in_array($_GET['prov'] ?? '', G_PROVENIENZE, true) ? $_GET['prov'] : '',
];
$w = [];
$p = [];
if ($f['cerca'] !== '') { $w[] = '(nome LIKE ? OR telefono LIKE ? OR email LIKE ? OR note LIKE ?)'; array_push($p, ...array_fill(0, 4, '%' . $f['cerca'] . '%')); }
if ($f['stato']) { $w[] = 'stato=?'; $p[] = $f['stato']; }
if ($f['area']) { $w[] = 'area=?'; $p[] = $f['area']; }
if ($f['prov']) { $w[] = 'provenienza=?'; $p[] = $f['prov']; }
$where = $w ? ' WHERE ' . implode(' AND ', $w) : '';

if (($_GET['esporta'] ?? '') === '1') {
    g_log('Esportazione contatti');
    $q = $pdo->prepare('SELECT * FROM clienti' . $where . ' ORDER BY creato DESC');
    $q->execute($p);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="contatti-' . strtolower(g_config()['nome_sito']) . '-' . date('Y-m-d') . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['Data', 'Nome', 'Telefono', 'Email', 'Area', 'Provenienza', 'Stato', 'Da richiamare', 'Pagina di arrivo', 'Parola cercata', 'Note'], ';', '"', '');
    foreach ($q as $r) {
        fputcsv($o, [g_data_it($r['creato']), $r['nome'], $r['telefono'], $r['email'], $r['area'], $r['provenienza'], G_STATI[$r['stato']] ?? $r['stato'], $r['richiamare'] ? g_data_it($r['richiamare']) : '', $r['landing'], $r['termine'], $r['note']], ';', '"', '');
    }
    exit;
}

$q = $pdo->prepare('SELECT * FROM clienti' . $where . ' ORDER BY creato DESC LIMIT 500');
$q->execute($p);
$righe = $q->fetchAll();
$cont = [];
foreach ($pdo->query('SELECT stato, COUNT(*) n FROM clienti GROUP BY stato') as $r) { $cont[$r['stato']] = (int) $r['n']; }

g_head('Clienti e contatti', 'clienti');
?>
<div class="g-actions" style="margin-bottom:18px;justify-content:space-between">
  <div class="g-actions">
    <a class="g-chip<?= $f['stato'] === '' ? ' is-on' : '' ?>" href="clienti.php">Tutti · <?= array_sum($cont) ?></a>
    <?php foreach (G_STATI as $k => $l): ?><a class="g-chip<?= $f['stato'] === $k ? ' is-on' : '' ?>" href="?stato=<?= $k ?>"><?= e($l) ?> · <?= $cont[$k] ?? 0 ?></a><?php endforeach; ?>
  </div>
  <a class="g-btn g-btn--oro" href="cliente.php">+ Nuovo contatto</a>
</div>
<section class="g-card">
  <form method="get" class="g-actions" style="margin-bottom:14px">
    <input type="hidden" name="stato" value="<?= e($f['stato']) ?>">
    <input type="text" name="cerca" value="<?= e($f['cerca']) ?>" placeholder="Cerca nome, telefono, email, note…" style="max-width:300px">
    <select name="area" style="max-width:200px"><option value="">Tutte le aree</option><?php foreach (g_aree() as $x): ?><option <?= $f['area'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select>
    <select name="prov" style="max-width:200px"><option value="">Tutte le provenienze</option><?php foreach (G_PROVENIENZE as $x): ?><option <?= $f['prov'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select>
    <button class="g-btn g-btn--ghost">Filtra</button>
    <a class="g-btn g-btn--ghost" href="?<?= e(http_build_query(array_merge($f, ['esporta' => 1]))) ?>">⬇ Esporta in Excel</a>
  </form>
  <div class="g-table-wrap"><table class="g-table">
    <thead><tr><th>Data</th><th>Nome</th><th>Contatti</th><th>Area</th><th>Provenienza</th><th>Stato</th><th>Richiamare</th></tr></thead>
    <tbody>
    <?php if (!$righe): ?><tr><td colspan="7" class="g-empty">Nessun contatto con questi filtri.</td></tr><?php endif; ?>
    <?php foreach ($righe as $r): $tardi = $r['richiamare'] && $r['richiamare'] <= date('Y-m-d') && in_array($r['stato'], ['nuovo', 'richiamato'], true); ?>
      <tr>
        <td><?= e(date('d/m/Y', strtotime($r['creato']))) ?><br><small class="g-hint"><?= e(date('H:i', strtotime($r['creato']))) ?></small></td>
        <td><a href="cliente.php?id=<?= (int) $r['id'] ?>"><b><?= e($r['nome'] ?: 'Senza nome') ?></b></a></td>
        <td><?php if ($r['telefono']): ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $r['telefono'])) ?>"><?= e($r['telefono']) ?></a><br><?php endif; ?><small class="g-hint"><?= e($r['email']) ?></small></td>
        <td><?= e($r['area']) ?></td>
        <td><?= e($r['provenienza']) ?><?= $r['termine'] ? '<br><small class="g-hint">“' . e($r['termine']) . '”</small>' : '' ?></td>
        <td><span class="g-badge g-badge--<?= e($r['stato']) ?>"><?= e(G_STATI[$r['stato']] ?? $r['stato']) ?></span></td>
        <td><?= $r['richiamare'] ? '<span style="' . ($tardi ? 'color:var(--rosso);font-weight:600' : '') . '">' . g_data_it($r['richiamare']) . '</span>' : '' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<p class="g-note">Dati personali dei clienti: restano solo in questo gestionale, protetto da password. Non vengono mai inviati a Claude né a Google, tranne il codice del clic (gclid) per le conversioni. Le richieste senza appuntamento si cancellano da sole dopo <?= (int) g_get('privacy_mesi', '24') ?> mesi (Impostazioni → Privacy).</p>
<?php g_foot();
