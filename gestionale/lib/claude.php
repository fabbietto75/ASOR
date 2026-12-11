<?php
declare(strict_types=1);
/* Collegamento a Claude (API Anthropic) e analisi delle parole chiave.
   A Claude arrivano solo parole, clic, costi e conteggi: mai nomi, telefoni o email dei clienti. */

function claude_chiave(): string
{
    return trim(g_get('claude_api_key'));
}

function claude_modello(): string
{
    return g_get('claude_modello', 'claude-sonnet-5-5') ?: 'claude-sonnet-5-5';
}

function claude_chiedi(string $sistema, string $messaggio, int $maxTok = 4000): string
{
    $key = claude_chiave();
    if ($key === '') {
        throw new RuntimeException('Manca la chiave di Claude: inseriscila in Impostazioni.');
    }
    $body = json_encode([
        'model' => claude_modello(),
        'max_tokens' => $maxTok,
        'system' => $sistema,
        'messages' => [['role' => 'user', 'content' => $messaggio]],
    ], JSON_UNESCAPED_UNICODE);
    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_HTTPHEADER => ['content-type: application/json', 'x-api-key: ' . $key, 'anthropic-version: 2023-06-01'],
    ]);
    $res = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) {
        throw new RuntimeException('Claude non raggiungibile: ' . $err);
    }
    $j = json_decode((string) $res, true);
    if ($code !== 200) {
        throw new RuntimeException('Claude ha risposto con un errore (' . $code . '): ' . ($j['error']['message'] ?? 'sconosciuto'));
    }
    $out = '';
    foreach ($j['content'] ?? [] as $b) {
        if (($b['type'] ?? '') === 'text') {
            $out .= $b['text'];
        }
    }
    return $out;
}

/** Dati del foglio più recente (termini di ricerca se c'è, altrimenti parole chiave). */
function an_fonte(): ?array
{
    $pdo = db();
    foreach (['termini', 'parole'] as $t) {
        $imp = $pdo->query("SELECT * FROM ads_import WHERE tipo='$t' ORDER BY a DESC, id DESC LIMIT 1")->fetch();
        if ($imp) {
            $q = $pdo->prepare('SELECT termine, MAX(corrispondenza) corrispondenza, MAX(campagna) campagna, MAX(area) area, SUM(impressioni) impressioni, SUM(clic) clic, SUM(costo) costo, SUM(conversioni) conversioni
                FROM ads_righe WHERE import_id=? GROUP BY termine ORDER BY SUM(costo) DESC');
            $q->execute([$imp['id']]);
            return ['import' => $imp, 'righe' => $q->fetchAll()];
        }
    }
    return null;
}

/** Contatti e clienti veri per parola cercata, dal gestionale (solo conteggi). */
function an_esiti(string $da, string $a): array
{
    $q = db()->prepare("SELECT LOWER(termine) t, COUNT(*) tot, SUM(stato IN ('appuntamento','cliente')) app, SUM(stato='cliente') cli FROM clienti
        WHERE termine IS NOT NULL AND termine <> '' AND substr(creato,1,10) BETWEEN ? AND ? GROUP BY LOWER(termine)");
    $q->execute([$da, $a]);
    $o = [];
    foreach ($q as $r) {
        $o[$r['t']] = ['tot' => (int) $r['tot'], 'app' => (int) $r['app'], 'cli' => (int) $r['cli']];
    }
    return $o;
}

/** Analisi automatica a regole: funziona sempre, anche senza Claude. */
function an_regole(array $righe, array $esiti): array
{
    require_once __DIR__ . '/parole-iniziali.php';
    $esc = [];
    foreach (g_parole_escluse() as $g => $l) {
        foreach ($l as $p) {
            $esc[$p] = $g;
        }
    }
    $clic = array_sum(array_column($righe, 'clic'));
    $costo = array_sum(array_column($righe, 'costo'));
    $cpc = $clic ? $costo / $clic : 3.0;
    $soglia = max(10, $cpc * 5);
    $ok = $no = $nuove = [];
    $presenti = [];
    foreach ($righe as $r) {
        $t = mb_strtolower((string) $r['termine']);
        $presenti[$t] = true;
        $es = $esiti[$t] ?? null;
        $conv = (float) $r['conversioni'] + ($es['tot'] ?? 0);
        foreach ($esc as $p => $g) {
            if (preg_match('/(^|\s)' . preg_quote($p, '/') . '(\s|$)/u', $t)) {
                $no[] = ['parola' => $p, 'corrispondenza' => 'frase', 'motivo' => 'Contiene "' . $p . '" (' . mb_strtolower($g) . '): chi cerca così non cerca un avvocato a Roma. Ha speso ' . euro((float) $r['costo']) . '.', 'origine' => $r['termine']];
                continue 2;
            }
        }
        if ($conv > 0) {
            $ok[] = ['parola' => $r['termine'], 'motivo' => num($conv, 0) . ($conv == 1 ? ' conversione' : ' conversioni') . ($es ? ' (' . $es['tot'] . ($es['tot'] == 1 ? ' contatto' : ' contatti') . ' nel gestionale, ' . $es['cli'] . ($es['cli'] == 1 ? ' cliente)' : ' clienti)') : '') . ' con ' . euro((float) $r['costo']) . ' di spesa: costo per contatto ' . euro($r['costo'] / $conv, 0) . '.', 'spesa' => (float) $r['costo']];
        } elseif ((float) $r['costo'] >= $soglia) {
            $no[] = ['parola' => $r['termine'], 'corrispondenza' => 'esatta', 'motivo' => 'Ha speso ' . euro((float) $r['costo']) . ' con ' . (int) $r['clic'] . ' clic e nessun contatto: oltre 5 volte il costo medio di un clic (' . euro($cpc) . ').', 'origine' => $r['termine']];
        }
    }
    usort($ok, fn($x, $y) => $y['spesa'] <=> $x['spesa']);
    $nn = db()->query("SELECT parola, area, tipo FROM parole WHERE stato='attiva' AND priorita='A' ORDER BY CASE tipo WHEN 'Urgente' THEN 0 WHEN 'Scelta avvocato' THEN 1 ELSE 2 END")->fetchAll();
    foreach ($nn as $p) {
        if (!isset($presenti[mb_strtolower($p['parola'])]) && count($nuove) < 12) {
            $nuove[] = ['parola' => $p['parola'], 'corrispondenza' => 'frase', 'motivo' => 'Priorità A nella mappa (' . $p['area'] . ', ' . mb_strtolower($p['tipo']) . ') e non ancora presente nelle campagne.'];
        }
    }
    $nUnici = [];
    foreach ($no as $x) {
        $nUnici[mb_strtolower($x['parola'])] = $x;
    }
    return [
        'sintesi' => 'Analisi automatica su ' . count($righe) . ' righe: ' . count($ok) . ' parole portano contatti, ' . count($nUnici) . ' da escludere, ' . count($nuove) . ' da provare. Costo medio per clic ' . euro($cpc) . '.',
        'funzionano' => array_slice($ok, 0, 20),
        'scartare' => array_values(array_slice($nUnici, 0, 30)),
        'nuove' => $nuove,
    ];
}

/** Analisi con Claude. */
function an_claude(array $fonte, array $esiti, array $regole): array
{
    require_once __DIR__ . '/parole-iniziali.php';
    $imp = $fonte['import'];
    $righe = array_slice($fonte['righe'], 0, 250);
    $tab = "termine\tcorrispondenza\tcampagna\tarea\timpressioni\tclic\tcosto_eur\tconversioni_google\tcontatti_gestionale\tclienti_gestionale\n";
    foreach ($righe as $r) {
        $es = $esiti[mb_strtolower((string) $r['termine'])] ?? ['tot' => 0, 'cli' => 0];
        $tab .= implode("\t", [$r['termine'], $r['corrispondenza'], $r['campagna'], $r['area'], (int) $r['impressioni'], (int) $r['clic'], number_format((float) $r['costo'], 2, '.', ''), (float) $r['conversioni'], $es['tot'], $es['cli']]) . "\n";
    }
    $mappa = '';
    foreach (db()->query("SELECT parola, area, priorita, tipo FROM parole WHERE stato='attiva' ORDER BY area, priorita")->fetchAll() as $p) {
        $mappa .= "- {$p['parola']} ({$p['area']}, priorità {$p['priorita']}, {$p['tipo']})\n";
    }
    $esc = [];
    foreach (g_parole_escluse() as $g => $l) {
        $esc[] = $g . ': ' . implode(', ', $l);
    }
    $sistema = 'Sei un esperto di Google Ads per studi legali italiani. Lavori per ASOR – Avvocati Solidali Riuniti, studio legale a Roma '
        . '(aree: incidenti stradali, malasanità, lavoro, famiglia, cittadinanza, immigrazione, debiti/sovraindebitamento, recupero crediti, diritto civile). '
        . 'La malasanità come associazione è seguita da un altro sito (CEDIM): per ASOR va bene solo "avvocato malasanità roma" e simili. '
        . 'Obiettivo: più telefonate utili allo Studio con un budget limitato (circa 500 euro al mese). '
        . 'Rispetta il codice deontologico forense: niente parole come "gratis", "il migliore", promesse di risultato. '
        . 'Rispondi SOLO con un oggetto JSON valido, senza testo prima o dopo.';
    $msg = "Dati Google Ads dal {$imp['da']} al {$imp['a']} (foglio: " . (ADS_TIPI[$imp['tipo']] ?? $imp['tipo']) . ").\n"
        . "Le colonne contatti_gestionale e clienti_gestionale sono i contatti veri arrivati dal sito con quella parola e quanti sono diventati clienti: contano più delle conversioni di Google.\n\n"
        . $tab . "\nMappa delle parole scelte per lo Studio:\n" . $mappa
        . "\nParole già da escludere:\n" . implode("\n", $esc)
        . "\n\nRestituisci questo JSON:\n"
        . '{"sintesi":"3-4 frasi in italiano semplice per l\'avvocato: cosa funziona, dove si sprecano soldi, cosa fare questa settimana",'
        . '"funzionano":[{"parola":"...","motivo":"..."}],'
        . '"scartare":[{"parola":"parola o pezzo di frase da escludere","corrispondenza":"frase|esatta|generica","motivo":"..."}],'
        . '"nuove":[{"parola":"...","corrispondenza":"frase|esatta","area":"...","motivo":"..."}],'
        . '"budget":[{"area":"...","consiglio":"aumentare|ridurre|mantenere","motivo":"..."}]}'
        . "\nMassimo 15 voci per elenco. Motivi brevi, con i numeri. Le parole da escludere devono essere corte (1-3 parole) per bloccare più ricerche inutili insieme.";
    $txt = claude_chiedi($sistema, $msg);
    $i = strpos($txt, '{');
    $j = strrpos($txt, '}');
    $data = ($i !== false && $j !== false) ? json_decode(substr($txt, $i, $j - $i + 1), true) : null;
    if (!is_array($data) || !isset($data['scartare'])) {
        throw new RuntimeException('Risposta di Claude non leggibile. Riprova tra poco.');
    }
    return $data;
}

/** Testo da incollare in Google Ads. */
function an_formato(string $parola, string $corr): string
{
    $p = trim(str_replace(['"', '[', ']'], '', $parola));
    return match ($corr) {
        'esatta' => '[' . $p . ']',
        'generica' => $p,
        default => '"' . $p . '"',
    };
}
