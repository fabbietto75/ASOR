<?php
declare(strict_types=1);
/* Banner per il sito: ?pos=home|interne restituisce un banner attivo; ?c=ID conta il clic e porta al link. */
require __DIR__ . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex');
$pdo = db();
if (isset($_GET['c'])) {
    $s = $pdo->prepare('SELECT * FROM banner WHERE id=?');
    $s->execute([(int) $_GET['c']]);
    $b = $s->fetch();
    if (!$b || !preg_match('#^(https?://|/)#', (string) $b['link'])) { header('Location: /'); exit; }
    $pdo->prepare('UPDATE banner SET clic = clic + 1 WHERE id=?')->execute([$b['id']]);
    header('Location: ' . $b['link'], true, 302);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$pos = ($_GET['pos'] ?? '') === 'home' ? 'home' : 'interne';
$oggi = date('Y-m-d');
$s = $pdo->prepare("SELECT * FROM banner WHERE attivo=1 AND (posizione=? OR posizione='tutte') AND (dal IS NULL OR dal='' OR dal<=?) AND (al IS NULL OR al='' OR al>=?)");
$s->execute([$pos, $oggi, $oggi]);
$tutti = $s->fetchAll();
$out = ['banner' => null, 'wa' => null];
if ($tutti) {
    $b = $tutti[random_int(0, count($tutti) - 1)];
    $pdo->prepare('UPDATE banner SET viste = viste + 1 WHERE id=?')->execute([$b['id']]);
    $out['banner'] = [
        'id' => (int) $b['id'],
        'img' => '/gestionale/upload/' . rawurlencode(basename((string) $b['immagine'])),
        'titolo' => (string) $b['titolo'],
        'ext' => (bool) preg_match('#^https?://#', (string) $b['link']) && parse_url((string) $b['link'], PHP_URL_HOST) !== ($_SERVER['HTTP_HOST'] ?? ''),
    ];
}
// Pulsante WhatsApp gestito dal gestionale
$wa = preg_replace('/\D/', '', g_get('tel_whatsapp'));
if ($wa !== '' && g_get('wa_pulsante', (string) g_config()['wa_pulsante']) === '1') {
    if (strlen($wa) <= 10) { $wa = '39' . $wa; }
    $out['wa'] = ['n' => $wa, 'msg' => g_get('wa_messaggio', (string) g_config()['wa_messaggio'])];
}
echo json_encode($out, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
