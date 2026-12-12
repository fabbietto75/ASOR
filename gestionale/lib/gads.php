<?php
declare(strict_types=1);
/* ============================================================
   Collegamento automatico con Google Ads (API ufficiale, REST)
   - Autorizzazione OAuth con l'account Google dello Studio
   - Lettura: termini di ricerca, parole chiave, campagne, gruppi, chiamate
   - Scrittura: parole escluse (campagna) e nuove parole chiave (gruppo di annunci)
   L'accesso all'API è legato al progetto Google Cloud del client OAuth.
   ============================================================ */

require_once __DIR__ . '/ads-csv.php';

const GADS_SCOPE = 'https://www.googleapis.com/auth/adwords';

function gads_cid(string $v): string
{
    return preg_replace('/\D/', '', $v);
}

function gads_conf(): array
{
    return [
        'client_id' => trim(g_get('gads_client_id')),
        'client_secret' => trim(g_get('gads_client_secret')),
        'customer_id' => gads_cid(g_get('gads_customer_id')),
        'login_customer_id' => gads_cid(g_get('gads_login_customer_id')),
        'developer_token' => trim(g_get('gads_developer_token')),
        'refresh_token' => trim(g_get('gads_refresh_token')),
        'versione' => preg_replace('/[^v0-9]/', '', g_get('gads_versione', 'v26')) ?: 'v26',
    ];
}

function gads_pronto(): bool
{
    $c = gads_conf();
    return $c['client_id'] !== '' && $c['client_secret'] !== '' && $c['customer_id'] !== '';
}

function gads_collegato(): bool
{
    return gads_pronto() && gads_conf()['refresh_token'] !== '';
}

function gads_redirect_uri(): string
{
    $host = preg_replace('/[^a-z0-9.:-]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? g_config()['dominio']));
    $schema = (str_starts_with($host, 'localhost') || str_starts_with($host, '127.')) ? 'http' : 'https';
    return $schema . '://' . $host . '/gestionale/ads-oauth.php';
}

function gads_auth_url(string $state): string
{
    $c = gads_conf();
    return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => $c['client_id'],
        'redirect_uri' => gads_redirect_uri(),
        'response_type' => 'code',
        'scope' => GADS_SCOPE,
        'access_type' => 'offline',
        'prompt' => 'consent',
        'state' => $state,
    ]);
}

function gads_http(string $metodo, string $url, ?array $json = null, array $headers = [], ?string $form = null): array
{
    $ch = curl_init($url);
    $h = $headers;
    $body = null;
    if ($json !== null) {
        $body = json_encode($json, JSON_UNESCAPED_UNICODE);
        $h[] = 'Content-Type: application/json';
    } elseif ($form !== null) {
        $body = $form;
        $h[] = 'Content-Type: application/x-www-form-urlencoded';
    }
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => $metodo,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 90,
        CURLOPT_HTTPHEADER => $h,
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }
    $res = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) {
        throw new RuntimeException('Google non raggiungibile: ' . $err);
    }
    $j = json_decode((string) $res, true);
    return [$code, is_array($j) ? $j : [], (string) $res];
}

function gads_errore(array $j, int $code): string
{
    $m = $j['error']['message'] ?? ($j['error_description'] ?? ($j['error'] ?? ''));
    $det = $j['error']['details'][0]['errors'][0]['message'] ?? '';
    $txt = trim((is_string($m) ? $m : json_encode($m)) . ($det ? ' – ' . $det : ''));
    if (str_contains($txt, 'NOT_APPROVED') || str_contains($txt, 'not approved')) {
        $txt .= ' (Il progetto Google Cloud non ha ancora l\'accesso approvato agli account reali: va richiesto nella pagina "Google Ads API" del progetto.)';
    }
    return 'Google Ads ha risposto con un errore (' . $code . '): ' . ($txt ?: 'sconosciuto');
}

/** Scambia il codice dell'autorizzazione con il refresh token e lo salva. */
function gads_scambia_codice(string $code): void
{
    $c = gads_conf();
    [$st, $j] = gads_http('POST', (getenv('G_OAUTH_URL') ?: 'https://oauth2.googleapis.com') . '/token', null, [], http_build_query([
        'code' => $code, 'client_id' => $c['client_id'], 'client_secret' => $c['client_secret'],
        'redirect_uri' => gads_redirect_uri(), 'grant_type' => 'authorization_code',
    ]));
    if ($st !== 200 || empty($j['refresh_token'])) {
        throw new RuntimeException(gads_errore($j, $st));
    }
    g_set('gads_refresh_token', (string) $j['refresh_token']);
    g_set('gads_access_token', (string) ($j['access_token'] ?? ''));
    g_set('gads_access_scade', (string) (time() + (int) ($j['expires_in'] ?? 0) - 60));
    g_set('gads_collegato_il', g_now());
}

function gads_token(): string
{
    if ((int) g_get('gads_access_scade', '0') > time() && g_get('gads_access_token') !== '') {
        return g_get('gads_access_token');
    }
    $c = gads_conf();
    [$st, $j] = gads_http('POST', (getenv('G_OAUTH_URL') ?: 'https://oauth2.googleapis.com') . '/token', null, [], http_build_query([
        'client_id' => $c['client_id'], 'client_secret' => $c['client_secret'],
        'refresh_token' => $c['refresh_token'], 'grant_type' => 'refresh_token',
    ]));
    if ($st !== 200 || empty($j['access_token'])) {
        throw new RuntimeException(gads_errore($j, $st) . ' Ricollega l\'account Google.');
    }
    g_set('gads_access_token', (string) $j['access_token']);
    g_set('gads_access_scade', (string) (time() + (int) ($j['expires_in'] ?? 3600) - 60));
    return (string) $j['access_token'];
}

function gads_headers(): array
{
    $c = gads_conf();
    $h = ['Authorization: Bearer ' . gads_token()];
    if ($c['developer_token'] !== '') {
        $h[] = 'developer-token: ' . $c['developer_token'];
    }
    if ($c['login_customer_id'] !== '') {
        $h[] = 'login-customer-id: ' . $c['login_customer_id'];
    }
    return $h;
}

function gads_base(): string
{
    $c = gads_conf();
    $host = getenv('G_GADS_URL') ?: 'https://googleads.googleapis.com'; // G_GADS_URL solo per le prove in locale
    return $host . '/' . $c['versione'] . '/customers/' . $c['customer_id'];
}

/** Interrogazione GAQL con tutte le pagine dei risultati. */
function gads_search(string $query): array
{
    $out = [];
    $token = null;
    for ($i = 0; $i < 20; $i++) {
        $body = ['query' => $query];
        if ($token) {
            $body['pageToken'] = $token;
        }
        [$st, $j] = gads_http('POST', gads_base() . '/googleAds:search', $body, gads_headers());
        if ($st !== 200) {
            throw new RuntimeException(gads_errore($j, $st));
        }
        foreach ($j['results'] ?? [] as $r) {
            $out[] = $r;
        }
        $token = $j['nextPageToken'] ?? null;
        if (!$token) {
            break;
        }
    }
    return $out;
}

function gads_mutate(string $servizio, array $operazioni): array
{
    [$st, $j] = gads_http('POST', gads_base() . '/' . $servizio . ':mutate', ['operations' => $operazioni, 'partialFailure' => true], gads_headers());
    if ($st !== 200) {
        throw new RuntimeException(gads_errore($j, $st));
    }
    return $j;
}

const GADS_CORR = ['EXACT' => 'esatta', 'PHRASE' => 'frase', 'BROAD' => 'generica', 'NEAR_EXACT' => 'esatta (varianti)', 'NEAR_PHRASE' => 'frase (varianti)'];

function gads_corr_api(string $c): string
{
    return ['esatta' => 'EXACT', 'generica' => 'BROAD'][$c] ?? 'PHRASE';
}

/* ---------------- Struttura dell'account ---------------- */

function gads_aggiorna_struttura(): array
{
    $camp = gads_search("SELECT campaign.id, campaign.name, campaign.status FROM campaign WHERE campaign.status != 'REMOVED' ORDER BY campaign.name");
    $grp = gads_search("SELECT ad_group.id, ad_group.name, ad_group.status, campaign.id FROM ad_group WHERE ad_group.status != 'REMOVED' AND campaign.status != 'REMOVED'");
    $s = ['campagne' => [], 'gruppi' => [], 'ts' => g_now()];
    foreach ($camp as $r) {
        $s['campagne'][] = ['id' => (string) $r['campaign']['id'], 'nome' => (string) $r['campaign']['name'], 'stato' => (string) $r['campaign']['status']];
    }
    foreach ($grp as $r) {
        $s['gruppi'][] = ['id' => (string) $r['adGroup']['id'], 'nome' => (string) $r['adGroup']['name'], 'campagna' => (string) $r['campaign']['id'], 'stato' => (string) $r['adGroup']['status']];
    }
    g_set('gads_struttura', json_encode($s, JSON_UNESCAPED_UNICODE));
    if (g_get('gads_campagne') === '') {
        // prima volta: tutte le campagne attive appartengono a questo sito, si possono cambiare in "Collegamento Ads"
        g_set('gads_campagne', implode(',', array_column(array_filter($s['campagne'], fn($c) => $c['stato'] === 'ENABLED'), 'id')));
    }
    return $s;
}

function gads_struttura(): array
{
    $s = json_decode(g_get('gads_struttura'), true);
    return is_array($s) ? $s : ['campagne' => [], 'gruppi' => []];
}

/** Id delle campagne che appartengono a questo sito (ASOR e CEDIM possono stare nello stesso account). */
function gads_campagne_sito(): array
{
    return array_values(array_filter(explode(',', g_get('gads_campagne')), fn($x) => ctype_digit($x)));
}

function gads_gruppi_sito(): array
{
    $ids = gads_campagne_sito();
    return array_values(array_filter(gads_struttura()['gruppi'], fn($g) => in_array($g['campagna'], $ids, true) && $g['stato'] !== 'REMOVED'));
}

/** Gruppo di annunci più adatto a una parola: quello il cui nome somiglia all'area. */
function gads_gruppo_per(string $parola, string $area = ''): string
{
    $gruppi = gads_gruppi_sito();
    $area = $area ?: g_area($parola);
    foreach ($gruppi as $g) {
        if ($area !== 'Generale' && g_area($g['nome']) === $area) {
            return $g['id'];
        }
    }
    foreach ($gruppi as $g) {
        if (mb_stripos($g['nome'], mb_substr($area, 0, 5)) !== false) {
            return $g['id'];
        }
    }
    return '';
}

/* ---------------- Lettura notturna ---------------- */

function gads_filtro_campagne(): string
{
    $ids = gads_campagne_sito();
    return $ids ? ' AND campaign.id IN (' . implode(',', $ids) . ')' : '';
}

/** Scarica i dati del mese in corso e di quello precedente e li salva come se fossero fogli caricati. */
function gads_sincronizza(): string
{
    $pdo = db();
    gads_aggiorna_struttura();
    $f = gads_filtro_campagne();
    $periodi = [
        [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('last day of last month'))],
        [date('Y-m-01'), date('Y-m-d')],
    ];
    $tot = 0;
    foreach ($periodi as [$da, $a]) {
        $per = " WHERE segments.date BETWEEN '$da' AND '$a'";
        $dati = [
            'termini' => gads_search("SELECT search_term_view.search_term, segments.search_term_match_type, campaign.name, ad_group.name, metrics.impressions, metrics.clicks, metrics.cost_micros, metrics.conversions FROM search_term_view$per$f"),
            'parole' => gads_search("SELECT ad_group_criterion.keyword.text, ad_group_criterion.keyword.match_type, ad_group_criterion.status, campaign.name, ad_group.name, metrics.impressions, metrics.clicks, metrics.cost_micros, metrics.conversions FROM keyword_view$per$f"),
        ];
        foreach ($dati as $tipo => $righe) {
            $pdo->beginTransaction();
            $old = $pdo->prepare("SELECT id FROM ads_import WHERE tipo=? AND da=? AND file LIKE 'API%'");
            $old->execute([$tipo, $da]);
            foreach ($old->fetchAll(PDO::FETCH_COLUMN) as $oid) {
                $pdo->prepare('DELETE FROM ads_righe WHERE import_id=?')->execute([$oid]);
                $pdo->prepare('DELETE FROM ads_import WHERE id=?')->execute([$oid]);
            }
            $pdo->prepare('INSERT INTO ads_import (ts, tipo, file, da, a, righe) VALUES (?,?,?,?,?,?)')
                ->execute([g_now(), $tipo, 'API Google Ads (automatico)', $da, $a, count($righe)]);
            $iid = (int) $pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO ads_righe (import_id, tipo, termine, corrispondenza, campagna, gruppo, impressioni, clic, costo, conversioni, stato, area) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
            foreach ($righe as $r) {
                $m = $r['metrics'] ?? [];
                if ($tipo === 'termini') {
                    $t = (string) ($r['searchTermView']['searchTerm'] ?? '');
                    $corr = GADS_CORR[$r['segments']['searchTermMatchType'] ?? ''] ?? '';
                    $stato = '';
                } else {
                    $t = (string) ($r['adGroupCriterion']['keyword']['text'] ?? '');
                    $corr = GADS_CORR[$r['adGroupCriterion']['keyword']['matchType'] ?? ''] ?? '';
                    $stato = (string) ($r['adGroupCriterion']['status'] ?? '');
                }
                if ($t === '') {
                    continue;
                }
                $camp = (string) ($r['campaign']['name'] ?? '');
                $grp = (string) ($r['adGroup']['name'] ?? '');
                $ins->execute([$iid, $tipo, $t, $corr, $camp, $grp, (int) ($m['impressions'] ?? 0), (int) ($m['clicks'] ?? 0),
                    ((int) ($m['costMicros'] ?? 0)) / 1000000, (float) ($m['conversions'] ?? 0), $stato, g_area($t . ' ' . $grp . ' ' . $camp)]);
                $tot++;
            }
            $pdo->commit();
        }
    }
    // chiamate dagli annunci (ultimi 30 giorni)
    $nCh = 0;
    try {
        $dal = date('Y-m-d H:i:s', strtotime('-30 days'));
        $ch = gads_search("SELECT call_view.start_call_date_time, call_view.call_duration_seconds, call_view.call_status, call_view.caller_area_code, campaign.name FROM call_view WHERE call_view.start_call_date_time >= '$dal'$f");
        $ex = $pdo->prepare('SELECT COUNT(*) FROM chiamate WHERE inizio=? AND campagna=?');
        $ins = $pdo->prepare('INSERT INTO chiamate (import_id, inizio, durata, stato, campagna, gruppo, prefisso, numero) VALUES (0,?,?,?,?,?,?,?)');
        foreach ($ch as $r) {
            $cv = $r['callView'] ?? [];
            $ini = ads_dataora((string) ($cv['startCallDateTime'] ?? ''));
            $camp = (string) ($r['campaign']['name'] ?? '');
            $ex->execute([$ini, $camp]);
            if ((int) $ex->fetchColumn() > 0) {
                continue;
            }
            $stato = ['RECEIVED' => 'Risposta', 'MISSED' => 'Persa'][$cv['callStatus'] ?? ''] ?? (string) ($cv['callStatus'] ?? '');
            $ins->execute([$ini, (int) ($cv['callDurationSeconds'] ?? 0), $stato, $camp, '', (string) ($cv['callerAreaCode'] ?? ''), '']);
            $nCh++;
        }
    } catch (Throwable $e) {
        // le chiamate sono facoltative: senza estensioni di chiamata il rapporto è vuoto
    }
    g_set('gads_ultima_sync', g_now());
    g_set('gads_ultimo_errore', '');
    $msg = 'Sincronizzazione completata: ' . $tot . ' righe di parole e termini' . ($nCh ? ', ' . $nCh . ' chiamate nuove' : '') . '.';
    gads_log('lettura', '', $msg, true);
    return $msg;
}

/* ---------------- Scrittura in Google Ads ---------------- */

/** Aggiunge parole escluse a tutte le campagne del sito. $parole = [[testo, corrispondenza], ...] */
function gads_escludi(array $parole): array
{
    $ops = [];
    $cid = gads_conf()['customer_id'];
    foreach (gads_campagne_sito() as $camp) {
        foreach ($parole as [$testo, $corr]) {
            $ops[] = ['create' => ['campaign' => "customers/$cid/campaigns/$camp", 'negative' => true,
                'keyword' => ['text' => mb_substr(trim(str_replace(['"', '[', ']'], '', $testo)), 0, 80), 'matchType' => gads_corr_api($corr)]]];
        }
    }
    if (!$ops) {
        throw new RuntimeException('Nessuna campagna scelta per questo sito: sceglile in "Collegamento Ads".');
    }
    return gads_esito('campaignCriteria', $ops, 'esclusione', array_map(fn($p) => $p[0], $parole));
}

/** Aggiunge nuove parole chiave nei gruppi indicati. $parole = [[testo, corrispondenza, gruppo_id], ...] */
function gads_aggiungi(array $parole): array
{
    $ops = [];
    $cid = gads_conf()['customer_id'];
    $testi = [];
    foreach ($parole as [$testo, $corr, $gruppo]) {
        if (!ctype_digit((string) $gruppo)) {
            continue;
        }
        $testi[] = $testo;
        $ops[] = ['create' => ['adGroup' => "customers/$cid/adGroups/$gruppo", 'status' => 'ENABLED',
            'keyword' => ['text' => mb_substr(trim(str_replace(['"', '[', ']'], '', $testo)), 0, 80), 'matchType' => gads_corr_api($corr)]]];
    }
    if (!$ops) {
        return ['ok' => 0, 'errori' => []];
    }
    return gads_esito('adGroupCriteria', $ops, 'nuova parola', $testi);
}

function gads_esito(string $servizio, array $ops, string $tipo, array $testi): array
{
    $j = gads_mutate($servizio, $ops);
    $err = [];
    foreach ($j['partialFailureError']['details'] ?? [] as $d) {
        foreach ($d['errors'] ?? [] as $e) {
            $err[] = (string) ($e['message'] ?? 'errore');
        }
    }
    $ok = count($j['results'] ?? []) - count($err);
    foreach ($testi as $t) {
        gads_log($tipo, $t, $err ? 'In parte non riuscito' : 'Inviato a Google Ads', !$err);
    }
    return ['ok' => max(0, $ok), 'errori' => array_values(array_unique($err))];
}

function gads_log(string $tipo, string $testo, string $esito, bool $ok): void
{
    db()->prepare('INSERT INTO ads_azioni (ts, tipo, testo, esito, ok) VALUES (?,?,?,?,?)')->execute([g_now(), $tipo, $testo, $esito, $ok ? 1 : 0]);
}
