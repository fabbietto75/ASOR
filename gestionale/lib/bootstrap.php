<?php
declare(strict_types=1);

/* ============================================================
   Gestionale ASOR – nucleo: configurazione, database, accesso
   ============================================================ */

define('G_ROOT', dirname(__DIR__));
date_default_timezone_set('Europe/Rome');

function g_config(): array
{
    static $c = null;
    if ($c === null) {
        $c = require G_ROOT . '/config.php';
        $local = G_ROOT . '/lib/config.local.php';
        if (is_file($local)) {
            $c = array_replace_recursive($c, require $local);
        }
    }
    return $c;
}

/* ---------------- Database ---------------- */

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $c = g_config()['db'];
    if ($c['tipo'] === 'mysql') {
        $pdo = new PDO('mysql:host=' . $c['host'] . ';dbname=' . $c['nome'] . ';charset=utf8mb4', $c['utente'], $c['password']);
    } else {
        $dir = dirname($c['sqlite']);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        $pdo = new PDO('sqlite:' . $c['sqlite']);
        $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA foreign_keys=ON; PRAGMA busy_timeout=4000;');
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    g_schema($pdo);
    return $pdo;
}

function g_is_mysql(): bool
{
    return g_config()['db']['tipo'] === 'mysql';
}

function g_schema(PDO $pdo): void
{
    $ver = 3;
    try {
        $cur = (int) $pdo->query("SELECT valore FROM impostazioni WHERE chiave='schema'")->fetchColumn();
        if ($cur >= $ver) {
            return;
        }
    } catch (Throwable $e) {
    }
    $id = g_is_mysql() ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $txt = g_is_mysql() ? 'VARCHAR(255)' : 'TEXT';
    $long = g_is_mysql() ? 'MEDIUMTEXT' : 'TEXT';
    $eng = g_is_mysql() ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
    $q = [
        "CREATE TABLE IF NOT EXISTS impostazioni (chiave VARCHAR(64) PRIMARY KEY, valore $long)$eng",
        "CREATE TABLE IF NOT EXISTS utenti (id $id, nome $txt, utente VARCHAR(80) UNIQUE, hash $txt, ruolo VARCHAR(20) DEFAULT 'admin', attivo INT DEFAULT 1, ultimo_accesso VARCHAR(20), creato VARCHAR(20))$eng",
        "CREATE TABLE IF NOT EXISTS tentativi (id $id, chi VARCHAR(64), ts INT)$eng",
        "CREATE TABLE IF NOT EXISTS registro (id $id, ts VARCHAR(20), utente $txt, azione $txt)$eng",
        // visite: nessun IP salvato, solo un codice anonimo che cambia ogni giorno
        "CREATE TABLE IF NOT EXISTS visite (id $id, ts VARCHAR(20), giorno VARCHAR(10), ora INT, vid VARCHAR(16), evento VARCHAR(12), path $txt, fonte VARCHAR(24), ref_host VARCHAR(120), campagna VARCHAR(120), termine VARCHAR(160), mobile INT DEFAULT 0, area VARCHAR(30), landing $txt)$eng",
        "CREATE TABLE IF NOT EXISTS ads_import (id $id, ts VARCHAR(20), tipo VARCHAR(20), file $txt, da VARCHAR(10), a VARCHAR(10), righe INT)$eng",
        "CREATE TABLE IF NOT EXISTS ads_righe (id $id, import_id INT, tipo VARCHAR(20), termine $txt, corrispondenza VARCHAR(40), campagna $txt, gruppo $txt, impressioni INT, clic INT, costo REAL, conversioni REAL, stato $txt, area VARCHAR(30))$eng",
        "CREATE TABLE IF NOT EXISTS chiamate (id $id, import_id INT, inizio VARCHAR(20), durata INT, stato VARCHAR(40), campagna $txt, gruppo $txt, prefisso VARCHAR(20), numero VARCHAR(40), cliente_id INT)$eng",
        "CREATE TABLE IF NOT EXISTS analisi (id $id, ts VARCHAR(20), da VARCHAR(10), a VARCHAR(10), motore VARCHAR(20), sintesi $long, json $long)$eng",
        "CREATE TABLE IF NOT EXISTS clienti (id $id, creato VARCHAR(20), aggiornato VARCHAR(20), nome $txt, telefono VARCHAR(40), email $txt, area VARCHAR(60), provenienza VARCHAR(40), stato VARCHAR(30) DEFAULT 'nuovo', richiamare VARCHAR(10), note $long, messaggio $long, gclid VARCHAR(200), stato_ts VARCHAR(20), valore REAL DEFAULT 0, landing $txt, termine $txt, vid VARCHAR(16))$eng",
        "CREATE TABLE IF NOT EXISTS parole (id $id, parola $txt, area VARCHAR(30), sito VARCHAR(10), tipo VARCHAR(20), corrispondenza VARCHAR(20), priorita VARCHAR(20), note $txt, stato VARCHAR(20) DEFAULT 'attiva', creato VARCHAR(20))$eng",
        "CREATE TABLE IF NOT EXISTS banner (id $id, titolo $txt, immagine $txt, link $txt, posizione VARCHAR(20), attivo INT DEFAULT 1, dal VARCHAR(10), al VARCHAR(10), viste INT DEFAULT 0, clic INT DEFAULT 0, creato VARCHAR(20))$eng",
    ];
    foreach ($q as $sql) {
        $pdo->exec($sql);
    }
    foreach (['CREATE INDEX idx_vis_g ON visite(giorno)', 'CREATE INDEX idx_righe_imp ON ads_righe(import_id)', 'CREATE INDEX idx_cli_stato ON clienti(stato)'] as $ix) {
        try {
            $pdo->exec($ix);
        } catch (Throwable $e) {
        }
    }
    g_set('schema', (string) $ver, $pdo);
}

function g_get(string $k, string $def = ''): string
{
    $s = db()->prepare('SELECT valore FROM impostazioni WHERE chiave=?');
    $s->execute([$k]);
    $v = $s->fetchColumn();
    return $v === false || $v === null ? $def : (string) $v;
}

function g_set(string $k, string $v, ?PDO $pdo = null): void
{
    $pdo = $pdo ?: db();
    $pdo->prepare('DELETE FROM impostazioni WHERE chiave=?')->execute([$k]);
    $pdo->prepare('INSERT INTO impostazioni (chiave, valore) VALUES (?,?)')->execute([$k, $v]);
}

function g_now(): string
{
    return date('Y-m-d H:i:s');
}

/* ---------------- Sessione e accesso ---------------- */

function g_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('asor_gest');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/gestionale/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
    session_start();
    if (!empty($_SESSION['uid']) && (time() - ($_SESSION['attivita'] ?? 0)) > 7200) {
        $_SESSION = [];
        session_destroy();
        session_start();
    }
    $_SESSION['attivita'] = time();
}

function g_user(): ?array
{
    g_session();
    if (empty($_SESSION['uid'])) {
        return null;
    }
    static $u = null;
    if ($u === null) {
        $s = db()->prepare('SELECT * FROM utenti WHERE id=? AND attivo=1');
        $s->execute([$_SESSION['uid']]);
        $u = $s->fetch() ?: null;
    }
    return $u;
}

/** Pagine riservate. $ruoli: chi può entrare. */
function g_require(array $ruoli = ['admin', 'segreteria']): array
{
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    if ((int) db()->query('SELECT COUNT(*) FROM utenti')->fetchColumn() === 0) {
        header('Location: installa.php');
        exit;
    }
    $u = g_user();
    if (!$u) {
        header('Location: login.php');
        exit;
    }
    if (!in_array($u['ruolo'], $ruoli, true)) {
        http_response_code(403);
        exit('Accesso non consentito per il tuo profilo.');
    }
    return $u;
}

function g_is_admin(): bool
{
    $u = g_user();
    return $u && $u['ruolo'] === 'admin';
}

function g_csrf(): string
{
    g_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function g_csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . g_csrf() . '">';
}

function g_check_csrf(): void
{
    if (!hash_equals(g_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Sessione scaduta: ricarica la pagina e riprova.');
    }
}

function g_log(string $azione): void
{
    $u = g_user();
    db()->prepare('INSERT INTO registro (ts, utente, azione) VALUES (?,?,?)')->execute([g_now(), $u['utente'] ?? '-', $azione]);
}

function g_client_key(): string
{
    return substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . g_secret()), 0, 32);
}

/** Segreto interno generato alla prima installazione (non serve modificarlo). */
function g_secret(): string
{
    static $s = null;
    if ($s === null) {
        $s = g_get('segreto');
        if ($s === '') {
            $s = bin2hex(random_bytes(24));
            g_set('segreto', $s);
        }
    }
    return $s;
}

/* ---------------- Utilità ---------------- */

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euro(float $v, int $dec = 2): string
{
    return '€ ' . number_format($v, $dec, ',', '.');
}

function num(float $v, int $dec = 0): string
{
    return number_format($v, $dec, ',', '.');
}

function g_flash(?string $msg = null, string $tipo = 'ok'): ?array
{
    g_session();
    if ($msg !== null) {
        $_SESSION['flash'] = [$msg, $tipo];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function g_redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Periodo scelto dall'utente (?da=&a=), predefinito: ultimi 30 giorni. */
function g_periodo(): array
{
    $da = (string) ($_GET['da'] ?? '');
    $a = (string) ($_GET['a'] ?? '');
    $ok = fn($d) => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
    if (!$ok($a)) {
        $a = date('Y-m-d');
    }
    if (!$ok($da)) {
        $da = date('Y-m-d', strtotime($a . ' -29 days'));
    }
    if ($da > $a) {
        [$da, $a] = [$a, $da];
    }
    return [$da, $a];
}

function g_data_it(string $d): string
{
    $t = strtotime($d);
    return $t ? date('d/m/Y', $t) : $d;
}

const G_AREE = ['Incidenti stradali', 'Malasanità', 'Lavoro', 'Famiglia', 'Cittadinanza', 'Immigrazione', 'Recupero crediti', 'Sovraindebitamento', 'Diritto civile', 'Altro'];
const G_STATI = [
    'nuovo' => 'Nuovo',
    'richiamato' => 'Richiamato',
    'appuntamento' => 'Appuntamento',
    'cliente' => 'Cliente',
    'non_interessato' => 'Non interessato',
];
const G_PROVENIENZE = ['Google Ads', 'Modulo sito', 'Telefono', 'Passaparola', 'Google (gratuito)', 'Social', 'Altro'];

/** Area legale ricavata dall'indirizzo della pagina (o da un testo, es. la parola cercata). */
function g_area(string $testo): string
{
    $t = mb_strtolower($testo);
    $map = [
        'Malasanità' => 'malasanit|medic|diagnos|chirurg|trasfusion|sanitar|ospedal|parto|infezion|errore-medico|errori medici',
        'Incidenti stradali' => 'incident|stradal|sinistr|infortunistic|tamponament|omicidio-colposo|risarcimento-danni-auto|investit',
        'Lavoro' => 'lavoro|licenzi|mobbing|tfr|contributi|dipendent',
        'Famiglia' => 'famiglia|divorz|separazion|affid|mantenimento|eredit|successione',
        'Cittadinanza' => 'cittadinanz',
        'Immigrazione' => 'immigra|permesso|soggiorno|ricongiungiment|visto',
        'Recupero crediti' => 'recupero-crediti|recupero crediti|decreto-ingiuntivo|decreto ingiuntivo|crediti',
        'Sovraindebitamento' => 'sovraindebit|debiti|esdebitazion|pignorament',
        'Diritto civile' => 'civile|contratt|condominio|sfratt|locazion',
    ];
    foreach ($map as $area => $re) {
        if (preg_match('/' . $re . '/u', $t)) {
            return $area;
        }
    }
    return 'Generale';
}
