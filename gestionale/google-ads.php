<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
g_require(['admin']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    if (($_POST['azione'] ?? '') === 'token') {
        g_set('ads_token', bin2hex(random_bytes(20)));
        g_log('Nuova password per Google Ads');
        g_flash('Nuova password creata: aggiornala anche in Google Ads.');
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
<section class="g-card">
  <h2>Come lavorano insieme gestionale e Google Ads</h2>
  <p class="g-sub">Due direzioni: Google Ads manda al gestionale clic e costi; il gestionale dice a Google Ads quali clic sono diventati appuntamenti e clienti veri.</p>
  <div class="g-grid g-grid--3" style="margin-top:6px">
    <div class="g-note"><b>1 · Da Ads al gestionale</b><br>Fogli di parole, termini, campagne e chiamate (sezione Campagne). Ogni annuncio porta con sé la parola cercata.</div>
    <div class="g-note"><b>2 · Dal gestionale ad Ads</b><br>Google legge ogni giorno, da solo, le conversioni registrate qui: contatto, appuntamento, cliente.</div>
    <div class="g-note"><b>3 · Risultato</b><br>Google impara a mostrare gli annunci a chi diventa cliente, non a chi clicca e basta. E i dati restano vostri anche senza Ads.</div>
  </div>
</section>

<div class="g-grid g-grid--2">
<section class="g-card">
  <h2>Passo 1 · Suffisso dell'URL finale</h2>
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
  <h2>Passo 2 · Conversioni lette da Google</h2>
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
    <label class="g-f">Contatto arrivato (modulo o chiamata registrata)<input type="text" name="conv_contatto" value="<?= e(g_get('conv_contatto', 'ASOR - Contatto')) ?>"></label>
    <label class="g-f">Appuntamento fissato<input type="text" name="conv_appuntamento" value="<?= e(g_get('conv_appuntamento', 'ASOR - Appuntamento')) ?>"></label>
    <label class="g-f">Diventato cliente (con il valore della pratica, se inserito)<input type="text" name="conv_cliente" value="<?= e(g_get('conv_cliente', 'ASOR - Cliente')) ?>"></label>
    <button class="g-btn">Salva</button>
  </form>
</section>
<section class="g-card">
  <h2>Passo 3 · Google Maps e altre fonti</h2>
  <p class="g-sub">Nel profilo dell'attività su Google (Maps), come indirizzo del sito usa questo: così il gestionale distingue le visite da Maps.</p>
  <div class="g-code" id="maps"><?= e($maps) ?></div>
  <p class="g-actions" style="margin-top:10px"><a href="#" class="g-btn g-btn--sm" data-copia="#maps">Copia</a></p>
  <p class="g-note" style="margin-top:14px"><b>Privacy:</b> a Google Ads va solo il codice anonimo del clic (gclid), il nome della conversione, la data e l'eventuale valore. Il gclid viene salvato solo se il visitatore ha accettato i cookie sul sito.</p>
</section>
</div>
<?php g_foot();
