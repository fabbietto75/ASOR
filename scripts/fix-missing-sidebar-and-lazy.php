<?php
/**
 * Aggiunge sidebar chiamsub + fix lazy numero residui.
 * php scripts/fix-missing-sidebar-and-lazy.php
 */
require_once dirname(__DIR__) . '/includes/asor-root.php';

$siteRoot = ASOR_SITE_ROOT;
$sidebarBlock = <<<'HTML'
		<!-- SIDEBAR RIGHT -->
		<div class="t3-sidebar t3-sidebar-right col-xs-12 col-sm-4 col-md-3">
			<?php include ASOR_SITE_ROOT . '/includes/asor-sidebar-chiamsub.php'; ?>
		</div>
		<!-- //SIDEBAR RIGHT -->

HTML;

$pagesNeedSidebar = [
    'lo-studio/avvocati.php',
    'articoli/infortunistica-stradale.php',
    'articoli/infortunistica-stradale/43-lotta-ai-guard-rail-ghigliottina.php',
    'articoli/infortunistica-stradale/92-richiedere-risarcimento-per-incidenti-causati-dalle-buche-sulla-strada-ecco-come.php',
    'articoli/infortunistica-stradale/37-truffa-alle-assicurazioni-e-falsi-incidenti-14-denunce.php',
    'articoli/infortunistica-stradale/91-risarcimento-per-buche-stradali-quando-e-possibile-e-come-chiederlo.php',
    'articoli/infortunistica-stradale/45-incidenti-motociclisti-nel-secondo-fine-settimana-di-febbraio-si-sono-verificati-tre-incidenti-mortali-con-tre-vittime.php',
];

$numeroInline = "<?php \$asor_nb_modifier = 'asor-numero-blu-forma--inline'; include ASOR_SITE_ROOT . '/includes/numero-blu-header.php'; ?>";

$lazyPatterns = [
    '#<a href="tel:\+390686872978"><img src="/images/numero_blu_asor_cta\.png" alt="ASOR - chiama subito - Studio Legale A\.SO\.R" loading="lazy" /></a>#' => $numeroInline,
    '#<a href="/contattaci\.php"><img src="/images/numero_blu_asor_cta\.png" alt="Contatta Studio Legale A\.SO\.R" loading="lazy" /></a>#' => $numeroInline,
    '#<a href="/contattaci\.php"><img src="/images/numero_blu_asor_cta\.png" alt="Contatta ASOR per una consulenza legale" class="pull-center" loading="lazy" /></a>#' => $numeroInline,
    '#<a href="tel:\+390686872978"><img src="/images/numero_blu_asor_cta\.png" alt="ASOR - chiama subito" class="pull-center" loading="lazy" /></a>#' => $numeroInline,
    '#<img src="/images/numero_blu_asor_cta\.png" loading="lazy" alt="ASOR - chiama subito" />#' => $numeroInline,
];

$fixed = 0;
foreach ($pagesNeedSidebar as $rel) {
    $path = $siteRoot . '/' . $rel;
    if (!is_file($path)) {
        continue;
    }
    $text = file_get_contents($path);
    $orig = $text;

    $text = preg_replace(
        '#(<div id="t3-content" class="t3-content )col-xs-12( ">|<">)#',
        '$1col-xs-12 col-sm-8 col-md-9$2',
        $text,
        1
    );

    if (strpos($text, 'asor-sidebar-chiamsub.php') === false) {
        $text = str_replace(
            "\t\t<!-- //MAIN CONTENT -->\n\n\t</div>\n</div>",
            "\t\t<!-- //MAIN CONTENT -->\n\n" . $sidebarBlock . "\t</div>\n</div>",
            $text
        );
    }

    foreach ($lazyPatterns as $pattern => $replacement) {
        $text = preg_replace($pattern, $replacement, $text);
    }

    if ($text !== $orig) {
        file_put_contents($path, $text);
        $fixed++;
        echo 'Sidebar/lazy: ' . $rel . PHP_EOL;
    }
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($siteRoot, FilesystemIterator::SKIP_DOTS)
);
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    if (strpos($path, DIRECTORY_SEPARATOR . 'scripts' . DIRECTORY_SEPARATOR) !== false) {
        continue;
    }
    $text = file_get_contents($path);
    $orig = $text;
    foreach ($lazyPatterns as $pattern => $replacement) {
        $text = preg_replace($pattern, $replacement, $text);
    }
    if ($text !== $orig) {
        file_put_contents($path, $text);
        $fixed++;
        echo 'Lazy: ' . str_replace($siteRoot . DIRECTORY_SEPARATOR, '', $path) . PHP_EOL;
    }
}

echo PHP_EOL . "Operazioni: {$fixed}" . PHP_EOL;
