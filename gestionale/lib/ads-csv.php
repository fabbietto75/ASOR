<?php
declare(strict_types=1);
/* Lettura dei fogli scaricati da Google Ads (CSV o "CSV per Excel"), in italiano o in inglese. */

const ADS_COL = [
    'termine' => ['termine di ricerca', 'search term', 'termini di ricerca'],
    'parola' => ['parola chiave', 'keyword', 'parola chiave per la rete di ricerca', 'search keyword'],
    'corr' => ['tipo di corrispondenza', 'match type', 'corrispondenza', 'tipo di corrispondenza della parola chiave', 'search keyword match type'],
    'campagna' => ['campagna', 'campaign'],
    'gruppo' => ['gruppo di annunci', 'ad group'],
    'impr' => ['impr.', 'impressioni', 'impressions', 'impr'],
    'clic' => ['clic', 'clicks', 'interazioni', 'interactions'],
    'costo' => ['costo', 'cost'],
    'conv' => ['conversioni', 'conversions', 'conv.', 'tutte le conv.', 'all conv.'],
    'stato' => ['stato', 'status', 'stato della parola chiave', 'keyword status'],
    // dettagli chiamate
    'inizio' => ['ora di inizio', 'start time', 'ora inizio'],
    'durata' => ['durata (secondi)', 'duration (seconds)', 'durata'],
    'stato_ch' => ['stato della chiamata', 'call status'],
    'prefisso' => ['prefisso del chiamante', 'caller area code', 'prefisso'],
    'numero' => ['numero di telefono del chiamante', 'caller phone number', 'numero del chiamante', 'numero chiamante'],
];

function ads_num(string $v): float
{
    $v = trim(str_replace(["\xc2\xa0", '€', 'EUR', ' ', '%'], '', $v));
    if ($v === '' || $v === '--' || $v === '-') {
        return 0.0;
    }
    $c = strrpos($v, ',');
    $p = strrpos($v, '.');
    if ($c !== false && ($p === false || $c > $p)) {
        $v = str_replace('.', '', $v);
        $v = str_replace(',', '.', $v);
    } else {
        $v = str_replace(',', '', $v);
    }
    return (float) $v;
}

function ads_testo(string $raw): string
{
    if (strncmp($raw, "\xFF\xFE", 2) === 0) {
        return mb_convert_encoding(substr($raw, 2), 'UTF-8', 'UTF-16LE');
    }
    if (strncmp($raw, "\xFE\xFF", 2) === 0) {
        return mb_convert_encoding(substr($raw, 2), 'UTF-8', 'UTF-16BE');
    }
    if (strncmp($raw, "\xEF\xBB\xBF", 3) === 0) {
        $raw = substr($raw, 3);
    }
    return mb_check_encoding($raw, 'UTF-8') ? $raw : mb_convert_encoding($raw, 'UTF-8', 'Windows-1252');
}

/** Periodo dalla seconda riga del foglio, es. "1 novembre 2026 - 30 novembre 2026" o "November 1, 2026 - November 30, 2026". */
function ads_periodo(string $riga): array
{
    $mesi = ['gennaio' => 1, 'febbraio' => 2, 'marzo' => 3, 'aprile' => 4, 'maggio' => 5, 'giugno' => 6, 'luglio' => 7, 'agosto' => 8, 'settembre' => 9, 'ottobre' => 10, 'novembre' => 11, 'dicembre' => 12,
        'gen' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'mag' => 5, 'giu' => 6, 'lug' => 7, 'ago' => 8, 'set' => 9, 'ott' => 10, 'nov' => 11, 'dic' => 12,
        'january' => 1, 'february' => 2, 'march' => 3, 'april' => 4, 'may' => 5, 'june' => 6, 'july' => 7, 'august' => 8, 'september' => 9, 'october' => 10, 'november' => 11, 'december' => 12];
    $r = mb_strtolower($riga);
    $date = [];
    if (preg_match_all('/(\d{1,2})\s+([a-zà]+)\.?\s+(\d{4})/u', $r, $m, PREG_SET_ORDER)) {
        foreach ($m as $x) {
            if (isset($mesi[$x[2]])) {
                $date[] = sprintf('%04d-%02d-%02d', $x[3], $mesi[$x[2]], $x[1]);
            }
        }
    }
    if (count($date) < 2 && preg_match_all('/([a-z]+)\s+(\d{1,2}),\s*(\d{4})/', $r, $m, PREG_SET_ORDER)) {
        foreach ($m as $x) {
            if (isset($mesi[$x[1]])) {
                $date[] = sprintf('%04d-%02d-%02d', $x[3], $mesi[$x[1]], $x[2]);
            }
        }
    }
    if (count($date) < 2 && preg_match_all('#(\d{1,2})/(\d{1,2})/(\d{4})#', $r, $m, PREG_SET_ORDER)) {
        foreach ($m as $x) {
            $date[] = sprintf('%04d-%02d-%02d', $x[3], $x[2], $x[1]);
        }
    }
    if (count($date) < 2 && preg_match_all('/(\d{4})-(\d{2})-(\d{2})/', $r, $m, PREG_SET_ORDER)) {
        foreach ($m as $x) {
            $date[] = $x[0];
        }
    }
    return count($date) >= 2 ? [$date[0], $date[1]] : ['', ''];
}

/**
 * Legge il foglio. Ritorna ['tipo' => parole|termini|campagne|chiamate, 'da', 'a', 'righe' => [...]]
 * oppure lancia un'eccezione con un messaggio comprensibile.
 */
function ads_leggi(string $raw): array
{
    $txt = ads_testo($raw);
    $linee = preg_split('/\r\n|\r|\n/', $txt);
    $hdrIdx = -1;
    $sep = ',';
    $map = [];
    foreach (array_slice($linee, 0, 12, true) as $i => $l) {
        foreach (["\t", ';', ','] as $s) {
            $cells = array_map(fn($c) => mb_strtolower(trim($c, " \"\t")), str_getcsv($l, $s, '"', ''));
            $m = [];
            foreach ($cells as $ci => $c) {
                foreach (ADS_COL as $k => $nomi) {
                    if (in_array($c, $nomi, true) && !isset($m[$k])) {
                        $m[$k] = $ci;
                    }
                }
            }
            if (count($m) >= 3 && (isset($m['clic']) || isset($m['inizio']))) {
                $hdrIdx = $i;
                $sep = $s;
                $map = $m;
                break 2;
            }
        }
    }
    if ($hdrIdx < 0) {
        throw new RuntimeException('Non trovo le colonne di Google Ads (es. "Parola chiave", "Clic", "Costo"). Scarica il rapporto in formato CSV dalla pagina Parole chiave, Termini di ricerca, Campagne o Chiamate.');
    }
    [$da, $a] = ['', ''];
    for ($i = 0; $i < $hdrIdx; $i++) {
        [$x, $y] = ads_periodo($linee[$i]);
        if ($x) {
            [$da, $a] = [$x, $y];
        }
    }
    $tipo = isset($map['inizio']) ? 'chiamate' : (isset($map['termine']) ? 'termini' : (isset($map['parola']) ? 'parole' : 'campagne'));
    $righe = [];
    $get = fn($cells, $k) => isset($map[$k]) ? trim((string) ($cells[$map[$k]] ?? '')) : '';
    for ($i = $hdrIdx + 1; $i < count($linee); $i++) {
        if (trim($linee[$i]) === '') {
            continue;
        }
        $c = str_getcsv($linee[$i], $sep, '"', '');
        $prima = mb_strtolower(trim((string) ($c[0] ?? '')));
        if (str_starts_with($prima, 'total') || str_starts_with($prima, 'totale')) {
            continue;
        }
        if ($tipo === 'chiamate') {
            $righe[] = ['inizio' => $get($c, 'inizio'), 'durata' => (int) ads_num($get($c, 'durata')), 'stato' => $get($c, 'stato_ch') ?: $get($c, 'stato'),
                'campagna' => $get($c, 'campagna'), 'gruppo' => $get($c, 'gruppo'), 'prefisso' => $get($c, 'prefisso'), 'numero' => $get($c, 'numero')];
            continue;
        }
        $term = $tipo === 'termini' ? $get($c, 'termine') : ($tipo === 'parole' ? $get($c, 'parola') : $get($c, 'campagna'));
        if ($term === '' || $term === '--') {
            continue;
        }
        $righe[] = [
            'termine' => trim($term, '"[]+ '), 'corr' => $get($c, 'corr'), 'campagna' => $get($c, 'campagna'), 'gruppo' => $get($c, 'gruppo'),
            'impr' => (int) ads_num($get($c, 'impr')), 'clic' => (int) ads_num($get($c, 'clic')), 'costo' => ads_num($get($c, 'costo')),
            'conv' => ads_num($get($c, 'conv')), 'stato' => $get($c, 'stato'),
        ];
    }
    if (!$righe) {
        throw new RuntimeException('Il foglio non contiene righe da importare.');
    }
    return ['tipo' => $tipo, 'da' => $da, 'a' => $a, 'righe' => $righe];
}

/** Data/ora della chiamata in formato Y-m-d H:i:s. */
function ads_dataora(string $v): string
{
    $v = trim($v);
    foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'Y-m-d H:i:s', 'Y-m-d H:i', 'd/m/y H:i', 'M j, Y g:i:s A', 'M j, Y g:i A'] as $f) {
        $d = DateTime::createFromFormat($f, $v);
        if ($d) {
            return $d->format('Y-m-d H:i:s');
        }
    }
    $t = strtotime($v);
    return $t ? date('Y-m-d H:i:s', $t) : $v;
}

const ADS_TIPI = ['parole' => 'Parole chiave', 'termini' => 'Termini di ricerca', 'campagne' => 'Campagne', 'chiamate' => 'Dettagli chiamate'];
