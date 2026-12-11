<?php
declare(strict_types=1);
/* Chiamato da send-contact.php: salva il contatto nel gestionale. Se qualcosa va storto non blocca mai l'invio del modulo. */
function g_salva_contatto_dal_sito(array $c): void
{
    try {
        require_once __DIR__ . '/bootstrap.php';
        $fonte = (string) ($c['fonte'] ?? '');
        $prov = $fonte === 'Google Ads' ? 'Google Ads' : ($fonte === 'Google (gratuito)' || $fonte === 'Google Maps' ? 'Google (gratuito)' : ($fonte === 'Social' ? 'Social' : 'Modulo sito'));
        $landing = mb_substr((string) ($c['landing'] ?? ''), 0, 250);
        $area = g_area($landing . ' ' . ($c['oggetto'] ?? '') . ' ' . ($c['termine'] ?? ''));
        db()->prepare('INSERT INTO clienti (creato, aggiornato, nome, telefono, email, area, provenienza, stato, note, messaggio, gclid, landing, termine, stato_ts) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([g_now(), g_now(), $c['nome'] ?? '', $c['telefono'] ?? '', $c['email'] ?? '', $area === 'Generale' ? 'Altro' : $area, $prov, 'nuovo',
                'Fonte visita: ' . ($fonte ?: 'n.d.') . ($c['oggetto'] ? ' · Oggetto: ' . $c['oggetto'] : ''),
                mb_substr((string) ($c['messaggio'] ?? ''), 0, 5000), mb_substr((string) ($c['gclid'] ?? ''), 0, 200), $landing, mb_substr((string) ($c['termine'] ?? ''), 0, 160), g_now()]);
    } catch (Throwable $e) {
    }
}
