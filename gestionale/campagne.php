<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/stats.php';
require __DIR__ . '/lib/ads-csv.php';
g_require(['admin']);
$pdo = db();

/* ---------- Azioni ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    $az = $_POST['azione'] ?? '';
    if ($az === 'carica') {
        $f = $_FILES['foglio'] ?? null;
        try {
            if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 15 * 1024 * 1024) {
                throw new RuntimeException('Scegli un file CSV (al massimo 15 MB).');
            }
            $r = ads_leggi((string) file_get_contents($f['tmp_name']));
            $da = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['da'] ?? '') ? $_POST['da'] : $r['da'];
            $a = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['a'] ?? '') ? $_POST['a'] : $r['a'];
            if ($r['tipo'] !== 'chiamate' && (!$da || !$a)) {
                throw new RuntimeException('Non trovo il periodo nel foglio: indica le date "dal" e "al".');
            }
            $pdo->beginTransaction();
            // stesso tipo e stesse date: il nuovo foglio sostituisce il vecchio
            if ($r['tipo'] !== 'chiamate') {
                $old = $pdo->prepare('SELECT id FROM ads_import WHERE tipo=? AND da=? AND a=?');
                $old->execute([$r['tipo'], $da, $a]);
                foreach ($old->fetchAll(PDO::FETCH_COLUMN) as $oid) {
                    $pdo->prepare('DELETE FROM ads_righe WHERE import_id=?')->execute([$oid]);
                    $pdo->prepare('DELETE FROM ads_import WHERE id=?')->execute([$oid]);
                }
            }
            $pdo->prepare('INSERT INTO ads_import (ts, tipo, file, da, a, righe) VALUES (?,?,?,?,?,?)')
                ->execute([g_now(), $r['tipo'], mb_substr(basename((string) $f['name']), 0, 200), $da, $a, count($r['righe'])]);
            $iid = (int) $pdo->lastInsertId();
            if ($r['tipo'] === 'chiamate') {
                $ins = $pdo->prepare('INSERT INTO chiamate (import_id, inizio, durata, stato, campagna, gruppo, prefisso, numero) VALUES (?,?,?,?,?,?,?,?)');
                $ex = $pdo->prepare('SELECT COUNT(*) FROM chiamate WHERE inizio=? AND campagna=?');
                $n = 0;
                foreach ($r['righe'] as $x) {
                    $ini = ads_dataora($x['inizio']);
                    $ex->execute([$ini, $x['campagna']]);
                    if ((int) $ex->fetchColumn() > 0) {
                        continue;
                    }
                    $ins->execute([$iid, $ini, $x['durata'], $x['stato'], $x['campagna'], $x['gruppo'], $x['prefisso'], preg_replace('/[^\d+ ]/', '', $x['numero'])]);
                    $n++;
                }
                $pdo->prepare('UPDATE ads_import SET righe=? WHERE id=?')->execute([$n, $iid]);
            } else {
                $ins = $pdo->prepare('INSERT INTO ads_righe (import_id, tipo, termine, corrispondenza, campagna, gruppo, impressioni, clic, costo, conversioni, stato, area) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
                foreach ($r['righe'] as $x) {
                    $ins->execute([$iid, $r['tipo'], $x['termine'], $x['corr'], $x['campagna'], $x['gruppo'], $x['impr'], $x['clic'], $x['costo'], $x['conv'], $x['stato'],
                        g_area($x['termine'] . ' ' . $x['gruppo'] . ' ' . $x['campagna'])]);
                }
            }
            $pdo->commit();
            g_log('Caricato foglio Ads: ' . ADS_TIPI[$r['tipo']]);
            g_flash('Foglio caricato: ' . ADS_TIPI[$r['tipo']] . ', ' . count($r['righe']) . ' righe' . ($da ? ' (dal ' . g_data_it($da) . ' al ' . g_data_it($a) . ')' : '') . '.');
            g_redirect('campagne.php?vista=' . ($r['tipo'] === 'chiamate' ? 'chiamate' : $r['tipo']));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            g_flash($e instanceof RuntimeException ? $e->getMessage() : 'Errore nella lettura del foglio.', 'err');
            g_redirect('campagne.php?vista=carica');
        }
    }
    if ($az === 'elimina') {
        $id = (int) ($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM ads_righe WHERE import_id=?')->execute([$id]);
        $pdo->prepare('DELETE FROM chiamate WHERE import_id=? AND cliente_id IS NULL')->execute([$id]);
        $pdo->prepare('DELETE FROM ads_import WHERE id=?')->execute([$id]);
        g_flash('Foglio eliminato.');
        g_redirect('campagne.php?vista=carica');
    }
    if ($az === 'cliente_da_chiamata') {
        $id = (int) ($_POST['id'] ?? 0);
        $s = $pdo->prepare('SELECT * FROM chiamate WHERE id=?');
        $s->execute([$id]);
        if ($ch = $s->fetch()) {
            $pdo->prepare('INSERT INTO clienti (creato, aggiornato, nome, telefono, area, provenienza, stato, note, stato_ts) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$ch['inizio'] ?: g_now(), g_now(), '', $ch['numero'] ?: ($ch['prefisso'] ? 'Prefisso ' . $ch['prefisso'] : ''), g_area($ch['campagna'] . ' ' . $ch['gruppo']) === 'Generale' ? 'Altro' : g_area($ch['campagna'] . ' ' . $ch['gruppo']), 'Google Ads', 'nuovo',
                    'Chiamata da annuncio · ' . $ch['campagna'] . ' · durata ' . $ch['durata'] . ' s', g_now()]);
            $cid = (int) $pdo->lastInsertId();
            $pdo->prepare('UPDATE chiamate SET cliente_id=? WHERE id=?')->execute([$cid, $id]);
            g_redirect('cliente.php?id=' . $cid . '&nuovo=1');
        }
        g_redirect('campagne.php?vista=chiamate');
    }
}

$vista = in_array($_GET['vista'] ?? '', ['riepilogo', 'parole', 'termini', 'chiamate', 'carica'], true) ? $_GET['vista'] : 'riepilogo';
$ultimo = fn(string $t) => $pdo->query("SELECT * FROM ads_import WHERE tipo='$t' ORDER BY a DESC, id DESC LIMIT 1")->fetch() ?: null;

g_head('Campagne Google Ads', 'campagne');
?>
<nav class="g-tabs">
  <?php foreach (['riepilogo' => 'Riepilogo', 'parole' => 'Parole chiave', 'termini' => 'Termini di ricerca', 'chiamate' => 'Chiamate dagli annunci', 'carica' => 'Carica foglio da Google Ads'] as $k => $l): ?>
    <a href="?vista=<?= $k ?>" class="<?= $k === $vista ? 'is-on' : '' ?>"><?= e($l) ?></a>
  <?php endforeach; ?>
</nav>
<?php
/* ---------- Riepilogo ---------- */
if ($vista === 'riepilogo'):
    $imp = $ultimo('parole') ?: $ultimo('campagne');
    if (!$imp): ?>
      <section class="g-card"><div class="g-empty">Ancora nessun foglio caricato.<br><br><a class="g-btn g-btn--oro" href="?vista=carica">Carica il primo foglio da Google Ads</a></div></section>
    <?php else:
        $q = $pdo->prepare('SELECT campagna, SUM(impressioni) im, SUM(clic) k, SUM(costo) c, SUM(conversioni) cv FROM ads_righe WHERE import_id=? GROUP BY campagna ORDER BY c DESC');
        $q->execute([$imp['id']]);
        $camp = $q->fetchAll();
        $t = ['im' => array_sum(array_column($camp, 'im')), 'k' => array_sum(array_column($camp, 'k')), 'c' => array_sum(array_column($camp, 'c')), 'cv' => array_sum(array_column($camp, 'cv'))];
        $cl = st_clienti($imp['da'], $imp['a'], 'provenienza');
        $daAds = $cl['Google Ads'] ?? ['tot' => 0, 'app' => 0, 'cli' => 0];
        $q = $pdo->prepare('SELECT area, SUM(clic) k, SUM(costo) c, SUM(conversioni) cv FROM ads_righe WHERE import_id=? GROUP BY area ORDER BY c DESC');
        $q->execute([$imp['id']]);
        $aree = $q->fetchAll();
        ?>
      <p class="g-hint" style="margin:-4px 0 16px">Dati dal foglio "<?= e($imp['file']) ?>", dal <?= g_data_it($imp['da']) ?> al <?= g_data_it($imp['a']) ?>.</p>
      <div class="g-kpis">
        <?= g_kpi(euro($t['c'], 0), 'Spesa') ?>
        <?= g_kpi(num($t['k']), 'Clic', 'CTR ' . st_pct($t['k'], $t['im'], 2) . ' · CPC medio ' . ($t['k'] ? euro($t['c'] / $t['k']) : '–')) ?>
        <?= g_kpi(num($t['cv'], 0), 'Conversioni per Google', $t['cv'] > 0 ? 'Costo per conversione ' . euro($t['c'] / $t['cv'], 0) : '') ?>
        <?= g_kpi(num($daAds['tot']), 'Contatti da Ads nel gestionale', $daAds['tot'] ? 'Costo per contatto <b>' . euro($t['c'] / $daAds['tot'], 0) . '</b>' : '') ?>
        <?= g_kpi(num($daAds['cli']), 'Clienti da Ads', $daAds['cli'] ? 'Costo per cliente <b>' . euro($t['c'] / $daAds['cli'], 0) . '</b>' : '') ?>
      </div>
      <div class="g-grid g-grid--2">
        <section class="g-card"><h2>Per campagna</h2><p class="g-sub">ASOR e CEDIM hanno campagne separate.</p>
          <table class="g-table"><thead><tr><th>Campagna</th><th class="n">Clic</th><th class="n">Spesa</th><th class="n">Conv.</th><th class="n">€/conv.</th></tr></thead><tbody>
          <?php foreach ($camp as $r): ?><tr><td><b><?= e($r['campagna'] ?: '–') ?></b></td><td class="n"><?= num((float) $r['k']) ?></td><td class="n"><?= euro((float) $r['c'], 0) ?></td><td class="n"><?= num((float) $r['cv'], 0) ?></td><td class="n"><?= $r['cv'] > 0 ? euro($r['c'] / $r['cv'], 0) : '–' ?></td></tr><?php endforeach; ?>
          </tbody></table></section>
        <section class="g-card"><h2>Per area legale</h2><p class="g-sub">Dove vanno i soldi della pubblicità.</p>
          <table class="g-table"><thead><tr><th>Area</th><th class="n">Clic</th><th class="n">Spesa</th><th class="n">Conv.</th></tr></thead><tbody>
          <?php $mx = max(1, ...array_map(fn($r) => (float) $r['c'], $aree)); foreach ($aree as $r): ?><tr><td><b><?= e($r['area']) ?></b><div class="g-bar"><i style="width:<?= round(100 * $r['c'] / $mx) ?>%"></i></div></td><td class="n"><?= num((float) $r['k']) ?></td><td class="n"><?= euro((float) $r['c'], 0) ?></td><td class="n"><?= num((float) $r['cv'], 0) ?></td></tr><?php endforeach; ?>
          </tbody></table></section>
      </div>
    <?php endif;

/* ---------- Parole / termini ---------- */
elseif ($vista === 'parole' || $vista === 'termini'):
    $imp = $ultimo($vista);
    if (!$imp): ?>
      <section class="g-card"><div class="g-empty">Nessun foglio "<?= e(ADS_TIPI[$vista]) ?>" caricato. <a href="?vista=carica">Caricalo qui</a>.</div></section>
    <?php else:
        $ord = in_array($_GET['ord'] ?? '', ['costo', 'clic', 'conversioni', 'impressioni'], true) ? $_GET['ord'] : 'costo';
        $q = $pdo->prepare("SELECT * FROM ads_righe WHERE import_id=? ORDER BY $ord DESC LIMIT 500");
        $q->execute([$imp['id']]);
        $righe = $q->fetchAll();
        ?>
      <section class="g-card">
        <div class="g-card__head"><div><h2><?= e(ADS_TIPI[$vista]) ?></h2><p class="g-sub" style="margin:4px 0 0">Dal <?= g_data_it($imp['da']) ?> al <?= g_data_it($imp['a']) ?> · <?= num(count($righe)) ?> righe. In rosso chi spende senza portare conversioni.</p></div>
          <a class="g-btn g-btn--oro" href="parole.php">Chiedi a Claude cosa tenere e cosa scartare →</a></div>
        <div class="g-table-wrap"><table class="g-table">
          <thead><tr><th><?= $vista === 'termini' ? 'Termine cercato' : 'Parola chiave' ?></th><th>Area</th><th>Campagna</th>
            <?php foreach (['impressioni' => 'Impr.', 'clic' => 'Clic', 'costo' => 'Spesa', 'conversioni' => 'Conv.'] as $k => $l): ?><th class="n"><a href="?vista=<?= $vista ?>&ord=<?= $k ?>"><?= $l ?><?= $ord === $k ? ' ▾' : '' ?></a></th><?php endforeach; ?>
            <th class="n">€/conv.</th></tr></thead><tbody>
          <?php foreach ($righe as $r): $male = $r['costo'] >= 15 && $r['conversioni'] <= 0; $bene = $r['conversioni'] > 0; ?>
            <tr><td><b style="<?= $male ? 'color:var(--rosso)' : ($bene ? 'color:var(--verde)' : '') ?>"><?= e($r['termine']) ?></b><?= $r['corrispondenza'] ? '<br><small class="g-hint">' . e($r['corrispondenza']) . '</small>' : '' ?></td>
              <td><?= e($r['area']) ?></td><td><small><?= e($r['campagna']) ?></small></td>
              <td class="n"><?= num((float) $r['impressioni']) ?></td><td class="n"><?= num((float) $r['clic']) ?></td><td class="n"><?= euro((float) $r['costo']) ?></td><td class="n"><?= num((float) $r['conversioni'], 1) ?></td>
              <td class="n"><?= $r['conversioni'] > 0 ? euro($r['costo'] / $r['conversioni'], 0) : '–' ?></td></tr>
          <?php endforeach; ?>
          </tbody></table></div>
      </section>
    <?php endif;

/* ---------- Chiamate ---------- */
elseif ($vista === 'chiamate'):
    $righe = $pdo->query('SELECT ch.*, c.nome cnome, c.stato cstato FROM chiamate ch LEFT JOIN clienti c ON c.id=ch.cliente_id ORDER BY ch.inizio DESC LIMIT 300')->fetchAll();
    ?>
    <section class="g-card">
      <h2>Chiamate arrivate dagli annunci</h2>
      <p class="g-sub">Dal rapporto "Dettagli chiamate" di Google Ads. Con un clic la chiamata diventa una scheda cliente: la segreteria aggiunge nome ed esito.</p>
      <?php if (!$righe): ?><div class="g-empty">Nessuna chiamata importata. In Google Ads: <i>Campagne → Approfondimenti e report → Dettagli chiamate</i>, scarica in CSV e caricalo in "Carica foglio".</div><?php else: ?>
      <div class="g-table-wrap"><table class="g-table">
        <thead><tr><th>Data e ora</th><th>Campagna</th><th class="n">Durata</th><th>Stato</th><th>Numero</th><th>Scheda</th></tr></thead><tbody>
        <?php foreach ($righe as $r): ?>
          <tr><td><?= e(date('d/m/Y H:i', strtotime($r['inizio']) ?: time())) ?></td><td><small><?= e($r['campagna']) ?></small></td>
            <td class="n"><?= (int) $r['durata'] ?> s</td><td><?= e($r['stato']) ?></td>
            <td><?= $r['numero'] ? e($r['numero']) : ($r['prefisso'] ? 'prefisso ' . e($r['prefisso']) : '<span class="g-hint">non fornito</span>') ?></td>
            <td><?php if ($r['cliente_id']): ?><a href="cliente.php?id=<?= (int) $r['cliente_id'] ?>"><?= e($r['cnome'] ?: 'Apri scheda') ?></a> <span class="g-badge g-badge--<?= e($r['cstato']) ?>"><?= e(G_STATI[$r['cstato']] ?? '') ?></span>
              <?php else: ?><form method="post" style="margin:0"><?= g_csrf_field() ?><input type="hidden" name="azione" value="cliente_da_chiamata"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="g-btn g-btn--sm g-btn--ghost">+ Crea scheda</button></form><?php endif; ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
      <?php endif; ?>
    </section>

<?php
/* ---------- Carica ---------- */
else:
    $imps = $pdo->query('SELECT * FROM ads_import ORDER BY id DESC LIMIT 50')->fetchAll();
    ?>
    <div class="g-grid g-grid--2">
      <section class="g-card">
        <h2>Carica un foglio da Google Ads</h2>
        <p class="g-sub">Il gestionale riconosce da solo il tipo di foglio e il periodo.</p>
        <form method="post" enctype="multipart/form-data" class="g-form">
          <?= g_csrf_field() ?><input type="hidden" name="azione" value="carica">
          <label class="g-f">File CSV scaricato da Google Ads<input type="file" name="foglio" accept=".csv,.tsv,.txt" required></label>
          <div class="g-form g-form--2">
            <label class="g-f">Dal <span class="g-hint">solo se non è scritto nel foglio</span><input type="date" name="da"></label>
            <label class="g-f">Al<input type="date" name="a"></label>
          </div>
          <button class="g-btn g-btn--oro">Carica e analizza</button>
        </form>
      </section>
      <section class="g-card">
        <h2>Come scaricare i fogli</h2>
        <p class="g-sub">In Google Ads, scegli il periodo (es. "Mese scorso"), poi l'icona ⬇ <b>Scarica → CSV</b>.</p>
        <ol class="g-steps">
          <li><b>Parole chiave</b>: menu Campagne → Pubblico, parole chiave e contenuti → Parole chiave per la rete di ricerca.</li>
          <li><b>Termini di ricerca</b>: stessa sezione → Termini di ricerca. È il foglio più utile per Claude: mostra cosa scrivono davvero le persone.</li>
          <li><b>Campagne</b>: menu Campagne → Campagne (riepilogo spesa).</li>
          <li><b>Dettagli chiamate</b>: Campagne → Approfondimenti e report → Dettagli chiamate (con il numero del chiamante, quando Google lo fornisce).</li>
        </ol>
      </section>
    </div>
    <section class="g-card">
      <h2>Fogli caricati</h2>
      <?php if (!$imps): ?><div class="g-empty">Nessun foglio ancora.</div><?php else: ?>
      <table class="g-table"><thead><tr><th>Caricato</th><th>Tipo</th><th>File</th><th>Periodo</th><th class="n">Righe</th><th></th></tr></thead><tbody>
      <?php foreach ($imps as $i): ?>
        <tr><td><?= e(date('d/m/Y H:i', strtotime($i['ts']))) ?></td><td><span class="g-badge"><?= e(ADS_TIPI[$i['tipo']] ?? $i['tipo']) ?></span></td><td><small><?= e($i['file']) ?></small></td>
          <td><?= $i['da'] ? g_data_it($i['da']) . ' – ' . g_data_it($i['a']) : '–' ?></td><td class="n"><?= num((float) $i['righe']) ?></td>
          <td class="n"><form method="post" style="margin:0"><?= g_csrf_field() ?><input type="hidden" name="azione" value="elimina"><input type="hidden" name="id" value="<?= (int) $i['id'] ?>"><button class="g-btn g-btn--sm g-btn--ghost" data-conferma="Eliminare questo foglio dal gestionale?">Elimina</button></form></td></tr>
      <?php endforeach; ?>
      </tbody></table>
      <?php endif; ?>
    </section>
<?php endif;
g_foot();
