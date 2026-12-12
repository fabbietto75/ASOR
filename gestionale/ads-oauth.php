<?php
declare(strict_types=1);
/* Ritorno dall'autorizzazione Google: salva il collegamento con Google Ads. */
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/gads.php';
g_require(['admin']);
$state = (string) ($_GET['state'] ?? '');
if ($state === '' || !hash_equals((string) ($_SESSION['gads_state'] ?? ''), $state)) {
    g_flash('Autorizzazione non valida o scaduta: riprova da "Collegamento Ads".', 'err');
    g_redirect('google-ads.php');
}
unset($_SESSION['gads_state']);
if (isset($_GET['error'])) {
    g_flash('Autorizzazione annullata su Google.', 'err');
    g_redirect('google-ads.php');
}
try {
    gads_scambia_codice((string) ($_GET['code'] ?? ''));
    g_log('Collegato Google Ads tramite API');
    $msg = gads_sincronizza();
    g_flash('Google Ads collegato. ' . $msg);
} catch (Throwable $e) {
    g_set('gads_ultimo_errore', $e->getMessage());
    g_flash($e->getMessage(), 'err');
}
g_redirect('google-ads.php');
