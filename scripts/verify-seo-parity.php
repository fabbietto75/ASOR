<?php
/**
 * Verifica allineamento locale ↔ sitemap ↔ sito live (asor.info).
 * Uso: php scripts/verify-seo-parity.php [--live]
 */
$siteRoot = dirname(__DIR__);
$live = in_array('--live', $argv ?? [], true);

$sitemap = file_get_contents($siteRoot . '/sitemap.xml');
preg_match_all('#<loc>(https://asor\.info[^<]+)</loc>#', $sitemap, $m);
$urls = $m[1];

$missingLocal = [];
foreach ($urls as $url) {
    $path = parse_url($url, PHP_URL_PATH);
    if ($path === '/') {
        if (!is_file($siteRoot . '/index.php')) {
            $missingLocal[] = $path;
        }
        continue;
    }
    $file = ltrim($path, '/');
    if (!is_file($siteRoot . '/' . $file)) {
        $missingLocal[] = $path;
    }
}

echo "Sitemap URL: " . count($urls) . PHP_EOL;
echo "File locali mancanti: " . (count($missingLocal) ? implode(', ', $missingLocal) : 'nessuno') . PHP_EOL;

if (!$live) {
    echo PHP_EOL . "Esegui con --live per test HTTP su asor.info" . PHP_EOL;
    exit(count($missingLocal) ? 1 : 0);
}

$ok = 0;
$fail = [];
foreach ($urls as $url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_NOBODY => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_RETURNTRANSFER => true,
    ]);
    curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($code >= 200 && $code < 400) {
        $ok++;
    } else {
        $fail[] = "$code $url";
    }
}

echo "Live HTTP OK: $ok / " . count($urls) . PHP_EOL;
if ($fail) {
    echo "Errori:" . PHP_EOL;
    foreach ($fail as $line) {
        echo "  $line" . PHP_EOL;
    }
    exit(1);
}

echo "Tutto allineato." . PHP_EOL;
