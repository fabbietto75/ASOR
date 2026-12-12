<?php
declare(strict_types=1);
/* Riceve le misurazioni dal sito (pagine viste e azioni). Nessun IP salvato:
   il visitatore è un codice anonimo che cambia ogni giorno e non si può ricondurre alla persona. */
require __DIR__ . '/lib/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(204); exit; }
$ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
if ($ua === '' || preg_match('/bot|crawl|spider|slurp|lighthouse|headless|preview|curl|wget|python|java\//i', $ua)) { http_response_code(204); exit; }
$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '');
$host = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
$oh = strtolower((string) parse_url($origin, PHP_URL_HOST));
if ($origin !== '' && $oh !== $host && $oh !== 'www.' . $host && 'www.' . $oh !== $host) { http_response_code(204); exit; }

$raw = file_get_contents('php://input', false, null, 0, 4000);
$d = json_decode((string) $raw, true);
if (!is_array($d)) { http_response_code(204); exit; }

$ev = in_array($d['e'] ?? '', ['pv', 'tel', 'wa', 'mail', 'form'], true) ? $d['e'] : null;
if (!$ev) { http_response_code(204); exit; }
$fonti = ['Google Ads', 'Google Maps', 'Pubblicità', 'Email', 'Google (gratuito)', 'Altri motori', 'Social', 'Altri siti', 'Diretto'];
$fonte = in_array($d['f'] ?? '', $fonti, true) ? $d['f'] : 'Diretto';
$cut = fn($v, $n) => mb_substr(trim(strip_tags((string) $v)), 0, $n);
$path = $cut($d['p'] ?? '/', 250);
if ($path === '' || $path[0] !== '/') { $path = '/'; }
$landing = $cut($d['l'] ?? $path, 250);

try {
    $pdo = db();
    $giorno = date('Y-m-d');
    $salt = g_get('sale_' . $giorno);
    if ($salt === '') {
        $salt = bin2hex(random_bytes(16));
        g_set('sale_' . $giorno, $salt);
        $pdo->prepare("DELETE FROM impostazioni WHERE chiave LIKE 'sale_%' AND chiave <> ?")->execute(['sale_' . $giorno]);
    }
    $vid = substr(hash('sha256', $salt . '|' . ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . $ua), 0, 16);

    $c = $pdo->prepare('SELECT COUNT(*) FROM visite WHERE giorno=? AND vid=?');
    $c->execute([$giorno, $vid]);
    if ((int) $c->fetchColumn() > 300) { http_response_code(204); exit; }

    $pdo->prepare('INSERT INTO visite (ts, giorno, ora, vid, evento, path, fonte, ref_host, campagna, termine, mobile, area, landing) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([g_now(), $giorno, (int) date('G'), $vid, $ev, $path, $fonte, $cut($d['r'] ?? '', 120), $cut($d['c'] ?? '', 120), $cut($d['t'] ?? '', 160), (int) !empty($d['m']), g_area($landing . ' ' . $path), $landing]);
} catch (Throwable $e) {
}
http_response_code(204);

// lavori automatici (Google Ads, analisi settimanale) dopo aver risposto al browser
require_once __DIR__ . '/lib/automazioni.php';
g_automazioni_in_coda();
