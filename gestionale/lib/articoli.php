<?php
declare(strict_types=1);
/* Articoli e pagine per il traffico gratuito: proposte di argomenti e bozze scritte da Claude.
   Tutto resta in bozza finché lo Studio non approva; la pubblicazione è un passo a parte. */

require_once __DIR__ . '/claude.php';
require_once __DIR__ . '/pubblica.php';
require_once __DIR__ . '/parole-iniziali.php';

const ART_STATI = ['proposta' => 'Proposta', 'bozza' => 'Bozza da rivedere', 'approvato' => 'Approvato', 'pubblicato' => 'Pubblicato', 'scartato' => 'Scartato'];

/** Le parole più decisive: quelle che hanno portato contatti e clienti veri, poi conversioni e clic. */
function art_parole_decisive(int $max = 40): array
{
    $pdo = db();
    $out = [];
    $fonte = an_fonte();
    $esiti = [];
    if ($fonte) {
        $esiti = an_esiti(date('Y-m-d', strtotime('-120 days')), date('Y-m-d'));
        foreach ($fonte['righe'] as $r) {
            $t = mb_strtolower((string) $r['termine']);
            $es = $esiti[$t] ?? ['tot' => 0, 'cli' => 0];
            $punti = $es['cli'] * 50 + $es['tot'] * 10 + (float) $r['conversioni'] * 8 + (int) $r['clic'] * 0.5;
            $out[$t] = ['parola' => $r['termine'], 'area' => $r['area'], 'clic' => (int) $r['clic'], 'conv' => (float) $r['conversioni'], 'contatti' => $es['tot'], 'clienti' => $es['cli'], 'punti' => $punti, 'origine' => 'Google Ads'];
        }
    }
    foreach ($pdo->query("SELECT parola, area, tipo, note FROM parole WHERE stato IN ('attiva','da_inserire') AND priorita='A'")->fetchAll() as $p) {
        $t = mb_strtolower($p['parola']);
        if (!isset($out[$t])) {
            $out[$t] = ['parola' => $p['parola'], 'area' => $p['area'], 'clic' => 0, 'conv' => 0, 'contatti' => 0, 'clienti' => 0, 'punti' => $p['tipo'] === 'Novità di legge' ? 4 : 2, 'origine' => 'Mappa (' . $p['tipo'] . ')', 'note' => $p['note']];
        }
    }
    uasort($out, fn($a, $b) => $b['punti'] <=> $a['punti']);
    return array_slice(array_values($out), 0, $max);
}

/** Proposte senza Claude: dalla mappa ("Nuova pagina") e dalle parole che portano contatti. */
function art_proposte_regole(): array
{
    $gia = array_map('mb_strtolower', db()->query("SELECT parola FROM articoli WHERE stato <> 'scartato'")->fetchAll(PDO::FETCH_COLUMN));
    $prop = [];
    $gc = g_is_mysql() ? "GROUP_CONCAT(parola SEPARATOR ', ')" : "GROUP_CONCAT(parola, ', ')";
    foreach (db()->query("SELECT note, area, $gc p FROM parole WHERE note LIKE '%Nuova pagina:%' GROUP BY note, area")->fetchAll() as $r) {
        $titolo = trim(preg_replace('/^.*Nuova pagina:\s*/', '', (string) $r['note']));
        $parole = explode(', ', (string) $r['p']);
        if (in_array(mb_strtolower($parole[0]), $gia, true)) {
            continue;
        }
        $prop[] = ['titolo' => ucfirst($titolo), 'parola' => $parole[0], 'parole' => implode(', ', array_slice($parole, 1)), 'area' => $r['area'], 'tipo' => 'articolo',
            'motivo' => 'Nella mappa delle parole è segnata come pagina da creare: ' . count($parole) . ' ricerche collegate.'];
    }
    foreach (art_parole_decisive(15) as $p) {
        if ($p['contatti'] > 0 && !in_array(mb_strtolower($p['parola']), $gia, true)) {
            $prop[] = ['titolo' => ucfirst($p['parola']) . ': cosa fare e come muoversi', 'parola' => $p['parola'], 'parole' => '', 'area' => $p['area'], 'tipo' => 'articolo',
                'motivo' => 'Ha portato ' . $p['contatti'] . ' contatti dagli annunci: una guida gratuita su Google porterebbe contatti senza costo per clic.'];
        }
    }
    return array_slice($prop, 0, 8);
}

function art_sistema(): string
{
    $c = g_config();
    return 'Scrivi per il sito di ' . $c['profilo'] . ' '
        . 'Pubblico: persone comuni che cercano aiuto su Google, spesso preoccupate. Italiano chiaro e corretto, frasi brevi, tono serio e rassicurante. '
        . 'Regole obbligatorie (codice deontologico forense, art. 35 e 37): nessuna promessa di risultato o di importi, niente "gratis" o "gratuito" (tranne "gratuito patrocinio"), niente superlativi ("il migliore", "il numero 1"), nessun confronto con altri studi, nessuna testimonianza o caso inventato, nessun dato statistico inventato. '
        . 'Per leggi, sentenze, termini e scadenze usa solo riferimenti di cui sei sicuro; se non sei certo di un riferimento scrivi [DA VERIFICARE] accanto, così lo Studio lo controlla prima di pubblicare. '
        . 'Rispondi SOLO con un oggetto JSON valido, senza testo prima o dopo.';
}

function art_proposte_claude(): array
{
    $par = '';
    foreach (art_parole_decisive(40) as $p) {
        $par .= "- {$p['parola']} | area {$p['area']} | clic {$p['clic']} | conversioni {$p['conv']} | contatti veri {$p['contatti']} | clienti {$p['clienti']} | {$p['origine']}\n";
    }
    $gia = '';
    foreach (db()->query("SELECT titolo, parola FROM articoli WHERE stato <> 'scartato'")->fetchAll() as $r) {
        $gia .= "- {$r['titolo']} ({$r['parola']})\n";
    }
    $msg = "Parole più decisive per lo Studio (dalle campagne e dalla mappa delle parole):\n" . $par
        . "\nPagine già presenti sul sito:\n" . implode("\n", pub_pagine_sito(100))
        . "\n\nArticoli già proposti o scritti nel gestionale:\n" . ($gia ?: "- nessuno\n")
        . "\nProponi 6 nuovi articoli o pagine per salire nei risultati gratuiti di Google con queste parole. Evita doppioni delle pagine esistenti. "
        . "Preferisci le parole che portano contatti veri e le novità di legge. Restituisci:\n"
        . '{"proposte":[{"titolo":"titolo SEO sotto i 65 caratteri","parola":"parola chiave principale","parole":"3-6 parole secondarie separate da virgola","area":"una delle aree del sito","tipo":"articolo|pagina","motivo":"perché questo articolo porterebbe visite e chiamate, con i numeri"}]}';
    $txt = claude_chiedi(art_sistema(), $msg, 3000);
    $j = art_json($txt);
    if (!isset($j['proposte']) || !is_array($j['proposte'])) {
        throw new RuntimeException('Risposta di Claude non leggibile. Riprova tra poco.');
    }
    return $j['proposte'];
}

function art_scrivi_claude(array $a): array
{
    $c = g_config();
    $tel = g_get('tel_fisso', (string) $c['tel_fisso']);
    $pagine = implode("\n", pub_pagine_sito(80));
    $msg = "Scrivi un " . ($a['tipo'] === 'pagina' ? 'testo per una pagina di servizio' : 'articolo di guida') . " per il sito " . $c['dominio'] . ".\n"
        . "Titolo indicativo: {$a['titolo']}\nParola chiave principale: {$a['parola']}\nParole secondarie: {$a['parole']}\nArea: {$a['area']}\n"
        . "Telefono dello Studio: $tel. Indirizzo: " . $c['indirizzo'] . ".\n"
        . "Pagine del sito da collegare dove utile (link interni relativi, 2-4 link):\n$pagine\n\n"
        . "Requisiti: 900-1300 parole; la parola principale nel titolo, nel primo paragrafo e in almeno un sottotitolo, senza ripeterla in modo innaturale; "
        . "struttura con <h2> e <h3>, paragrafi <p>, elenchi <ul>/<ol>, <strong> per i punti chiave; una sezione pratica (cosa fare, documenti, tempi); "
        . "chiusura con invito sobrio a contattare lo Studio per un primo colloquio, con il numero di telefono come link tel:. Nessuna immagine, nessuno stile.\n"
        . "Restituisci:\n"
        . '{"titolo":"H1 della pagina","meta_title":"titolo per Google sotto i 60 caratteri","meta_desc":"descrizione per Google tra 140 e 155 caratteri","masthead":"etichetta breve della sezione","slug":"indirizzo-breve-con-trattini","corpo":"HTML dell\'articolo","faq":[{"domanda":"...","risposta":"..."}],"da_verificare":["riferimenti normativi o dati da controllare"]}';
    $txt = claude_chiedi(art_sistema(), $msg, 8000);
    $j = art_json($txt);
    if (empty($j['corpo']) || empty($j['titolo'])) {
        throw new RuntimeException('Bozza di Claude non leggibile. Riprova tra poco.');
    }
    return $j;
}

function art_json(string $txt): array
{
    $i = strpos($txt, '{');
    $j = strrpos($txt, '}');
    $d = ($i !== false && $j !== false) ? json_decode(substr($txt, $i, $j - $i + 1), true) : null;
    return is_array($d) ? $d : [];
}

/** Parole contate nel testo, per il controllo prima della pubblicazione. */
function art_controlli(array $a): array
{
    $testo = mb_strtolower(strip_tags((string) $a['corpo']));
    $parole = str_word_count(strip_tags((string) $a['corpo']), 0, 'àèéìòùÀÈÉÌÒÙ\'');
    $chk = [];
    $kw = mb_strtolower(trim((string) $a['parola']));
    $chk[] = [$parole >= 700, 'Lunghezza: ' . $parole . ' parole (consigliate almeno 700)'];
    $chk[] = [$kw !== '' && mb_strpos(mb_strtolower((string) $a['titolo']), $kw) !== false, 'Parola principale nel titolo'];
    $chk[] = [$kw !== '' && mb_substr_count($testo, $kw) >= 2, 'Parola principale nel testo (' . ($kw !== '' ? mb_substr_count($testo, $kw) : 0) . ' volte)'];
    $md = mb_strlen((string) $a['meta_desc']);
    $chk[] = [$md >= 110 && $md <= 160, 'Descrizione per Google: ' . $md . ' caratteri (ideale 140-155)'];
    $chk[] = [mb_strlen((string) $a['meta_title']) <= 65 && $a['meta_title'] !== '', 'Titolo per Google: ' . mb_strlen((string) $a['meta_title']) . ' caratteri (massimo 60-65)'];
    $chk[] = [substr_count((string) $a['corpo'], '<h2') >= 2, 'Sottotitoli H2: ' . substr_count((string) $a['corpo'], '<h2')];
    $chk[] = [str_contains((string) $a['corpo'], 'href="/'), 'Link interni ad altre pagine del sito'];
    $vietate = [];
    foreach (['gratis', 'gratuit', 'il migliore', 'i migliori', 'numero 1', 'garantit', 'sicuro risarcimento', '100%'] as $v) {
        if (mb_strpos(str_replace('gratuito patrocinio', '', $testo), $v) !== false) {
            $vietate[] = $v;
        }
    }
    $chk[] = [!$vietate, $vietate ? 'Parole da togliere (deontologia): ' . implode(', ', $vietate) : 'Nessuna parola vietata dalla deontologia'];
    $dv = substr_count((string) $a['corpo'], 'DA VERIFICARE');
    $chk[] = [$dv === 0, $dv ? $dv . ' punti segnati [DA VERIFICARE]: controllali e togli il segno' : 'Nessun punto da verificare segnato'];
    return $chk;
}
