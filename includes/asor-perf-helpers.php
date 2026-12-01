<?php
/**
 * Helper caricamento CSS non bloccante (migliora FCP su mobile e PC datati).
 */
function asor_defer_stylesheet($href, $media = 'all')
{
    $href = htmlspecialchars((string) $href, ENT_QUOTES, 'UTF-8');
    $media = htmlspecialchars((string) $media, ENT_QUOTES, 'UTF-8');
    echo '<link rel="preload" href="' . $href . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'" />' . "\n";
    echo '<noscript><link rel="stylesheet" href="' . $href . '" media="' . $media . '" /></noscript>' . "\n";
}

function asor_preload_stylesheet($href)
{
    $href = htmlspecialchars((string) $href, ENT_QUOTES, 'UTF-8');
    echo '<link rel="preload" href="' . $href . '" as="style" />' . "\n";
}
