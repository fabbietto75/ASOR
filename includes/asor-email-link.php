<?php
declare(strict_types=1);

/**
 * Attributi comuni per link email ASOR (anti-Cloudflare + mailto affidabile).
 *
 * @param string $extraClass classi CSS aggiuntive
 * @param string $innerHtml contenuto interno del tag <a>
 */
function asor_email_link_attrs(string $extraClass = ''): string
{
    $class = trim('asor-mailto-asor ' . $extraClass);
    $mailto = 'mailto:asor@asor.info?subject=' . rawurlencode('Richiesta dal sito ASOR');

    return 'href="' . htmlspecialchars($mailto, ENT_QUOTES, 'UTF-8') . '"'
        . ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"'
        . ' data-asor-email="asor@asor.info"'
        . ' aria-label="Invia email a asor@asor.info"';
}
