<?php
declare(strict_types=1);
/* Calcoli comuni: visite, conversioni, clienti e spesa Ads in un periodo. */

const G_AZIONI = ['tel' => 'Clic su Chiama', 'wa' => 'Clic su WhatsApp', 'mail' => 'Clic su email', 'form' => 'Moduli inviati'];

function st_visite(string $da, string $a): array
{
    $cc = st_concat();
    $q = db()->prepare("SELECT COUNT(DISTINCT $cc) v, SUM(evento='pv') pv, SUM(evento IN ('tel','wa','mail','form')) az,
        SUM(evento='tel') tel, SUM(evento='wa') wa, SUM(evento='mail') mail, SUM(evento='form') form FROM visite WHERE giorno BETWEEN ? AND ?");
    $q->execute([$da, $a]);
    return array_map('intval', $q->fetch() ?: []);
}

function st_concat(): string
{
    return g_is_mysql() ? "CONCAT(giorno, vid)" : "(giorno || vid)";
}

/** Serie giornaliera: [giorno => [visitatori, azioni]] */
function st_giorni(string $da, string $a): array
{
    $q = db()->prepare("SELECT giorno, COUNT(DISTINCT vid) v, SUM(evento IN ('tel','wa','mail','form')) az FROM visite WHERE giorno BETWEEN ? AND ? GROUP BY giorno");
    $q->execute([$da, $a]);
    $by = [];
    foreach ($q as $r) {
        $by[$r['giorno']] = [(int) $r['v'], (int) $r['az']];
    }
    $out = [];
    for ($t = strtotime($da); $t <= strtotime($a); $t += 86400) {
        $g = date('Y-m-d', $t);
        $out[$g] = $by[$g] ?? [0, 0];
    }
    return $out;
}

/** Tabella per dimensione (fonte, area, landing, path). */
function st_per(string $col, string $da, string $a, int $limit = 50): array
{
    $col = in_array($col, ['fonte', 'area', 'landing', 'path', 'termine', 'campagna'], true) ? $col : 'fonte';
    $cc = st_concat();
    $q = db()->prepare("SELECT $col k, COUNT(DISTINCT $cc) v, SUM(evento='pv') pv, SUM(evento IN ('tel','wa','mail','form')) az,
        SUM(evento='tel') tel, SUM(evento='wa') wa, SUM(evento='form') form
        FROM visite WHERE giorno BETWEEN ? AND ? AND $col IS NOT NULL AND $col <> '' GROUP BY $col ORDER BY v DESC LIMIT $limit");
    $q->execute([$da, $a]);
    return $q->fetchAll();
}

/** Clienti creati nel periodo, contati per stato e per una colonna (area/provenienza). */
function st_clienti(string $da, string $a, ?string $per = null): array
{
    $pdo = db();
    if ($per === null) {
        $q = $pdo->prepare("SELECT COUNT(*) tot, SUM(stato IN ('appuntamento','cliente')) app, SUM(stato='cliente') cli, SUM(valore) val FROM clienti WHERE substr(creato,1,10) BETWEEN ? AND ?");
        $q->execute([$da, $a]);
        $r = $q->fetch() ?: [];
        return ['tot' => (int) ($r['tot'] ?? 0), 'app' => (int) ($r['app'] ?? 0), 'cli' => (int) ($r['cli'] ?? 0), 'val' => (float) ($r['val'] ?? 0)];
    }
    $per = in_array($per, ['area', 'provenienza', 'termine', 'landing'], true) ? $per : 'area';
    $q = $pdo->prepare("SELECT $per k, COUNT(*) tot, SUM(stato IN ('appuntamento','cliente')) app, SUM(stato='cliente') cli FROM clienti WHERE substr(creato,1,10) BETWEEN ? AND ? GROUP BY $per");
    $q->execute([$da, $a]);
    $out = [];
    foreach ($q as $r) {
        $out[(string) $r['k']] = ['tot' => (int) $r['tot'], 'app' => (int) $r['app'], 'cli' => (int) $r['cli']];
    }
    return $out;
}

/** Spesa Google Ads nel periodo, dai fogli caricati (report parole chiave o campagne), ripartita per giorni. */
function st_spesa(string $da, string $a, bool $perArea = false): array
{
    $pdo = db();
    $imp = $pdo->query("SELECT * FROM ads_import WHERE tipo IN ('parole','campagne') ORDER BY id DESC")->fetchAll();
    $tot = ['costo' => 0.0, 'clic' => 0, 'impr' => 0, 'conv' => 0.0];
    $aree = [];
    $usati = [];
    foreach ($imp as $i) {
        if (!$i['da'] || !$i['a'] || $i['a'] < $da || $i['da'] > $a) {
            continue;
        }
        // se due fogli coprono gli stessi giorni, vale il più recente
        foreach ($usati as [$x, $y]) {
            if (!($i['a'] < $x || $i['da'] > $y)) {
                continue 2;
            }
        }
        $usati[] = [$i['da'], $i['a']];
        $giorni = (strtotime($i['a']) - strtotime($i['da'])) / 86400 + 1;
        $ov = (min(strtotime($a), strtotime($i['a'])) - max(strtotime($da), strtotime($i['da']))) / 86400 + 1;
        $f = $giorni > 0 ? max(0, $ov) / $giorni : 0;
        $q = $pdo->prepare('SELECT area, SUM(costo) c, SUM(clic) k, SUM(impressioni) im, SUM(conversioni) cv FROM ads_righe WHERE import_id=? GROUP BY area');
        $q->execute([$i['id']]);
        foreach ($q as $r) {
            $tot['costo'] += $r['c'] * $f;
            $tot['clic'] += (int) round($r['k'] * $f);
            $tot['impr'] += (int) round($r['im'] * $f);
            $tot['conv'] += $r['cv'] * $f;
            $k = (string) $r['area'];
            $aree[$k] = ($aree[$k] ?? 0) + $r['c'] * $f;
        }
    }
    return $perArea ? $aree : $tot;
}

function st_pct(float $x, float $y, int $dec = 1): string
{
    return $y > 0 ? num(100 * $x / $y, $dec) . '%' : '–';
}

function st_delta(float $ora, float $prima): string
{
    if ($prima <= 0) {
        return '';
    }
    $d = ($ora - $prima) / $prima * 100;
    $cls = $d >= 0 ? 'g-up' : 'g-down';
    return '<span class="' . $cls . '">' . ($d >= 0 ? '▲ ' : '▼ ') . num(abs($d), 0) . '%</span> rispetto al periodo prima';
}

/** Periodo precedente di pari durata. */
function st_prima(string $da, string $a): array
{
    $n = (strtotime($a) - strtotime($da)) / 86400 + 1;
    return [date('Y-m-d', strtotime($da . ' -' . $n . ' days')), date('Y-m-d', strtotime($da . ' -1 day'))];
}
