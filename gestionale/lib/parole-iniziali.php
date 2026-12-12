<?php
declare(strict_types=1);
/* Caricamento della mappa iniziale delle parole (dal file del sito: lib/sito-<sito>.php). */

function g_parole_mappa(): array { return sito_parole_mappa(); }
function g_parole_escluse(): array { return sito_parole_escluse(); }

function g_parole_iniziali(): void
{
    $pdo = db();
    if ((int) $pdo->query('SELECT COUNT(*) FROM parole')->fetchColumn() > 0) {
        return;
    }
    $ins = $pdo->prepare('INSERT INTO parole (parola, area, sito, tipo, corrispondenza, priorita, note, stato, creato) VALUES (?,?,?,?,?,?,?,?,?)');
    $now = g_now();
    foreach (g_parole_mappa() as $area => $gruppi) {
        foreach ($gruppi as [$prio, $tipo, $uso, $pagina, $parole]) {
            foreach ($parole as $p) {
                $ins->execute([$p, $area, g_config()['nome_sito'], $tipo, 'frase', $prio, $uso . ' · ' . $pagina, 'attiva', $now]);
            }
        }
    }
    foreach (g_parole_escluse() as $gruppo => $parole) {
        foreach ($parole as $p) {
            $ins->execute([$p, 'Esclusa', g_config()['nome_sito'], $gruppo, 'frase', '', 'Da escludere in Google Ads', 'esclusa', $now]);
        }
    }
}
