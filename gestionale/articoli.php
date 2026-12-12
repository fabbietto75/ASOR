<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/articoli.php';
$u = g_require(['admin']);
$pdo = db();
$haKey = claude_chiave() !== '';

function art_get(int $id): ?array
{
    $s = db()->prepare('SELECT * FROM articoli WHERE id=?');
    $s->execute([$id]);
    return $s->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    $az = $_POST['azione'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    try {
        if ($az === 'proponi') {
            $claude = ($_POST['motore'] ?? '') === 'claude' && $haKey;
            $prop = $claude ? art_proposte_claude() : art_proposte_regole();
            $ins = $pdo->prepare('INSERT INTO articoli (creato, aggiornato, stato, titolo, parola, parole, tipo, area, motivo, motore) VALUES (?,?,?,?,?,?,?,?,?,?)');
            foreach ($prop as $p) {
                $area = in_array($p['area'] ?? '', g_aree(), true) ? $p['area'] : g_area((string) ($p['parola'] ?? ''));
                $ins->execute([g_now(), g_now(), 'proposta', mb_substr((string) ($p['titolo'] ?? ''), 0, 200), mb_substr((string) ($p['parola'] ?? ''), 0, 120), mb_substr((string) ($p['parole'] ?? ''), 0, 300),
                    ($p['tipo'] ?? '') === 'pagina' ? 'pagina' : 'articolo', $area === 'Generale' ? 'Altro' : $area, (string) ($p['motivo'] ?? ''), $claude ? 'claude' : 'regole']);
            }
            g_log('Proposte di articoli (' . ($claude ? 'Claude' : 'automatiche') . ')');
            g_flash(count($prop) ? count($prop) . ' nuove proposte di articoli.' : 'Nessuna nuova proposta: servono più dati o parole nella mappa.');
        }
        if ($az === 'nuova') {
            $t = trim((string) ($_POST['titolo'] ?? ''));
            $p = trim((string) ($_POST['parola'] ?? ''));
            if ($t !== '' && $p !== '') {
                $area = g_area($p . ' ' . $t);
                $pdo->prepare('INSERT INTO articoli (creato, aggiornato, stato, titolo, parola, parole, tipo, area, motivo, motore) VALUES (?,?,?,?,?,?,?,?,?,?)')
                    ->execute([g_now(), g_now(), 'proposta', $t, $p, '', 'articolo', $area === 'Generale' ? 'Altro' : $area, 'Inserita a mano', 'manuale']);
                g_flash('Proposta aggiunta.');
            }
        }
        if ($az === 'scrivi' && ($a = art_get($id))) {
            if (!$haKey) {
                throw new RuntimeException('Per scrivere la bozza serve la chiave di Claude (Impostazioni).');
            }
            @set_time_limit(180);
            $b = art_scrivi_claude($a);
            $faq = [];
            foreach ((array) ($b['faq'] ?? []) as $f) {
                $faq[] = ['domanda' => (string) ($f['domanda'] ?? ''), 'risposta' => (string) ($f['risposta'] ?? '')];
            }
            $pdo->prepare('UPDATE articoli SET stato=?, titolo=?, meta_title=?, meta_desc=?, masthead=?, slug=?, corpo=?, faq=?, aggiornato=?, motore=? WHERE id=?')
                ->execute(['bozza', (string) $b['titolo'], (string) ($b['meta_title'] ?? ''), (string) ($b['meta_desc'] ?? ''), (string) ($b['masthead'] ?? ''), pub_slug((string) ($b['slug'] ?? $b['titolo'])),
                    pub_sanifica((string) $b['corpo']), json_encode($faq, JSON_UNESCAPED_UNICODE), g_now(), 'claude', $id]);
            g_log('Bozza articolo #' . $id . ' scritta da Claude');
            g_flash('Bozza pronta: rileggila, correggi se serve e approvala.' . (!empty($b['da_verificare']) ? ' Da verificare: ' . implode(' · ', array_slice((array) $b['da_verificare'], 0, 4)) : ''));
            g_redirect('articoli.php?id=' . $id);
        }
        if ($az === 'salva' && ($a = art_get($id))) {
            $faq = [];
            foreach (preg_split('/\R/', (string) ($_POST['faq'] ?? '')) as $riga) {
                if (str_contains($riga, '|')) {
                    [$d, $r] = array_map('trim', explode('|', $riga, 2));
                    if ($d !== '' && $r !== '') {
                        $faq[] = ['domanda' => $d, 'risposta' => $r];
                    }
                }
            }
            $img = (string) ($_POST['immagine'] ?? '');
            $img = in_array($img, pub_immagini(), true) ? $img : '';
            $stato = $a['stato'] === 'proposta' && trim((string) ($_POST['corpo'] ?? '')) !== '' ? 'bozza' : $a['stato'];
            if ($a['stato'] === 'approvato') {
                $stato = 'bozza'; // una modifica dopo l'approvazione richiede una nuova approvazione
            }
            $pdo->prepare('UPDATE articoli SET titolo=?, slug=?, parola=?, parole=?, area=?, meta_title=?, meta_desc=?, masthead=?, immagine=?, corpo=?, faq=?, stato=?, aggiornato=? WHERE id=?')
                ->execute([trim((string) $_POST['titolo']), pub_slug((string) ($_POST['slug'] ?: $_POST['titolo'])), trim((string) $_POST['parola']), trim((string) $_POST['parole']),
                    in_array($_POST['area'] ?? '', g_aree(), true) ? $_POST['area'] : 'Altro', trim((string) $_POST['meta_title']), trim((string) $_POST['meta_desc']), trim((string) $_POST['masthead']),
                    $img, pub_sanifica((string) $_POST['corpo']), json_encode($faq, JSON_UNESCAPED_UNICODE), $a['stato'] === 'pubblicato' ? 'pubblicato' : $stato, g_now(), $id]);
            g_flash($a['stato'] === 'pubblicato' ? 'Salvato. Premi "Aggiorna sul sito" per pubblicare le modifiche.' : 'Bozza salvata.');
            g_redirect('articoli.php?id=' . $id);
        }
        if ($az === 'approva' && ($a = art_get($id))) {
            if (empty($_POST['verificato'])) {
                throw new RuntimeException('Spunta la conferma di aver riletto il testo prima di approvarlo.');
            }
            $pdo->prepare("UPDATE articoli SET stato='approvato', aggiornato=? WHERE id=?")->execute([g_now(), $id]);
            g_log('Approvato articolo #' . $id . ' da ' . $u['nome']);
            g_flash('Articolo approvato. Ora puoi pubblicarlo sul sito.');
            g_redirect('articoli.php?id=' . $id);
        }
        if ($az === 'pubblica' && ($a = art_get($id)) && in_array($a['stato'], ['approvato', 'pubblicato'], true)) {
            $url = pubblica($a);
            $pdo->prepare("UPDATE articoli SET stato='pubblicato', url=?, pubblicato_ts=?, aggiornato=? WHERE id=?")->execute([$url, $a['pubblicato_ts'] ?: g_now(), g_now(), $id]);
            g_log('Pubblicato articolo #' . $id . ': ' . $url);
            g_flash('Pubblicato sul sito: ' . $url . '. Ricordati di inviarlo a Google da Search Console (Controllo URL → Richiedi indicizzazione).');
            g_redirect('articoli.php?id=' . $id);
        }
        if ($az === 'ritira' && ($a = art_get($id)) && $a['stato'] === 'pubblicato') {
            ritira($a);
            $pdo->prepare("UPDATE articoli SET stato='bozza', aggiornato=? WHERE id=?")->execute([g_now(), $id]);
            g_log('Ritirato articolo #' . $id);
            g_flash('Articolo tolto dal sito: resta qui come bozza.');
            g_redirect('articoli.php?id=' . $id);
        }
        if ($az === 'ripubblica') {
            $n = 0;
            foreach ($pdo->query("SELECT * FROM articoli WHERE stato='pubblicato'")->fetchAll() as $a) {
                pubblica($a);
                $n++;
            }
            g_log('Ripubblicati ' . $n . ' articoli');
            g_flash($n . ' articoli ripubblicati sul sito (file, sitemap ed elenchi).');
        }
        if ($az === 'scarta' && ($a = art_get($id)) && $a['stato'] !== 'pubblicato') {
            $pdo->prepare("UPDATE articoli SET stato='scartato', aggiornato=? WHERE id=?")->execute([g_now(), $id]);
            g_flash('Proposta scartata.');
        }
    } catch (Throwable $e) {
        g_flash($e->getMessage(), 'err');
        if ($id) {
            g_redirect('articoli.php?id=' . $id);
        }
    }
    g_redirect('articoli.php' . (isset($_POST['vista']) ? '?vista=' . rawurlencode((string) $_POST['vista']) : ''));
}

/* ---------------- Editor di un articolo ---------------- */
if (isset($_GET['id']) && ($a = art_get((int) $_GET['id']))) {
    $faqTxt = '';
    foreach (json_decode((string) $a['faq'], true) ?: [] as $f) {
        $faqTxt .= $f['domanda'] . ' | ' . $f['risposta'] . "\n";
    }
    $chk = art_controlli($a);
    $okTutti = !in_array(false, array_column($chk, 0), true);
    g_head($a['titolo'] ?: 'Articolo', 'articoli');
    ?>
    <p style="margin:-6px 0 16px"><a href="articoli.php">← Tutti gli articoli</a> · <span class="g-badge g-badge--<?= ['proposta' => 'nuovo', 'bozza' => 'richiamato', 'approvato' => 'appuntamento', 'pubblicato' => 'cliente', 'scartato' => 'non_interessato'][$a['stato']] ?? '' ?>"><?= e(ART_STATI[$a['stato']] ?? $a['stato']) ?></span>
      <?php if ($a['url']): ?> · <a href="<?= e($a['url']) ?>" target="_blank" rel="noopener"><?= e($a['url']) ?> ↗</a><?php endif; ?></p>
    <?php if ($a['motivo']): ?><p class="g-note" style="margin-bottom:18px"><b>Perché questo articolo:</b> <?= e($a['motivo']) ?></p><?php endif; ?>
    <div class="g-grid" style="grid-template-columns:1.7fr 1fr">
      <form method="post" class="g-card"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><input type="hidden" name="azione" value="salva">
        <div class="g-card__head"><h2>Testo</h2>
          <div class="g-actions">
            <?php if ($haKey && in_array($a['stato'], ['proposta', 'bozza'], true)): ?><button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="scrivi" formnovalidate data-conferma="<?= $a['corpo'] ? 'Riscrivere la bozza da capo con Claude? Le modifiche fatte a mano andranno perse.' : 'Claude scrive la bozza (circa un minuto). Procedo?' ?>">✦ <?= $a['corpo'] ? 'Riscrivi' : 'Scrivi' ?> con Claude</button><?php endif; ?>
            <button class="g-btn g-btn--sm">Salva</button>
          </div></div>
        <div class="g-form g-form--2">
          <label class="g-f full">Titolo (H1)<input type="text" name="titolo" value="<?= e($a['titolo']) ?>" required></label>
          <label class="g-f">Parola chiave principale<input type="text" name="parola" value="<?= e($a['parola']) ?>"></label>
          <label class="g-f">Parole secondarie<input type="text" name="parole" value="<?= e($a['parole']) ?>"></label>
          <label class="g-f">Titolo per Google <span class="g-hint">max 60–65 caratteri</span><input type="text" name="meta_title" value="<?= e($a['meta_title']) ?>" maxlength="90"></label>
          <label class="g-f">Indirizzo <span class="g-hint">parole-con-trattini</span><input type="text" name="slug" value="<?= e($a['slug']) ?>"></label>
          <label class="g-f full">Descrizione per Google <span class="g-hint">140–155 caratteri</span><input type="text" name="meta_desc" value="<?= e($a['meta_desc']) ?>" maxlength="200"></label>
          <label class="g-f">Area<select name="area"><?php foreach (g_aree() as $x): ?><option <?= $a['area'] === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></label>
          <label class="g-f">Etichetta in testata<input type="text" name="masthead" value="<?= e($a['masthead']) ?>"></label>
          <label class="g-f full">Immagine<select name="immagine"><option value="">Predefinita del sito</option><?php foreach (pub_immagini() as $im): ?><option value="<?= e($im) ?>" <?= $a['immagine'] === $im ? 'selected' : '' ?>><?= e(basename($im)) ?></option><?php endforeach; ?></select></label>
          <label class="g-f full">Testo dell'articolo <span class="g-hint">HTML semplice: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;strong&gt;, &lt;a href&gt;</span><textarea name="corpo" rows="22" style="font-family:ui-monospace,Menlo,monospace;font-size:13px"><?= e($a['corpo']) ?></textarea></label>
          <label class="g-f full">Domande frequenti <span class="g-hint">una per riga: Domanda | Risposta</span><textarea name="faq" rows="5"><?= e($faqTxt) ?></textarea></label>
        </div>
      </form>
      <div>
        <section class="g-card">
          <h2>Controlli prima di pubblicare</h2>
          <ul style="list-style:none;padding:0;margin:10px 0 0;font-size:13.5px">
            <?php foreach ($chk as [$ok, $l]): ?><li style="padding:5px 0;border-bottom:1px solid #f0ebe1"><?= $ok ? '✅' : '⚠️' ?> <?= e($l) ?></li><?php endforeach; ?>
          </ul>
        </section>
        <section class="g-card">
          <h2>Approvazione e pubblicazione</h2>
          <?php if (in_array($a['stato'], ['proposta', 'bozza'], true) && $a['corpo']): ?>
            <form method="post" class="g-form" style="margin-top:10px"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><input type="hidden" name="azione" value="approva">
              <label style="display:flex;gap:8px;font-size:13.5px;align-items:flex-start"><input type="checkbox" name="verificato" value="1"> Ho riletto il testo: è corretto, rispetta il codice deontologico e i riferimenti normativi sono verificati.</label>
              <button class="g-btn g-btn--oro">Approva</button>
              <?php if (!$okTutti): ?><p class="g-hint">Alcuni controlli non sono superati: si può approvare lo stesso, ma conviene sistemarli.</p><?php endif; ?>
            </form>
          <?php elseif ($a['stato'] === 'approvato'): ?>
            <form method="post" style="margin-top:10px"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><input type="hidden" name="azione" value="pubblica">
              <p class="g-sub">Approvato. Con un clic va online su <?= e(g_config()['dominio']) ?>, entra nella sitemap e nei riquadri "Leggi anche".</p>
              <button class="g-btn g-btn--oro" data-conferma="Pubblicare l'articolo sul sito?">Pubblica sul sito</button></form>
          <?php elseif ($a['stato'] === 'pubblicato'): ?>
            <p class="g-sub" style="margin-top:10px">Online dal <?= e(date('d/m/Y', strtotime((string) $a['pubblicato_ts']))) ?>.</p>
            <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
              <button class="g-btn g-btn--sm" name="azione" value="pubblica">Aggiorna sul sito</button>
              <button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="ritira" data-conferma="Togliere l'articolo dal sito?">Ritira dal sito</button></form>
          <?php else: ?>
            <p class="g-sub" style="margin-top:10px">Prima serve il testo: <?= $haKey ? 'premi "Scrivi con Claude" oppure scrivilo a mano.' : 'scrivilo a mano oppure inserisci la chiave di Claude in Impostazioni.' ?></p>
          <?php endif; ?>
        </section>
        <?php if ($a['corpo']): ?>
        <section class="g-card">
          <h2>Anteprima</h2>
          <div style="font-size:14px;line-height:1.6;max-height:520px;overflow:auto;border:1px solid var(--linea);border-radius:8px;padding:14px 16px;margin-top:10px">
            <h1 style="font-size:22px;margin-bottom:10px"><?= e($a['titolo']) ?></h1><?= pub_sanifica((string) $a['corpo']) ?>
          </div>
        </section>
        <?php endif; ?>
      </div>
    </div>
    <?php
    g_foot();
    exit;
}

/* ---------------- Elenco ---------------- */
$vista = array_key_exists($_GET['vista'] ?? '', ART_STATI) ? $_GET['vista'] : 'proposta';
$cont = [];
foreach ($pdo->query('SELECT stato, COUNT(*) n FROM articoli GROUP BY stato') as $r) {
    $cont[$r['stato']] = (int) $r['n'];
}
$q = $pdo->prepare('SELECT * FROM articoli WHERE stato=? ORDER BY aggiornato DESC LIMIT 200');
$q->execute([$vista]);
$righe = $q->fetchAll();
$decisive = art_parole_decisive(12);

g_head('Articoli e pagine', 'articoli');
?>
<section class="g-card">
  <div class="g-card__head">
    <div><h2>Traffico gratuito da Google</h2>
      <p class="g-sub" style="margin:4px 0 0">Claude usa le parole che portano contatti veri per proporre e scrivere articoli. Lo Studio rilegge e approva; poi si pubblica con un clic.</p></div>
    <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="azione" value="proponi">
      <button class="g-btn g-btn--ghost" name="motore" value="regole">Proposte automatiche</button>
      <button class="g-btn g-btn--oro" name="motore" value="claude" <?= $haKey ? '' : 'disabled' ?> title="<?= $haKey ? '' : 'Inserisci la chiave di Claude in Impostazioni' ?>">✦ Proponi con Claude</button>
    </form>
  </div>
  <p class="g-note">Consiglio: si parte dopo circa 3 mesi di campagne, quando i dati dicono quali parole portano clienti. 2–4 articoli al mese, sempre riletti dall'Avvocato.</p>
</section>
<div class="g-grid" style="grid-template-columns:2fr 1fr">
  <section class="g-card">
    <nav class="g-tabs">
      <?php foreach (ART_STATI as $k => $l): ?><a href="?vista=<?= $k ?>" class="<?= $k === $vista ? 'is-on' : '' ?>"><?= e($l) ?> · <?= $cont[$k] ?? 0 ?></a><?php endforeach; ?>
    </nav>
    <?php if (!$righe): ?><div class="g-empty">Niente qui.<?= $vista === 'proposta' ? ' Premi "Proposte automatiche" o "Proponi con Claude".' : '' ?></div><?php else: ?>
    <table class="g-table"><thead><tr><th>Titolo</th><th>Parola principale</th><th>Area</th><th></th></tr></thead><tbody>
    <?php foreach ($righe as $r): ?>
      <tr><td><a href="articoli.php?id=<?= (int) $r['id'] ?>"><b><?= e($r['titolo']) ?></b></a><?= $r['motivo'] && $vista === 'proposta' ? '<br><small class="g-hint">' . e(mb_strimwidth((string) $r['motivo'], 0, 160, '…')) . '</small>' : '' ?><?= $r['url'] ? '<br><small><a href="' . e($r['url']) . '" target="_blank" rel="noopener">' . e($r['url']) . '</a></small>' : '' ?></td>
        <td><?= e($r['parola']) ?></td><td><small><?= e($r['area']) ?></small></td>
        <td class="n"><form method="post" class="g-actions" style="justify-content:flex-end"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="vista" value="<?= e($vista) ?>">
          <?php if ($r['stato'] === 'proposta' && $haKey): ?><button class="g-btn g-btn--sm" name="azione" value="scrivi" data-conferma="Claude scrive la bozza (circa un minuto). Procedo?">✦ Scrivi</button><?php endif; ?>
          <a class="g-btn g-btn--sm g-btn--ghost" href="articoli.php?id=<?= (int) $r['id'] ?>">Apri</a>
          <?php if (in_array($r['stato'], ['proposta', 'bozza'], true)): ?><button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="scarta">Scarta</button><?php endif; ?></form></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <?php endif; ?>
    <?php if ($vista === 'pubblicato' && $righe): ?><form method="post" style="margin-top:12px"><?= g_csrf_field() ?><input type="hidden" name="azione" value="ripubblica"><input type="hidden" name="vista" value="pubblicato"><button class="g-btn g-btn--sm g-btn--ghost">Ripubblica tutti</button> <span class="g-hint">dopo aver ricaricato il sito via FTP, rimette articoli, sitemap ed elenchi</span></form><?php endif; ?>
    <h3 style="font-size:15px;margin:20px 0 8px">Proponi un argomento tuo</h3>
    <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="azione" value="nuova">
      <input type="text" name="titolo" placeholder="Titolo" style="max-width:320px" required><input type="text" name="parola" placeholder="Parola chiave principale" style="max-width:240px" required><button class="g-btn g-btn--ghost">Aggiungi</button></form>
  </section>
  <section class="g-card">
    <h2>Parole più decisive</h2>
    <p class="g-sub">Quelle che portano contatti veri pesano di più.</p>
    <table class="g-table"><tbody>
      <?php foreach ($decisive as $p): ?><tr><td><b><?= e($p['parola']) ?></b><br><small class="g-hint"><?= e($p['area']) ?> · <?= e($p['origine']) ?></small></td><td class="n"><small><?= $p['contatti'] ? $p['contatti'] . ' contatti' : ($p['clic'] ? $p['clic'] . ' clic' : '') ?></small></td></tr><?php endforeach; ?>
    </tbody></table>
  </section>
</div>
<?php g_foot();
