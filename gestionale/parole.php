<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/ads-csv.php';
require __DIR__ . '/lib/claude.php';
require __DIR__ . '/lib/gads.php';
require __DIR__ . '/lib/parole-iniziali.php';
g_require(['admin']);
$pdo = db();
g_parole_iniziali();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    g_set('analisi_da_vedere', '0');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    $az = $_POST['azione'] ?? '';
    if ($az === 'analizza') {
        $fonte = an_fonte();
        if (!$fonte) {
            g_flash('Prima carica un foglio "Termini di ricerca" o "Parole chiave" da Google Ads.', 'err');
            g_redirect('campagne.php?vista=carica');
        }
        $imp = $fonte['import'];
        $esiti = an_esiti($imp['da'], $imp['a']);
        $regole = an_regole($fonte['righe'], $esiti);
        $motore = 'regole';
        $dati = $regole;
        if (($_POST['motore'] ?? '') === 'claude') {
            try {
                $dati = an_claude($fonte, $esiti, $regole);
                $motore = 'claude';
            } catch (Throwable $e) {
                g_flash($e->getMessage() . ' Ti mostro intanto l\'analisi automatica.', 'err');
            }
        }
        $pdo->prepare('INSERT INTO analisi (ts, da, a, motore, sintesi, json) VALUES (?,?,?,?,?,?)')
            ->execute([g_now(), $imp['da'], $imp['a'], $motore, (string) ($dati['sintesi'] ?? ''), json_encode($dati, JSON_UNESCAPED_UNICODE)]);
        g_log('Analisi parole (' . $motore . ')');
        g_redirect('parole.php');
    }
    if ($az === 'applica') {
        $an = $pdo->prepare('SELECT * FROM analisi WHERE id=?');
        $an->execute([(int) $_POST['id']]);
        $an = $an->fetch();
        $d = $an ? json_decode($an['json'], true) : null;
        if ($d) {
            $ins = $pdo->prepare('INSERT INTO parole (parola, area, sito, tipo, corrispondenza, priorita, note, stato, creato) VALUES (?,?,?,?,?,?,?,?,?)');
            $n = 0;
            foreach ((array) ($_POST['no'] ?? []) as $i) {
                if ($x = $d['scartare'][(int) $i] ?? null) {
                    $ins->execute([$x['parola'], 'Esclusa', g_config()['nome_sito'], 'Suggerita', $x['corrispondenza'] ?? 'frase', '', mb_substr((string) $x['motivo'], 0, 250), 'esclusa', g_now()]);
                    $n++;
                }
            }
            foreach ((array) ($_POST['si'] ?? []) as $i) {
                if ($x = $d['nuove'][(int) $i] ?? null) {
                    $ins->execute([$x['parola'], $x['area'] ?? g_area($x['parola']), g_config()['nome_sito'], 'Suggerita', $x['corrispondenza'] ?? 'frase', 'A', mb_substr((string) $x['motivo'], 0, 250), 'da_inserire', g_now()]);
                    $n++;
                }
            }
            $_SESSION['ads_testo'] = [(array) ($_POST['no'] ?? []), (array) ($_POST['si'] ?? []), (int) $an['id']];
            if (gads_collegato()) {
                // invio automatico a Google Ads
                $neg = $pos = [];
                foreach ((array) ($_POST['no'] ?? []) as $i) {
                    if ($x = $d['scartare'][(int) $i] ?? null) { $neg[] = [$x['parola'], $x['corrispondenza'] ?? 'frase']; }
                }
                foreach ((array) ($_POST['si'] ?? []) as $i) {
                    if ($x = $d['nuove'][(int) $i] ?? null) { $pos[] = [$x['parola'], $x['corrispondenza'] ?? 'frase', (string) ($_POST['gruppo'][(int) $i] ?? '')]; }
                }
                try {
                    $r1 = $neg ? gads_escludi($neg) : ['ok' => 0, 'errori' => []];
                    $r2 = $pos ? gads_aggiungi($pos) : ['ok' => 0, 'errori' => []];
                    $errori = array_merge($r1['errori'], $r2['errori']);
                    $pdo->prepare("UPDATE parole SET stato='attiva' WHERE stato='da_inserire'")->execute();
                    g_log('Inviate a Google Ads: ' . count($neg) . ' escluse, ' . count($pos) . ' nuove');
                    g_flash('Inviate a Google Ads: ' . count($neg) . (count($neg) === 1 ? ' parola esclusa' : ' parole escluse') . ' e ' . $r2['ok'] . ($r2['ok'] === 1 ? ' parola nuova.' : ' parole nuove.') . ($errori ? ' Avvisi di Google: ' . implode(' · ', array_slice($errori, 0, 3)) : ''), $errori ? 'err' : 'ok');
                    unset($_SESSION['ads_testo']);
                    g_redirect('parole.php');
                } catch (Throwable $e) {
                    g_flash('Invio automatico non riuscito (' . $e->getMessage() . '). Puoi copiarle a mano qui sotto.', 'err');
                }
            } else {
                g_flash($n . ' parole approvate. Ora copiale in Google Ads (istruzioni qui sotto).');
            }
        }
        g_set('analisi_da_vedere', '0');
        g_redirect('parole.php#incolla');
    }
    if ($az === 'aggiungi') {
        $p = trim((string) ($_POST['parola'] ?? ''));
        if ($p !== '') {
            $esclusa = ($_POST['stato'] ?? '') === 'esclusa';
            $pdo->prepare('INSERT INTO parole (parola, area, sito, tipo, corrispondenza, priorita, note, stato, creato) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$p, $esclusa ? 'Esclusa' : ($_POST['area'] ?: g_area($p)), g_config()['nome_sito'], $esclusa ? 'Manuale' : ($_POST['tipo'] ?? 'Scelta avvocato'), 'frase', $esclusa ? '' : ($_POST['priorita'] ?? 'B'), '', $esclusa ? 'esclusa' : 'attiva', g_now()]);
            g_flash('Parola aggiunta alla mappa.');
        }
        g_redirect('parole.php?vista=mappa');
    }
    if ($az === 'stato') {
        $st = in_array($_POST['stato'] ?? '', ['attiva', 'esclusa', 'da_inserire', 'archiviata'], true) ? $_POST['stato'] : 'attiva';
        $pdo->prepare('UPDATE parole SET stato=? WHERE id=?')->execute([$st, (int) $_POST['id']]);
        g_redirect('parole.php?vista=mappa&area=' . rawurlencode((string) ($_POST['area_f'] ?? '')));
    }
}

$vista = ($_GET['vista'] ?? '') === 'mappa' ? 'mappa' : 'analisi';
g_head('Claude: parole chiave', 'parole');
?>
<nav class="g-tabs">
  <a href="parole.php" class="<?= $vista === 'analisi' ? 'is-on' : '' ?>">Analisi settimanale</a>
  <a href="?vista=mappa" class="<?= $vista === 'mappa' ? 'is-on' : '' ?>">Mappa delle parole</a>
</nav>
<?php if ($vista === 'analisi'):
    $an = $pdo->query('SELECT * FROM analisi ORDER BY id DESC LIMIT 1')->fetch();
    $fonte = an_fonte();
    $haKey = claude_chiave() !== '';
    ?>
<section class="g-card">
  <div class="g-card__head">
    <div><h2>Chiedi a Claude</h2>
      <p class="g-sub" style="margin:4px 0 0"><?php if ($fonte): ?>Userà il foglio "<?= e(ADS_TIPI[$fonte['import']['tipo']]) ?>" dal <?= g_data_it($fonte['import']['da']) ?> al <?= g_data_it($fonte['import']['a']) ?> (<?= num(count($fonte['righe'])) ?> righe), insieme ai contatti e ai clienti registrati qui.<?php else: ?>Carica prima un foglio da Google Ads.<?php endif; ?></p></div>
    <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="azione" value="analizza">
      <button class="g-btn g-btn--ghost" name="motore" value="regole" <?= $fonte ? '' : 'disabled' ?>>Analisi automatica</button>
      <button class="g-btn g-btn--oro" name="motore" value="claude" <?= $fonte && $haKey ? '' : 'disabled' ?> title="<?= $haKey ? '' : 'Inserisci la chiave di Claude in Impostazioni' ?>">✦ Analizza con Claude</button>
    </form>
  </div>
  <p class="g-note">A Claude arrivano solo parole, clic, costi e quanti contatti e clienti ha portato ogni parola. Mai nomi, telefoni o email.<?= $haKey ? '' : ' <b>Per attivare Claude inserisci la chiave in <a href="impostazioni.php">Impostazioni</a>.</b>' ?></p>
</section>

<?php if ($an): $d = json_decode($an['json'], true) ?: []; ?>
<form method="post" class="g-card">
  <?= g_csrf_field() ?><input type="hidden" name="azione" value="applica"><input type="hidden" name="id" value="<?= (int) $an['id'] ?>">
  <div class="g-card__head">
    <div><h2><?= $an['motore'] === 'claude' ? '✦ Analisi di Claude' : 'Analisi automatica' ?></h2>
      <p class="g-sub" style="margin:4px 0 0"><?= e(date('d/m/Y H:i', strtotime($an['ts']))) ?> · dati dal <?= g_data_it($an['da']) ?> al <?= g_data_it($an['a']) ?></p></div>
    <button class="g-btn"><?= gads_collegato() ? 'Approva e invia a Google Ads' : 'Approva le selezionate e prepara per Google Ads' ?></button>
  </div>
  <?php if (!empty($d['sintesi'])): ?><p class="g-note" style="font-size:15px;margin-bottom:18px"><?= nl2br(e($d['sintesi'])) ?></p><?php endif; ?>
  <div class="g-sugg">
    <div class="g-sugg__col g-sugg__col--ok"><h3>✅ Funzionano <small class="g-hint">(<?= count($d['funzionano'] ?? []) ?>)</small></h3>
      <?php foreach ($d['funzionano'] ?? [] as $x): ?><div class="g-sugg__item"><div><b><?= e($x['parola']) ?></b><small><?= e($x['motivo'] ?? '') ?></small></div></div><?php endforeach; ?>
      <?php if (empty($d['funzionano'])): ?><p class="g-hint">Ancora nessuna parola con contatti: servono più dati.</p><?php endif; ?>
    </div>
    <div class="g-sugg__col g-sugg__col--no"><h3>❌ Da scartare <label class="g-hint" style="margin-left:auto"><input type="checkbox" data-seleziona=".sel-no"> tutte</label></h3>
      <?php foreach ($d['scartare'] ?? [] as $i => $x): ?><label class="g-sugg__item"><input type="checkbox" class="sel-no" name="no[]" value="<?= $i ?>" checked><div><b><?= e(an_formato($x['parola'], $x['corrispondenza'] ?? 'frase')) ?></b><small><?= e($x['motivo'] ?? '') ?></small></div></label><?php endforeach; ?>
      <?php if (empty($d['scartare'])): ?><p class="g-hint">Nessuno spreco evidente. 👍</p><?php endif; ?>
    </div>
    <div class="g-sugg__col g-sugg__col--new"><h3>💡 Nuove da provare <label class="g-hint" style="margin-left:auto"><input type="checkbox" data-seleziona=".sel-si"> tutte</label></h3>
      <?php $gruppi = gads_collegato() ? gads_gruppi_sito() : []; foreach ($d['nuove'] ?? [] as $i => $x): $gsel = $gruppi ? gads_gruppo_per($x['parola'], (string) ($x['area'] ?? '')) : ''; ?><label class="g-sugg__item"><input type="checkbox" class="sel-si" name="si[]" value="<?= $i ?>"><div><b><?= e(an_formato($x['parola'], $x['corrispondenza'] ?? 'frase')) ?></b><small><?= e($x['motivo'] ?? '') ?></small>
        <?php if ($gruppi): ?><select name="gruppo[<?= $i ?>]" style="margin-top:6px;padding:4px 6px;font-size:12.5px"><option value="">Gruppo di annunci…</option><?php foreach ($gruppi as $g): ?><option value="<?= e($g['id']) ?>" <?= $g['id'] === $gsel ? 'selected' : '' ?>><?= e($g['nome']) ?></option><?php endforeach; ?></select><?php endif; ?></div></label><?php endforeach; ?>
    </div>
  </div>
  <?php if (!empty($d['budget'])): ?>
    <h3 style="margin:22px 0 10px;font-size:17px">Consigli sul budget</h3>
    <table class="g-table"><tbody><?php foreach ($d['budget'] as $b): ?><tr><td><b><?= e($b['area'] ?? '') ?></b></td><td><span class="g-badge"><?= e($b['consiglio'] ?? '') ?></span></td><td><?= e($b['motivo'] ?? '') ?></td></tr><?php endforeach; ?></tbody></table>
  <?php endif; ?>
</form>

<?php
    $sel = $_SESSION['ads_testo'] ?? null;
    if ($sel && $sel[2] === (int) $an['id']):
        $neg = $pos = [];
        foreach ($sel[0] as $i) { if ($x = $d['scartare'][(int) $i] ?? null) { $neg[] = an_formato($x['parola'], $x['corrispondenza'] ?? 'frase'); } }
        foreach ($sel[1] as $i) { if ($x = $d['nuove'][(int) $i] ?? null) { $pos[] = an_formato($x['parola'], $x['corrispondenza'] ?? 'frase'); } }
        ?>
<section class="g-card" id="incolla">
  <h2>Pronte per Google Ads</h2>
  <p class="g-sub">Copia e incolla: Google Ads accetta un elenco, una parola per riga. Le virgolette indicano la "corrispondenza a frase", le quadre la "corrispondenza esatta".</p>
  <div class="g-grid g-grid--2">
    <div><h3 style="font-size:15px;margin-bottom:8px">Parole escluse (<?= count($neg) ?>)</h3>
      <textarea id="neg" readonly rows="8" class="g-code" style="color:#f3e6cc"><?= e(implode("\n", $neg)) ?></textarea>
      <p class="g-actions" style="margin-top:8px"><a href="#" class="g-btn g-btn--sm" data-copia="#neg">Copia</a></p>
      <ol class="g-steps" style="margin-top:10px"><li>Google Ads → Campagne → <b>Parole chiave → Parole chiave escluse</b>.</li><li>Pulsante <b>+</b>, scegli la campagna di questo sito.</li><li>Incolla l'elenco e salva.</li></ol></div>
    <div><h3 style="font-size:15px;margin-bottom:8px">Nuove parole chiave (<?= count($pos) ?>)</h3>
      <textarea id="pos" readonly rows="8" class="g-code" style="color:#f3e6cc"><?= e(implode("\n", $pos)) ?></textarea>
      <p class="g-actions" style="margin-top:8px"><a href="#" class="g-btn g-btn--sm" data-copia="#pos">Copia</a></p>
      <ol class="g-steps" style="margin-top:10px"><li>Google Ads → Campagne → <b>Parole chiave per la rete di ricerca</b>.</li><li>Pulsante <b>+</b>, scegli il gruppo di annunci della stessa area.</li><li>Incolla l'elenco e salva.</li></ol></div>
  </div>
  <p class="g-note" style="margin-top:14px">Con l'accesso API di Google Ads (fase 2) questo passaggio diventa automatico: il pulsante "Approva" invierà le parole direttamente alla campagna.</p>
</section>
<?php endif; ?>
<?php else: ?>
  <section class="g-card"><div class="g-empty">Nessuna analisi ancora. Carica un foglio e premi "Analizza".</div></section>
<?php endif; ?>

<?php else:
    $areaF = (string) ($_GET['area'] ?? '');
    $sql = 'SELECT * FROM parole';
    $par = [];
    if ($areaF !== '') { $sql .= ' WHERE area=?'; $par[] = $areaF; }
    $sql .= " ORDER BY CASE stato WHEN 'da_inserire' THEN 0 WHEN 'attiva' THEN 1 WHEN 'esclusa' THEN 2 ELSE 3 END, area, priorita, parola";
    $q = $pdo->prepare($sql);
    $q->execute($par);
    $parole = $q->fetchAll();
    $aree = $pdo->query('SELECT area, COUNT(*) n FROM parole GROUP BY area ORDER BY area')->fetchAll();
    $stati = ['attiva' => 'Attiva', 'da_inserire' => 'Da inserire in Ads', 'esclusa' => 'Esclusa', 'archiviata' => 'Archiviata'];
    ?>
<div class="g-grid" style="grid-template-columns:1fr 2.4fr">
  <section class="g-card">
    <h2>Aggiungi parola</h2>
    <form method="post" class="g-form" style="margin-top:12px"><?= g_csrf_field() ?><input type="hidden" name="azione" value="aggiungi">
      <label class="g-f">Parola o frase<input type="text" name="parola" required></label>
      <label class="g-f">Area<select name="area"><option value="">Riconosci da sola</option><?php foreach (array_merge(['Generale'], g_aree()) as $ar): ?><option><?= e($ar) ?></option><?php endforeach; ?></select></label>
      <label class="g-f">Tipo di ricerca<select name="tipo"><option>Urgente</option><option selected>Scelta avvocato</option><option>Informativa</option><option>Novità di legge</option></select></label>
      <label class="g-f">Priorità<select name="priorita"><option>A</option><option selected>B</option><option>C</option></select></label>
      <label class="g-f">Uso<select name="stato"><option value="attiva">Da usare</option><option value="esclusa">Da escludere</option></select></label>
      <button class="g-btn">Aggiungi</button>
    </form>
    <h3 style="font-size:15px;margin:22px 0 8px">Aree</h3>
    <p><a class="g-chip<?= $areaF === '' ? ' is-on' : '' ?>" href="?vista=mappa">Tutte</a></p>
    <?php foreach ($aree as $ar): ?><p style="margin:6px 0"><a class="g-chip<?= $areaF === $ar['area'] ? ' is-on' : '' ?>" href="?vista=mappa&area=<?= rawurlencode($ar['area']) ?>"><?= e($ar['area']) ?> · <?= (int) $ar['n'] ?></a></p><?php endforeach; ?>
  </section>
  <section class="g-card">
    <h2>Mappa delle parole <?= $areaF ? '· ' . e($areaF) : '' ?></h2>
    <p class="g-sub">Le parole scelte per lo Studio, con area e priorità. Claude le usa come riferimento a ogni analisi.</p>
    <div class="g-table-wrap"><table class="g-table">
      <thead><tr><th>Parola</th><th>Area</th><th>Tipo</th><th>Pr.</th><th>Stato</th></tr></thead><tbody>
      <?php foreach ($parole as $p): ?>
        <tr><td><b><?= e($p['parola']) ?></b><?= $p['note'] ? '<br><small class="g-hint">' . e($p['note']) . '</small>' : '' ?></td><td><?= e($p['area']) ?></td><td><small><?= e($p['tipo']) ?></small></td><td><?= e($p['priorita']) ?></td>
          <td><form method="post" style="margin:0"><?= g_csrf_field() ?><input type="hidden" name="azione" value="stato"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="area_f" value="<?= e($areaF) ?>">
            <select name="stato" onchange="this.form.submit()" style="padding:4px 6px;font-size:12.5px"><?php foreach ($stati as $k => $l): ?><option value="<?= $k ?>" <?= $p['stato'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></form></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
  </section>
</div>
<?php endif;
g_foot();
