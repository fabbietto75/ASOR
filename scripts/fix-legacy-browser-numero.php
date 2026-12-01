<?php
/**
 * Fix include numero blu + lazy loading su Safari vecchi.
 * php scripts/fix-legacy-browser-numero.php
 */
require_once dirname(__DIR__) . '/includes/asor-root.php';

$siteRoot = ASOR_SITE_ROOT;
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($siteRoot, FilesystemIterator::SKIP_DOTS)
);

$numeroInclude = "<?php \$asor_nb_modifier = 'asor-numero-blu-forma--compact'; include ASOR_SITE_ROOT . '/includes/numero-blu-header.php'; ?>";
$numeroIncludeNav = "<?php \$asor_nb_modifier = 'asor-numero-blu-forma--navhelper'; include ASOR_SITE_ROOT . '/includes/numero-blu-header.php'; ?>";

$patterns = [
    '#<img style="vertical-align: middle; width: 180px; height: auto;" src="/images/numero_blu_asor_cta\.png" loading="lazy" alt="ASOR - chiama subito" />#' => $numeroIncludeNav,
    '#<img style="vertical-align: middle; width: 180px; height: auto;" src="/images/numero_blu_asor_cta\.png" alt="ASOR - chiama subito" loading="lazy" />#' => $numeroIncludeNav,
    '#<a href="tel:\+390686872978"><img src="/images/numero_blu_asor_cta\.png" alt="ASOR - chiama subito" loading="lazy" /></a>#' => $numeroInclude,
    '#<a href="/contattaci\.php"><img src="/images/numero_blu_asor_cta\.png" alt="Contatta ASOR per una consulenza legale" loading="lazy" /></a>#' => $numeroInclude,
];

$fixed = 0;
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    if (strpos($path, DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR) !== false
        || strpos($path, DIRECTORY_SEPARATOR . 'scripts' . DIRECTORY_SEPARATOR) !== false) {
        continue;
    }

    $text = file_get_contents($path);
    if ($text === false) {
        continue;
    }
    $orig = $text;

    $text = str_replace(
        [
            "include \$_SERVER['DOCUMENT_ROOT'] . '/includes/numero-blu-header.php'",
            'include $_SERVER["DOCUMENT_ROOT"] . "/includes/numero-blu-header.php"',
            "include \$_SERVER[\"DOCUMENT_ROOT\"] . \"/includes/numero-blu-header.php\"",
        ],
        "include ASOR_SITE_ROOT . '/includes/numero-blu-header.php'",
        $text
    );

    foreach ($patterns as $pattern => $replacement) {
        $text = preg_replace($pattern, $replacement, $text);
    }

    if ($text !== $orig && file_put_contents($path, $text) !== false) {
        $fixed++;
        echo 'OK: ' . str_replace($siteRoot . DIRECTORY_SEPARATOR, '', $path) . PHP_EOL;
    }
}

echo PHP_EOL . "File aggiornati: {$fixed}" . PHP_EOL;
