<?php
declare(strict_types=1);
/* Facoltativo: un servizio di cron esterno (es. cron-job.org) può chiamare ogni notte
   https://dominio/gestionale/cron.php?k=<chiave in "Collegamento Ads"> */
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/automazioni.php';
header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');
$k = g_get('ads_token');
if ($k === '' || !hash_equals($k, (string) ($_GET['k'] ?? ''))) {
    http_response_code(403);
    exit('Accesso negato');
}
@set_time_limit(240);
echo implode("\n", g_automazioni()) ?: 'Niente da fare.';
