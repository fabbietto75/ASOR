<?php
/**
 * Router SOLO per prove in locale:  php -S localhost:8081 router.php
 * Replica il .htaccess: /pagina.html -> pagina.php, /pagina.php -> 301 a .html.
 * Su Aruba non serve (lo fa il .htaccess).
 */
$path = urldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$root = __DIR__;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('#^/(.+)\.php$#', $path, $m)
    && !preg_match('#(^|/)(index|send-contact)$#', $m[1]) && is_file("$root/{$m[1]}.php")
    && !preg_match('#^(includes|libraries|plugins|modules|templates|media|scripts|gestionale)/#', $m[1])) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: /' . $m[1] . '.html' . ($qs !== '' ? "?$qs" : ''), true, 301);
    return true;
}
if (is_file($root . $path)) {
    return false;
}
if (preg_match('#^/(.+)\.html$#', $path, $m) && is_file("$root/{$m[1]}.php")) {
    $_SERVER['SCRIPT_NAME'] = '/' . $m[1] . '.php';
    chdir(dirname("$root/{$m[1]}.php"));
    require "$root/{$m[1]}.php";
    return true;
}
return false;
