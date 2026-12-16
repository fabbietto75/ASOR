<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
$me = g_require(['admin']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    $az = $_POST['azione'] ?? '';
    if ($az === 'telefoni') {
        foreach (['tel_fisso', 'tel_whatsapp', 'tel_avvocato'] as $k) {
            g_set($k, mb_substr(preg_replace('/[^\d+ ]/', '', (string) ($_POST[$k] ?? '')), 0, 25));
        }
        g_set('wa_pulsante', !empty($_POST['wa_pulsante']) ? '1' : '0');
        g_set('wa_messaggio', mb_substr(trim((string) ($_POST['wa_messaggio'] ?? '')), 0, 300));
        g_flash('Telefoni salvati. Il pulsante WhatsApp sul sito si aggiorna subito.');
    }
    if ($az === 'claude') {
        $k = trim((string) ($_POST['claude_api_key'] ?? ''));
        if ($k !== '' && $k !== '••••') {
            g_set('claude_api_key', $k);
        }
        if (!empty($_POST['togli'])) {
            g_set('claude_api_key', '');
        }
        g_set('claude_modello', preg_replace('/[^a-z0-9.\-]/', '', (string) ($_POST['claude_modello'] ?? '')) ?: 'claude-sonnet-5-5');
        g_set('budget_ads', (string) max(0, (int) ($_POST['budget_ads'] ?? 0)));
        g_log('Modificate impostazioni Claude/budget');
        g_flash('Impostazioni salvate.');
    }
    if ($az === 'privacy') {
        g_set('privacy_mesi', (string) max(6, min(120, (int) ($_POST['privacy_mesi'] ?? 24))));
        require_once __DIR__ . '/lib/automazioni.php';
        $r = g_privacy_pulizia(true);
        g_log('Impostazioni privacy aggiornate');
        g_flash('Impostazioni privacy salvate. ' . ($r ? implode(' ', $r) : 'Nessun dato da cancellare oggi.'));
    }
    if ($az === 'utente') {
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $ut = trim((string) ($_POST['utente'] ?? ''));
        $pw = (string) ($_POST['password'] ?? '');
        $ruolo = ($_POST['ruolo'] ?? '') === 'admin' ? 'admin' : 'segreteria';
        if ($nome === '' || !preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $ut) || strlen($pw) < 10) {
            g_flash('Servono nome, utente (almeno 3 caratteri) e password di almeno 10 caratteri.', 'err');
        } else {
            try {
                $pdo->prepare('INSERT INTO utenti (nome, utente, hash, ruolo, attivo, creato) VALUES (?,?,?,?,1,?)')->execute([$nome, $ut, password_hash($pw, PASSWORD_DEFAULT), $ruolo, g_now()]);
                g_log('Creato utente ' . $ut);
                g_flash('Utente creato.');
            } catch (Throwable $e) {
                g_flash('Questo nome utente esiste già.', 'err');
            }
        }
    }
    if ($az === 'utente_stato' && (int) $_POST['id'] !== (int) $me['id']) {
        $pdo->prepare('UPDATE utenti SET attivo = 1 - attivo WHERE id=?')->execute([(int) $_POST['id']]);
        g_flash('Utente aggiornato.');
    }
    if ($az === 'password') {
        $id = (int) $_POST['id'];
        $pw = (string) ($_POST['password'] ?? '');
        if (strlen($pw) < 10) {
            g_flash('La password deve avere almeno 10 caratteri.', 'err');
        } else {
            $pdo->prepare('UPDATE utenti SET hash=? WHERE id=?')->execute([password_hash($pw, PASSWORD_DEFAULT), $id]);
            g_log('Cambiata password utente #' . $id);
            g_flash('Password cambiata.');
        }
    }
    g_redirect('impostazioni.php');
}

$utenti = $pdo->query('SELECT * FROM utenti ORDER BY id')->fetchAll();
$reg = $pdo->query('SELECT * FROM registro ORDER BY id DESC LIMIT 25')->fetchAll();
$haKey = g_get('claude_api_key') !== '';
g_head('Impostazioni', 'impostazioni');
?>
<div class="g-grid g-grid--2">
  <section class="g-card">
    <h2>Telefoni e WhatsApp</h2>
    <p class="g-sub">Numeri dello Studio. Il fisso può essere deviato sul cellulare dell'avvocato dall'operatore telefonico.</p>
    <form method="post" class="g-form"><?= g_csrf_field() ?><input type="hidden" name="azione" value="telefoni">
      <div class="g-form g-form--2">
        <label class="g-f">Numero fisso dello Studio<input type="tel" name="tel_fisso" value="<?= e(g_get('tel_fisso', (string) g_config()['tel_fisso'])) ?>"></label>
        <label class="g-f">Numero WhatsApp<input type="tel" name="tel_whatsapp" value="<?= e(g_get('tel_whatsapp')) ?>" placeholder="es. 333 1234567"></label>
        <label class="g-f full">Cellulare dell'avvocato <span class="g-hint">per gli avvisi dei nuovi contatti con un clic</span><input type="tel" name="tel_avvocato" value="<?= e(g_get('tel_avvocato')) ?>"></label>
      </div>
      <label style="display:flex;gap:8px;align-items:center;font-size:14px"><input type="checkbox" name="wa_pulsante" value="1" <?= g_get('wa_pulsante', (string) g_config()['wa_pulsante']) === '1' ? 'checked' : '' ?>> Mostra il pulsante verde WhatsApp su tutto il sito</label>
      <label class="g-f">Messaggio già scritto per chi apre WhatsApp dal sito<input type="text" name="wa_messaggio" value="<?= e(g_get('wa_messaggio', (string) g_config()['wa_messaggio'])) ?>"></label>
      <button class="g-btn">Salva</button>
    </form>
  </section>
  <section class="g-card">
    <h2>Claude e budget</h2>
    <p class="g-sub">La chiave si crea su console.anthropic.com (API Keys). Costo indicativo: pochi euro al mese per le analisi settimanali.</p>
    <form method="post" class="g-form"><?= g_csrf_field() ?><input type="hidden" name="azione" value="claude">
      <label class="g-f">Chiave API di Claude <span class="g-hint"><?= $haKey ? '✅ inserita' : 'non inserita' ?></span><input type="password" name="claude_api_key" value="<?= $haKey ? '••••' : '' ?>" autocomplete="off" placeholder="sk-ant-…"></label>
      <?php if ($haKey): ?><label style="display:flex;gap:8px;align-items:center;font-size:13px"><input type="checkbox" name="togli" value="1"> Rimuovi la chiave</label><?php endif; ?>
      <label class="g-f">Modello<input type="text" name="claude_modello" value="<?= e(g_get('claude_modello', 'claude-sonnet-5-5')) ?>"></label>
      <label class="g-f">Budget mensile Google Ads <?= e(g_config()['nome_sito']) ?> (€) <span class="g-hint">compare nel report</span><input type="number" name="budget_ads" min="0" step="50" value="<?= e(g_get('budget_ads', (string) g_config()['budget_ads'])) ?>"></label>
      <button class="g-btn">Salva</button>
    </form>
  </section>
</div>

<section class="g-card">
  <h2>Privacy (GDPR)</h2>
  <p class="g-sub">Il gestionale applica da solo i tempi scritti nell'<a href="<?= e(g_config()['privacy_url'] ?? '/') ?>" target="_blank" rel="noopener">informativa privacy del sito</a>.</p>
  <div class="g-grid g-grid--2">
    <ul style="margin:0;padding-left:18px;font-size:14px;line-height:1.7">
      <li>Richieste che non diventano appuntamento o incarico: cancellate dopo <b><?= (int) g_get('privacy_mesi', '24') ?> mesi</b> dall'ultimo aggiornamento.</li>
      <li>Appuntamenti e clienti: restano finché servono per l'incarico (10 anni per legge); si cancellano a mano.</li>
      <li>Codice del clic di Google Ads: cancellato dopo <b>90 giorni</b>.</li>
      <li>Statistiche delle visite: anonime, senza cookie e senza IP; tenute <b>26 mesi</b>.</li>
      <li>A Claude non arrivano mai nomi, telefoni o email.</li>
      <li>Ogni scheda ha i pulsanti per <b>scaricare i dati</b> della persona e <b>cancellarli su sua richiesta</b>.</li>
    </ul>
    <form method="post" class="g-form"><?= g_csrf_field() ?><input type="hidden" name="azione" value="privacy">
      <label class="g-f">Conservazione delle richieste senza incarico (mesi)<input type="number" name="privacy_mesi" min="6" max="120" value="<?= e(g_get('privacy_mesi', '24')) ?>"></label>
      <p class="g-hint" style="margin:0">Se cambi il numero, aggiorna anche l'informativa sul sito (punto 6).</p>
      <button class="g-btn">Salva e applica adesso</button>
      <p class="g-hint" style="margin:0">Ultima pulizia automatica: <?= e(g_get('privacy_ultima_pulizia') ? g_data_it(g_get('privacy_ultima_pulizia')) : 'non ancora eseguita') ?></p>
    </form>
  </div>
</section>

<section class="g-card">
  <h2>Utenti</h2>
  <p class="g-sub"><b>Amministratore</b>: vede tutto. <b>Segreteria</b>: solo cruscotto e contatti.</p>
  <table class="g-table"><thead><tr><th>Nome</th><th>Utente</th><th>Profilo</th><th>Ultimo accesso</th><th>Stato</th><th></th></tr></thead><tbody>
  <?php foreach ($utenti as $x): ?>
    <tr><td><b><?= e($x['nome']) ?></b></td><td><?= e($x['utente']) ?></td><td><?= $x['ruolo'] === 'admin' ? 'Amministratore' : 'Segreteria' ?></td>
      <td><?= $x['ultimo_accesso'] ? e(date('d/m/Y H:i', strtotime($x['ultimo_accesso']))) : '–' ?></td>
      <td><?= $x['attivo'] ? '<span class="g-badge g-badge--cliente">Attivo</span>' : '<span class="g-badge g-badge--non_interessato">Disattivato</span>' ?></td>
      <td class="n"><form method="post" class="g-actions" style="justify-content:flex-end"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $x['id'] ?>">
        <input type="password" name="password" placeholder="Nuova password" style="width:160px;padding:5px 8px" autocomplete="new-password">
        <button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="password">Cambia</button>
        <?php if ((int) $x['id'] !== (int) $me['id']): ?><button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="utente_stato"><?= $x['attivo'] ? 'Disattiva' : 'Riattiva' ?></button><?php endif; ?></form></td></tr>
  <?php endforeach; ?>
  </tbody></table>
  <h3 style="font-size:15px;margin:20px 0 10px">Nuovo utente</h3>
  <form method="post" class="g-actions"><?= g_csrf_field() ?><input type="hidden" name="azione" value="utente">
    <input type="text" name="nome" placeholder="Nome e cognome" style="max-width:200px" required>
    <input type="text" name="utente" placeholder="Utente" style="max-width:150px" required>
    <input type="password" name="password" placeholder="Password (10+ caratteri)" style="max-width:200px" required autocomplete="new-password">
    <select name="ruolo" style="max-width:160px"><option value="segreteria">Segreteria</option><option value="admin">Amministratore</option></select>
    <button class="g-btn">Crea</button>
  </form>
</section>

<section class="g-card">
  <h2>Registro delle attività</h2>
  <p class="g-sub">Ultimi accessi e modifiche, per sicurezza.</p>
  <table class="g-table"><tbody>
  <?php foreach ($reg as $r): ?><tr><td style="width:150px"><?= e(date('d/m/Y H:i', strtotime($r['ts']))) ?></td><td style="width:140px"><?= e($r['utente']) ?></td><td><?= e($r['azione']) ?></td></tr><?php endforeach; ?>
  </tbody></table>
</section>
<?php g_foot();
