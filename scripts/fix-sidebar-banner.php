<?php
/**
 * Ripristina numero nel banner sidebar e aggiunge "Ultimi articoli" dove manca.
 * php scripts/fix-sidebar-banner.php
 */
$siteRoot = dirname(__DIR__);
$numeroBlock = <<<'HTML'
  <div class="asor-sidebar-numero" style="text-align:center;">
<?php $asor_nb_modifier = 'asor-numero-blu-forma--compact'; include $_SERVER['DOCUMENT_ROOT'] . '/includes/numero-blu-header.php'; ?>
  </div>
HTML;

$ultimiInclude = "<?php include \$_SERVER['DOCUMENT_ROOT'] . '/includes/asor-sidebar-ultimi-articoli.php'; ?>";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($siteRoot, FilesystemIterator::SKIP_DOTS)
);

$fixedPhone = 0;
$addedUltimi = 0;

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
    if ($text === false || strpos($text, 'chiamsub') === false) {
        continue;
    }

    $orig = $text;

    // Inserisci numero blu se manca l'include centralizzato
    $hasNumeroBlu = strpos($text, 'asor-sidebar-numero') !== false
        && strpos($text, 'numero-blu-header.php') !== false;
    if (!$hasNumeroBlu) {
        $patterns = [
            '#<div class="chiamsub-numero-wrap"[^>]*>.*?</div>#s',
            '#<div style="text-align:center;">\s*</div>\s*<p>\s*&nbsp;\s*</p>#s',
            '#<div style="text-align:center;">\s*</div>#s',
        ];
        foreach ($patterns as $pattern) {
            $newText = preg_replace($pattern, $numeroBlock, $text, 1, $count);
            if ($count > 0) {
                $text = $newText;
                break;
            }
        }
    }

    // Aggiungi Ultimi articoli se manca Mod108 e Mod142 (categoria) ma c'è sidebar
    if (strpos($text, 't3-sidebar-right') !== false
        && strpos($text, 'id="Mod108"') === false
        && strpos($text, 'id="Mod142"') === false
        && strpos($text, 'asor-sidebar-ultimi-articoli') === false
        && strpos($text, 'id="Mod110"') !== false) {
        $text = str_replace(
            '</div></div></div><div class="t3-module module " id="Mod110">',
            '</div></div></div>' . $ultimiInclude . '<div class="t3-module module " id="Mod110">',
            $text
        );
        if ($text !== $orig) {
            $addedUltimi++;
        }
    }

    if ($text !== $orig && file_put_contents($path, $text) !== false) {
        $fixedPhone++;
        echo 'OK: ' . str_replace($siteRoot . DIRECTORY_SEPARATOR, '', $path) . PHP_EOL;
    }
}

echo PHP_EOL . "File aggiornati (telefono): {$fixedPhone}, con Ultimi articoli aggiunti: {$addedUltimi}" . PHP_EOL;
