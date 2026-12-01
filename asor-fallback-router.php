<?php
/**
 * Paracadute Aruba: se il .htaccess non riscrive .html -> .php,
 * Apache manda qui la richiesta (ErrorDocument 404) e la serviamo noi.
 */
$uri = (string) ($_SERVER['REDIRECT_URL'] ?? $_SERVER['REQUEST_URI'] ?? '/');
$path = (string) parse_url($uri, PHP_URL_PATH);
$path = '/' . ltrim(str_replace('\\', '/', urldecode($path)), '/');

if (preg_match('#^/([a-z0-9/_-]+)\.html$#i', $path, $m)
    && strpos($m[1], '..') === false
    && !preg_match('#^(includes|libraries|plugins|modules|templates|media|scripts)/#', $m[1])) {
    $file = __DIR__ . '/' . $m[1] . '.php';
    if (is_file($file)) {
        http_response_code(200);
        $_SERVER['REQUEST_URI'] = $path . (isset($_SERVER['REDIRECT_QUERY_STRING']) ? '?' . $_SERVER['REDIRECT_QUERY_STRING'] : '');
        if (!empty($_SERVER['REDIRECT_QUERY_STRING'])) {
            parse_str($_SERVER['REDIRECT_QUERY_STRING'], $q);
            $_GET = $q + $_GET;
        }
        chdir(dirname($file));
        require $file;
        exit;
    }
}

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
echo '<!DOCTYPE html><html lang="it"><head><meta charset="utf-8"><meta name="robots" content="noindex">'
   . '<title>Pagina non trovata – ASOR</title></head><body style="font-family:sans-serif;text-align:center;padding:60px 20px">'
   . '<h1>Pagina non trovata</h1><p><a href="/">Torna alla home di ASOR</a> oppure chiama lo studio.</p></body></html>';
