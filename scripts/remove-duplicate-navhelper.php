<?php
/**
 * Esegui una volta dalla root del sito:
 *   php scripts/remove-duplicate-navhelper.php
 * Rimuove i blocchi <!-- NAV HELPER --> duplicati (ora gestiti da includes/footer.php).
 */
$siteRoot = dirname(__DIR__);
$pattern = '#\s*<!-- NAV HELPER -->.*?<!-- //NAV HELPER -->\s*#s';
$changed = 0;

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($siteRoot, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    if (strpos($path, DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR) !== false) {
        continue;
    }
    if (basename($path) === 'send-contact.php' || basename($path) === 'remove-duplicate-navhelper.php') {
        continue;
    }
    $text = file_get_contents($path);
    if ($text === false || strpos($text, '<!-- NAV HELPER -->') === false) {
        continue;
    }
    $new = preg_replace($pattern, "\n", $text, 1);
    if ($new !== null && $new !== $text) {
        file_put_contents($path, $new);
        $changed++;
        echo 'OK: ' . str_replace($siteRoot . DIRECTORY_SEPARATOR, '', $path) . PHP_EOL;
    }
}

echo PHP_EOL . "File aggiornati: {$changed}" . PHP_EOL;
