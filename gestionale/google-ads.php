<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/gads.php';
require __DIR__ . '/lib/automazioni.php';
g_require(['admin']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    if (($_POST['azione'] ?? '') === 'token') {
        g_set('ads_token', bin2hex(random_bytes(20)));
        g_log('Nuova password per Google Ads');
        g_flash('Nuova password creata: aggiornala anche in Google Ads.');
    }
    $az = $_POST['azione'] ?? '';
    if ($az === 'api_dati') {
        foreach (['gads_client_id', 'gads_client_secret', 'gads_customer_id', 'gads_login_customer_id', 'gads_developer_token', 'gads_versione'] as $k) {
            $v = trim((string) ($_POST[$k] ?? ''));
            if ($k === 'gads_client_secret' && $v === '••••') {
                continue;
            }
            g_set($k, mb_substr($v, 0, 300));
        }
        g_log('Dati API Google Ads aggiornati');
        g_flash('Dati salvati. Ora premi "Collega con Google".');
    }
    if ($az === 'api_collega' && gads_pronto()) {
        $_SESSION['gads_state'] = bin2hex(random_bytes(16));
        header('Location: ' . gads_auth_url($_SESSION['gads_state']));
        exit;
    }
    if ($az === 'api_sync') {
        $r = g_automazioni(true);
        g_flash($r ? implode(' ', $r) : 'Niente da aggiornare.', str_contains(implode(' ', $r), 'errore') ? 'err' : 'ok');
    }
    if ($az === 'api_scollega') {
        foreach (['gads_refresh_token', 'gads_access_token', 'gads_access_scade'] as $k) {
            g_set($k, '');
        }
        g_log('Scollegato Google Ads');
        g_flash('Google Ads scollegato. I dati già letti restano nel gestionale.');
    }
    if ($az === 'api_campagne') {
        $ids = array_filter(array_map('strval', (array) ($_POST['camp'] ?? [])), 'ctype_digit');
        g_set('gads_campagne', implode(',', $ids));
        g_flash('Campagne di questo sito salvate.');
    }
    if ($az === 'auto') {
        g_set('analisi_auto', !empty($_POST['analisi_auto']) ? '1' : '0');
        g_flash('Impostazione salvata.');
    }
    if (($_POST['azione'] ?? '') === 'nomi') {
        foreach (['conv_contatto', 'conv_appuntamento', 'conv_cliente'] as $k) {
            g_set($k, mb_substr(trim((string) ($_POST[$k] ?? '')), 0, 100));
        }
        g_flash('Nomi delle conversioni salvati.');
    }
    g_redirect('google-ads.php');
}
if (g_get('ads_token') === '') {
    g_set('ads_token', bin2hex(random_bytes(20)));
}
$host = preg_replace('/[^a-z0-9.:-]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? g_config()['dominio']));
$base = 'https://' . $host . '/gestionale/conversioni-ads.php';
$token = g_get('ads_token');
$suffisso = 'utm_source=google&utm_medium=cpc&utm_campaign={campaignid}&utm_term={keyword}';
$maps = 'https://' . g_config()['dominio'] . '/?utm_source=google&utm_medium=maps';
$n = (int) $pdo->query("SELECT COUNT(*) FROM clienti WHERE gclid IS NOT NULL AND gclid <> ''")->fetchColumn();
$nApp = (int) $pdo->query("SELECT COUNT(*) FROM clienti WHERE gclid IS NOT NULL AND gclid <> '' AND stato IN ('appuntamento','cliente')")->fetchColumn();

g_head('Collegamento con Google Ads', 'google-ads');
?>
<?php
$conf = gads_conf();
$coll = gads_collegato();
$str = gads_struttura();
$campSito = gads_campagne_sito();
$azioni = $pdo->query('SELECT * FROM ads_azioni ORDER BY id DESC LIMIT 12')->fetchAll();
$errore = g_get('gads_ultimo_errore');
?>
<section class="g-card">
  <div class="g-card__head">
    <div><h2>Collegamento automatico con Google Ads</h2>
      <p class="g-sub" style="margin:4px 0 0">Con l'API ufficiale di Google: ogni notte il gestionale legge parole cercate, clic, costi e chiamate; le parole approvate tornano in Google Ads da sole.</p></div>
    <div><?php if ($coll): ?><span class="g-badge g-badge--cliente" style="font-size:13px;padding:6px 12px">● Collegato</span><?php elseif (gads_pronto()): ?><span class="g-badge g-badge--nuovo" style="font-size:13px;padding:6px 12px">Da autorizzare</span><?php else: ?><span class="g-badge g-badge--non_interessato" style="font-size:13px;padding:6px 12px">Non configurato</span><?php endif; ?></div>
  </div>
  <?php if ($errore): ?><div class="g-flash g-flash--err"><?= e($errore) ?></div><?php endif; ?>
  <?php if ($coll): ?>
    <div class="g-kpis" style="margin-bottom:16px">
      <?= g_kpi(e(implode('-', str_split($conf['customer_id'], 3)) ?: '–'), 'Account Google Ads') ?>
      <?= g_kpi(g_get('gads_ultima_sync') ? e(date('d/m H:i', strtotime(g_get('gads_ultima_sync')))) : '–', 'Ultima lettura automatica') ?>
      <?= g_kpi((string) count($campSito), 'Campagne di questo sito') ?>
      <?= g_kpi((string) count(gads_gruppi_sito()), 'Gruppi di annunci') ?>
    </div>
    <div class="g-grid g-grid--2">
      <form method="post"><?= g_csrf_field() ?><input type="hidden" name="azione" value="api_campagne">
        <h3 style="font-size:15px;margin-bottom:6px">Quali campagne sono di <?= e(g_config()['nome_sito']) ?>?</h3>
        <p class="g-hint" style="margin:0 0 10px">Se ASOR e CEDIM usano lo stesso account, qui si sceglie quali campagne legge e modifica questo gestionale.</p>
        <?php foreach ($str['campagne'] as $c): ?>
          <label style="display:flex;gap:8px;align-items:center;font-size:14px;padding:4px 0"><input type="checkbox" name="camp[]" value="<?= e($c['id']) ?>" <?= in_array($c['id'], $campSito, true) ? 'checked' : '' ?>> <?= e($c['nome']) ?> <small class="g-hint"><?= $c['stato'] === 'ENABLED' ? 'attiva' : 'in pausa' ?></small></label>
        <?php endforeach; ?>
        <?php if (!$str['campagne']): ?><p class="g-hint">Nessuna campagna letta: premi "Leggi adesso".</p><?php endif; ?>
        <p class="g-actions" style="margin-top:10px"><button class="g-btn g-btn--sm">Salva campagne</button></p>
      </form>
      <div>
        <h3 style="font-size:15px;margin-bottom:6px">Ultime operazioni automatiche</h3>
        <table class="g-table"><tbody>
          <?php foreach ($azioni as $x): ?><tr><td style="width:96px"><small><?= e(date('d/m H:i', strtotime($x['ts']))) ?></small></td><td><small><b><?= e($x['tipo']) ?></b> <?= e($x['testo']) ?><br><span style="color:<?= $x['ok'] ? 'var(--verde)' : 'var(--rosso)' ?>"><?= e($x['esito']) ?></span></small></td></tr><?php endforeach; ?>
          <?php if (!$azioni): ?><tr><td class="g-hint">Ancora nessuna operazione.</td></tr><?php endif; ?>
        </tbody></table>
      </div>
    </div>
    <form method="post" class="g-actions" style="margin-top:14px"><?= g_csrf_field() ?>
      <button class="g-btn g-btn--oro" name="azione" value="api_sync">Leggi adesso da Google Ads</button>
      <button class="g-btn g-btn--ghost" name="azione" value="api_scollega" data-conferma="Scollegare Google Ads? I dati già letti restano.">Scollega</button>
    </form>
  <?php else: ?>
    <div class="g-grid g-grid--2">
      <div>
        <ol class="g-steps">
          <li>Su <b>console.cloud.google.com</b>, con l'account Google dello Studio, crea un progetto (es. "Gestionale <?= e(g_config()['nome_sito']) ?>") e attiva <b>Google Ads API</b>.</li>
          <li>Nella pagina <b>Google Ads API</b> del progetto richiedi l'accesso agli account reali (livello Explorer o Basic). I tempi dipendono da Google.</li>
          <li><b>API e servizi → Credenziali → Crea ID client OAuth</b> (applicazione web). Come URI di reindirizzamento autorizzato inserisci:<br><span class="g-code" id="redir" style="display:inline-block;padding:4px 8px;margin-top:4px"><?= e(gads_redirect_uri()) ?></span> <a href="#" class="g-btn g-btn--sm g-btn--ghost" data-copia="#redir">Copia</a></li>
          <li>Copia qui <b>ID client</b> e <b>client secret</b>, insieme all'<b>ID dell'account Google Ads</b> (in alto a destra in Google Ads, es. 123-456-7890).</li>
          <li>Premi <b>Collega con Google</b> e accetta con l'account che gestisce le campagne.</li>
        </ol>
      </div>
      <form method="post" class="g-form"><?= g_csrf_field() ?><input type="hidden" name="azione" value="api_dati">
        <label class="g-f">ID client OAuth<input type="text" name="gads_client_id" value="<?= e($conf['client_id']) ?>" placeholder="…apps.googleusercontent.com"></label>
        <label class="g-f">Client secret<input type="password" name="gads_client_secret" value="<?= $conf['client_secret'] ? '••••' : '' ?>" autocomplete="off"></label>
        <div class="g-form g-form--2">
          <label class="g-f">ID account Google Ads<input type="text" name="gads_customer_id" value="<?= e(g_get('gads_customer_id')) ?>" placeholder="123-456-7890"></label>
          <label class="g-f">ID account amministratore <span class="g-hint">solo se c'è un MCC</span><input type="text" name="gads_login_customer_id" value="<?= e(g_get('gads_login_customer_id')) ?>"></label>
          <label class="g-f">Developer token <span class="g-hint">facoltativo</span><input type="text" name="gads_developer_token" value="<?= e($conf['developer_token']) ?>"></label>
          <label class="g-f">Versione API<input type="text" name="gads_versione" value="<?= e($conf['versione']) ?>"></label>
        </div>
        <div class="g-actions"><button class="g-btn">Salva</button>
          <?php if (gads_pronto()): ?><button class="g-btn g-btn--oro" name="azione" value="api_collega" formnovalidate>Collega con Google →</button><?php endif; ?></div>
      </form>
    </div>
    <p class="g-note" style="margin-top:14px">Finché il collegamento non è attivo, tutto funziona lo stesso caricando il foglio CSV da Google Ads in "Campagne", e incollando in Ads le parole approvate.</p>
  <?php endif; ?>
</section>

<section class="g-card">
  <h2>Automazioni</h2>
  <p class="g-sub">Partono da sole con le visite al sito, senza bisogno di altro sul server.</p>
  <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="azione" value="auto">
    <label style="display:flex;gap:8px;align-items:center;font-size:14px"><input type="checkbox" name="analisi_auto" value="1" <?= g_get('analisi_auto', '1') === '1' ? 'checked' : '' ?>> Ogni settimana prepara l'analisi delle parole (con Claude, se la chiave è inserita) da approvare</label>
    <button class="g-btn g-btn--sm g-btn--ghost">Salva</button>
  </form>
  <p class="g-hint" style="margin-top:10px">Facoltativo, per una lettura notturna puntuale: un servizio di cron esterno può aprire ogni notte <span class="g-code" style="padding:2px 6px">https://<?= e($host) ?>/gestionale/cron.php?k=<?= e(substr($token, 0, 6)) ?>…</span> (chiave completa = password delle conversioni qui sotto).</p>
</section>

<div class="g-grid g-grid--2">
<section class="g-card">
  <h2>Suffisso dell'URL finale</h2>
  <p class="g-sub">Va inserito una volta sola, a livello di account. Così il gestionale sa da quale campagna e da quale parola arriva ogni visita e ogni contatto.</p>
  <div class="g-code" id="suff"><?= e($suffisso) ?></div>
  <p class="g-actions" style="margin-top:10px"><a href="#" class="g-btn g-btn--sm" data-copia="#suff">Copia</a></p>
  <ol class="g-steps" style="margin-top:12px">
    <li>Google Ads → <b>Amministrazione → Impostazioni account</b> (oppure Impostazioni della campagna).</li>
    <li><b>Opzioni URL della campagna → Suffisso URL finale</b>: incolla il testo e salva.</li>
    <li>Lascia attivo il <b>tagging automatico</b> (gclid): serve per il passo 2.</li>
  </ol>
</section>

<section class="g-card">
  <h2>Conversioni lette da Google</h2>
  <p class="g-sub">Ora: <b><?= $n ?></b> contatti collegati a un clic di Google, di cui <b><?= $nApp ?></b> appuntamenti o clienti.</p>
  <ol class="g-steps">
    <li>Google Ads → <b>Obiettivi → Conversioni → Nuova azione di conversione → Importa → CRM, file o altre origini dati → Conversioni da clic</b>. Creane tre, con i nomi qui sotto.</li>
    <li><b>Conversioni → Caricamenti → Pianificazioni → +</b>. Origine: <b>HTTPS</b>.</li>
    <li>Indirizzo, utente e password:</li>
  </ol>
  <table class="g-table"><tbody>
    <tr><td class="g-hint">Indirizzo</td><td><span class="g-code" id="url" style="display:block;padding:8px"><?= e($base) ?></span></td><td><a href="#" class="g-btn g-btn--sm g-btn--ghost" data-copia="#url">Copia</a></td></tr>
    <tr><td class="g-hint">Utente</td><td><span class="g-code" style="display:block;padding:8px">googleads</span></td><td></td></tr>
    <tr><td class="g-hint">Password</td><td><span class="g-code" id="tok" style="display:block;padding:8px"><?= e($token) ?></span></td><td><a href="#" class="g-btn g-btn--sm g-btn--ghost" data-copia="#tok">Copia</a></td></tr>
  </tbody></table>
  <p class="g-hint" style="margin-top:10px">4. Frequenza: <b>ogni giorno</b>. Se la password finisce in mani sbagliate:</p>
  <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="azione" value="token">
    <button class="g-btn g-btn--sm g-btn--ghost" data-conferma="Creare una nuova password? Andrà aggiornata anche in Google Ads.">Crea nuova password</button>
    <a class="g-btn g-btn--sm g-btn--ghost" href="conversioni-ads.php?k=<?= e($token) ?>">⬇ Scarica il file ora (per caricarlo a mano)</a></form>
</section>
</div>

<div class="g-grid g-grid--2">
<section class="g-card">
  <h2>Nomi delle conversioni</h2>
  <p class="g-sub">Devono essere identici ai nomi delle azioni di conversione create in Google Ads.</p>
  <form method="post" class="g-form"><?= g_csrf_field() ?><input type="hidden" name="azione" value="nomi">
    <label class="g-f">Contatto arrivato (modulo o chiamata registrata)<input type="text" name="conv_contatto" value="<?= e(g_get('conv_contatto', g_config()['nome_sito'] . ' - Contatto')) ?>"></label>
    <label class="g-f">Appuntamento fissato<input type="text" name="conv_appuntamento" value="<?= e(g_get('conv_appuntamento', g_config()['nome_sito'] . ' - Appuntamento')) ?>"></label>
    <label class="g-f">Diventato cliente (con il valore della pratica, se inserito)<input type="text" name="conv_cliente" value="<?= e(g_get('conv_cliente', g_config()['nome_sito'] . ' - Cliente')) ?>"></label>
    <button class="g-btn">Salva</button>
  </form>
</section>
<section class="g-card">
  <h2>Google Maps e altre fonti</h2>
  <p class="g-sub">Nel profilo dell'attività su Google (Maps), come indirizzo del sito usa questo: così il gestionale distingue le visite da Maps.</p>
  <div class="g-code" id="maps"><?= e($maps) ?></div>
  <p class="g-actions" style="margin-top:10px"><a href="#" class="g-btn g-btn--sm" data-copia="#maps">Copia</a></p>
  <p class="g-note" style="margin-top:14px"><b>Privacy:</b> a Google Ads va solo il codice anonimo del clic (gclid), il nome della conversione, la data e l'eventuale valore. Il gclid viene salvato solo se il visitatore ha accettato i cookie sul sito.</p>
</section>
</div>
<?php g_foot();
