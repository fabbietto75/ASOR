<?php
declare(strict_types=1);
/* Lavori automatici: lettura notturna da Google Ads e analisi settimanale delle parole.
   Partono da soli con le visite al sito (nessun cron necessario su Aruba) oppure da cron.php. */

require_once __DIR__ . '/gads.php';
require_once __DIR__ . '/claude.php';

function g_automazioni(bool $forza = false): array
{
    $fatto = [];
    // evita due esecuzioni insieme
    $lock = (int) g_get('auto_lock', '0');
    if (!$forza && $lock > time() - 600) {
        return $fatto;
    }
    g_set('auto_lock', (string) time());
    try {
        if (gads_collegato()) {
            $ultima = strtotime(g_get('gads_ultima_sync', '2000-01-01')) ?: 0;
            if ($forza || $ultima < time() - 20 * 3600) {
                try {
                    $fatto[] = gads_sincronizza();
                } catch (Throwable $e) {
                    g_set('gads_ultimo_errore', $e->getMessage());
                    gads_log('lettura', '', $e->getMessage(), false);
                    $fatto[] = $e->getMessage();
                }
            }
        }
        if (g_get('analisi_auto', '1') === '1') {
            $ultima = (string) db()->query('SELECT MAX(ts) FROM analisi')->fetchColumn();
            if ($forza || !$ultima || strtotime($ultima) < time() - 7 * 86400) {
                $fonte = an_fonte();
                if ($fonte) {
                    $imp = $fonte['import'];
                    $esiti = an_esiti($imp['da'], $imp['a']);
                    $dati = an_regole($fonte['righe'], $esiti);
                    $motore = 'regole';
                    if (claude_chiave() !== '') {
                        try {
                            $dati = an_claude($fonte, $esiti, $dati);
                            $motore = 'claude';
                        } catch (Throwable $e) {
                        }
                    }
                    db()->prepare('INSERT INTO analisi (ts, da, a, motore, sintesi, json) VALUES (?,?,?,?,?,?)')
                        ->execute([g_now(), $imp['da'], $imp['a'], $motore, (string) ($dati['sintesi'] ?? ''), json_encode($dati, JSON_UNESCAPED_UNICODE)]);
                    g_set('analisi_da_vedere', '1');
                    $fatto[] = 'Nuova analisi settimanale delle parole (' . $motore . ') pronta da approvare.';
                }
            }
        }
    } finally {
        g_set('auto_lock', '0');
    }
    return $fatto;
}

/** Da chiamare dopo aver risposto al visitatore: non rallenta il sito. */
function g_automazioni_in_coda(): void
{
    $ultimo = (int) g_get('auto_controllo', '0');
    if ($ultimo > time() - 900) {
        return;
    }
    g_set('auto_controllo', (string) time());
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
    ignore_user_abort(true);
    @set_time_limit(240);
    try {
        g_automazioni();
    } catch (Throwable $e) {
    }
}
