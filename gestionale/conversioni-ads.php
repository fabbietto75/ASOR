<?php
declare(strict_types=1);
/* Indirizzo che Google Ads legge da solo ogni giorno (Caricamenti pianificati da HTTPS).
   Contiene SOLO: codice del clic (gclid), nome della conversione, data e valore. Nessun nome, telefono o email. */
require __DIR__ . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$token = g_get('ads_token');
$dato = (string) ($_GET['k'] ?? '');
if ($dato === '') {
    $dato = (string) ($_SERVER['PHP_AUTH_PW'] ?? '');
    $h = (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    if ($dato === '' && stripos($h, 'basic ') === 0) {
        $parti = explode(':', (string) base64_decode(substr($h, 6)), 2);
        $dato = (string) ($parti[1] ?? '');
    }
}
if ($token === '' || !hash_equals($token, $dato)) {
    header('WWW-Authenticate: Basic realm="Gestionale"');
    http_response_code(401);
    exit('Accesso negato');
}

$nomi = [
    'nuovo' => g_get('conv_contatto', g_config()['nome_sito'] . ' - Contatto'),
    'appuntamento' => g_get('conv_appuntamento', g_config()['nome_sito'] . ' - Appuntamento'),
    'cliente' => g_get('conv_cliente', g_config()['nome_sito'] . ' - Cliente'),
];
$dal = date('Y-m-d', strtotime('-89 days'));
$q = db()->prepare("SELECT gclid, stato, creato, stato_ts, valore FROM clienti WHERE gclid IS NOT NULL AND gclid <> '' AND substr(creato,1,10) >= ? ORDER BY creato");
$q->execute([$dal]);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: inline; filename="conversioni.csv"');
$o = fopen('php://output', 'w');
fwrite($o, "Parameters:TimeZone=Europe/Rome\n");
fputcsv($o, ['Google Click ID', 'Conversion Name', 'Conversion Time', 'Conversion Value', 'Conversion Currency'], ',', '"', '');
foreach ($q as $r) {
    // ogni contatto arrivato da un annuncio
    fputcsv($o, [$r['gclid'], $nomi['nuovo'], $r['creato'], '', ''], ',', '"', '');
    if (in_array($r['stato'], ['appuntamento', 'cliente'], true)) {
        fputcsv($o, [$r['gclid'], $nomi['appuntamento'], $r['stato_ts'] ?: $r['creato'], '', ''], ',', '"', '');
    }
    if ($r['stato'] === 'cliente') {
        $v = (float) $r['valore'];
        fputcsv($o, [$r['gclid'], $nomi['cliente'], $r['stato_ts'] ?: $r['creato'], $v > 0 ? number_format($v, 2, '.', '') : '', $v > 0 ? 'EUR' : ''], ',', '"', '');
    }
}
