<?php
/**
 * Radice sito — percorso file system affidabile (alternativa a DOCUMENT_ROOT su alcuni host).
 */
if (!defined('ASOR_SITE_ROOT')) {
    define('ASOR_SITE_ROOT', dirname(__DIR__));
}
