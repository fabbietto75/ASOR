<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
$u = g_require();
$pdo = db();
$id = (int) ($_GET['id'] ?? 0);
$c = null;
if ($id) {
    $s = $pdo->prepare('SELECT * FROM clienti WHERE id=?');
    $s->execute([$id]);
    $c = $s->fetch() ?: null;
    if (!$c) { g_redirect('clienti.php'); }
}

// GDPR – diritto di accesso e portabilità (artt. 15 e 20): tutti i dati di questa persona in un file
if ($c && ($_GET['esporta'] ?? '') === '1') {
    $ch = $pdo->prepare('SELECT inizio, durata, stato, campagna, numero FROM chiamate WHERE cliente_id=?');
    $ch->execute([$id]);
    $dati = $c;
    unset($dati['vid']);
    $out = [
        'titolare' => g_config()['nome_esteso'],
        'esportato_il' => g_now(),
        'dati_della_persona' => $dati,
        'chiamate_collegate' => $ch->fetchAll(),
        'note' => 'Dati presenti nel gestionale dello studio alla data indicata.',
    ];
    g_log('Esportazione privacy contatto #' . $id);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="dati-contatto-' . $id . '-' . date('Y-m-d') . '.json"');
    echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    if (($_POST['azione'] ?? '') === 'elimina' && $c && $u['ruolo'] === 'admin') {
        $pdo->prepare('UPDATE chiamate SET cliente_id=NULL WHERE cliente_id=?')->execute([$id]);
        $pdo->prepare('DELETE FROM clienti WHERE id=?')->execute([$id]);
        g_log('Eliminato contatto #' . $id . (!empty($_POST['privacy']) ? ' su richiesta privacy (art. 17 GDPR)' : ''));
        g_flash('Contatto eliminato.');
        g_redirect('clienti.php');
    }
    $d = [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'telefono' => trim((string) ($_POST['telefono'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'area' => in_array($_POST['area'] ?? '', g_aree(), true) ? $_POST['area'] : 'Altro',
        'provenienza' => in_array($_POST['provenienza'] ?? '', G_PROVENIENZE, true) ? $_POST['provenienza'] : 'Altro',
        'stato' => array_key_exists($_POST['stato'] ?? '', G_STATI) ? $_POST['stato'] : 'nuovo',
        'richiamare' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['richiamare'] ?? '') ? $_POST['richiamare'] : '',
        'note' => trim((string) ($_POST['note'] ?? '')),
        'valore' => max(0, (float) str_replace(',', '.', (string) ($_POST['valore'] ?? '0'))),
    ];
    if ($c) {
        $statoTs = $c['stato'] !== $d['stato'] ? g_now() : $c['stato_ts'];
        $pdo->prepare('UPDATE clienti SET nome=?, telefono=?, email=?, area=?, provenienza=?, stato=?, richiamare=?, note=?, valore=?, aggiornato=?, stato_ts=? WHERE id=?')
            ->execute([...array_values($d), g_now(), $statoTs, $id]);
        g_log('Modificato contatto #' . $id);
    } else {
        $pdo->prepare('INSERT INTO clienti (nome, telefono, email, area, provenienza, stato, richiamare, note, valore, creato, aggiornato, stato_ts) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([...array_values($d), g_now(), g_now(), g_now()]);
        $id = (int) $pdo->lastInsertId();
        g_log('Nuovo contatto #' . $id);
    }
    g_flash('Scheda salvata.');
    g_redirect('cliente.php?id=' . $id);
}

$c = $c ?: ['nome' => '', 'telefono' => '', 'email' => '', 'area' => 'Altro', 'provenienza' => 'Telefono', 'stato' => 'nuovo', 'richiamare' => '', 'note' => '', 'valore' => 0, 'messaggio' => '', 'landing' => '', 'termine' => '', 'gclid' => '', 'creato' => ''];
$tel = preg_replace('/\D/', '', (string) $c['telefono']);
if ($tel !== '' && strlen($tel) <= 10) { $tel = '39' . $tel; }
$avv = preg_replace('/\D/', '', g_get('tel_avvocato'));
if ($avv !== '' && strlen($avv) <= 10) { $avv = '39' . $avv; }
$msgCli = 'Buongiorno ' . trim((string) $c['nome']) . ', sono di ' . g_config()['nome_esteso'] . '. La contattiamo in merito alla sua richiesta. Quando possiamo sentirci?';
$msgAvv = "Nuovo contatto " . g_config()['nome_sito'] . "\n" . ($c['nome'] ?: 'Senza nome') . "\nTel: " . ($c['telefono'] ?: '-') . "\nArea: " . $c['area'] . "\nDa: " . $c['provenienza'];

g_head($id ? ($c['nome'] ?: 'Contatto senza nome') : 'Nuovo contatto', 'clienti');
?>
<p style="margin:-6px 0 16px"><a href="clienti.php">← Tutti i contatti</a></p>
<div class="g-grid" style="grid-template-columns:2fr 1fr">
  <form method="post" class="g-card">
    <?= g_csrf_field() ?>
    <h2>Scheda</h2>
    <p class="g-sub"><?= $c['creato'] ? 'Registrato il ' . e(date('d/m/Y \a\l\l\e H:i', strtotime($c['creato']))) : 'Inserisci i dati di chi ha chiamato o scritto.' ?></p>
    <div class="g-form g-form--2">
      <label class="g-f">Nome e cognome<input type="text" name="nome" value="<?= e($c['nome']) ?>" <?= isset($_GET['nuovo']) ? 'autofocus' : '' ?>></label>
      <label class="g-f">Telefono<input type="tel" name="telefono" value="<?= e($c['telefono']) ?>"></label>
      <label class="g-f">Email<input type="email" name="email" value="<?= e($c['email']) ?>"></label>
      <label class="g-f">Area legale<select name="area"><?php foreach (g_aree() as $x): ?><option <?= $c['area'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></label>
      <label class="g-f">Provenienza<select name="provenienza"><?php foreach (G_PROVENIENZE as $x): ?><option <?= $c['provenienza'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></label>
      <label class="g-f">Stato<select name="stato"><?php foreach (G_STATI as $k => $l): ?><option value="<?= $k ?>" <?= $c['stato'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
      <label class="g-f">Da richiamare il<input type="date" name="richiamare" value="<?= e($c['richiamare']) ?>"></label>
      <label class="g-f">Valore della pratica (€) <span class="g-hint">facoltativo, per il report e per Google Ads</span><input type="text" name="valore" value="<?= $c['valore'] ? e(number_format((float) $c['valore'], 2, ',', '')) : '' ?>"></label>
      <label class="g-f full">Note<textarea name="note"><?= e($c['note']) ?></textarea></label>
    </div>
    <div class="g-actions" style="margin-top:16px;justify-content:space-between">
      <button class="g-btn g-btn--oro">Salva scheda</button>
      <?php if ($id && $u['ruolo'] === 'admin'): ?><button class="g-btn g-btn--ghost" name="azione" value="elimina" data-conferma="Eliminare definitivamente questo contatto?" style="color:var(--rosso)">Elimina</button><?php endif; ?>
    </div>
    <?php if ($id && $u['ruolo'] === 'admin'): ?>
    <div class="g-note" style="margin-top:16px"><b>Privacy (GDPR).</b> Se la persona chiede i suoi dati: <a href="cliente.php?id=<?= (int) $id ?>&amp;esporta=1">scarica tutti i suoi dati</a> e inviaglieli. Se chiede la cancellazione e non c'è un incarico in corso:
      <button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="elimina" formnovalidate onclick="this.form.insertAdjacentHTML('beforeend','<input type=hidden name=privacy value=1>')" data-conferma="Cancellare tutti i dati di questa persona su sua richiesta? L'operazione non si può annullare." style="color:var(--rosso);margin-left:6px">Cancella su richiesta</button>
    </div>
    <?php endif; ?>
  </form>
  <div>
    <?php if ($id): ?>
    <section class="g-card">
      <h2>Contatta</h2>
      <div class="g-form" style="margin-top:12px">
        <?php if ($tel): ?>
          <a class="g-btn" href="tel:+<?= e($tel) ?>">📞 Chiama <?= e($c['telefono']) ?></a>
          <a class="g-btn" style="background:#25d366" href="https://wa.me/<?= e($tel) ?>?text=<?= rawurlencode($msgCli) ?>" target="_blank" rel="noopener">WhatsApp al cliente</a>
        <?php endif; ?>
        <?php if ($c['email']): ?><a class="g-btn g-btn--ghost" href="mailto:<?= e($c['email']) ?>">✉ Scrivi un'email</a><?php endif; ?>
        <?php if ($avv): ?><a class="g-btn g-btn--ghost" href="https://wa.me/<?= e($avv) ?>?text=<?= rawurlencode($msgAvv) ?>" target="_blank" rel="noopener">Avvisa l'avvocato su WhatsApp</a>
        <?php else: ?><p class="g-hint">Inserisci il cellulare dell'avvocato in Impostazioni per avvisarlo con un clic.</p><?php endif; ?>
      </div>
    </section>
    <section class="g-card">
      <h2>Da dove è arrivato</h2>
      <table class="g-table" style="margin-top:8px"><tbody>
        <tr><td class="g-hint">Provenienza</td><td><b><?= e($c['provenienza']) ?></b></td></tr>
        <?php if ($c['landing']): ?><tr><td class="g-hint">Pagina di arrivo</td><td><a href="<?= e($c['landing']) ?>" target="_blank" rel="noopener"><?= e($c['landing']) ?></a></td></tr><?php endif; ?>
        <?php if ($c['termine']): ?><tr><td class="g-hint">Parola cercata</td><td>“<?= e($c['termine']) ?>”</td></tr><?php endif; ?>
        <tr><td class="g-hint">Collegato ad Ads</td><td><?= $c['gclid'] ? '✅ sì: Google saprà se diventa cliente' : '–' ?></td></tr>
      </tbody></table>
      <?php if ($c['messaggio']): ?><h3 style="font-size:14px;margin:14px 0 6px">Messaggio dal sito</h3><p class="g-note" style="white-space:pre-wrap"><?= e($c['messaggio']) ?></p><?php endif; ?>
    </section>
    <?php endif; ?>
  </div>
</div>
<?php g_foot();
