<?php
declare(strict_types=1);

/**
 * Configurazione form contatti ASOR.
 * Copia includes/asor-contact-config.local.php.example in asor-contact-config.local.php
 * e inserisci la chiave segreta reCAPTCHA (coppia del site key nel form).
 */
$defaults = [
    'to_email' => 'asor@asor.info',
    'from_email' => 'asor@asor.info',
    'from_name' => 'ASOR Contatti',
    /* Site key di default (sostituita da asor-contact-config.local.php se presente) */
    'recaptcha_site_key' => '6Lfo8essAAAAAD69ZzvuXtwMHDppi48pj_66HNDq',
    'recaptcha_secret' => '',
    'home_redirect' => '/',
    'contact_redirect' => '/contattaci.html',
    'thanks_redirect' => '/grazie.html',
    'captcha_hmac_secret' => ''  /* impostare in asor-contact-config.local.php */,
];

$config = $defaults;

$localFile = __DIR__ . '/asor-contact-config.local.php';
if (is_readable($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        $config = array_merge($config, $local);
    }
}

$envSecret = getenv('ASOR_RECAPTCHA_SECRET');
if (is_string($envSecret) && $envSecret !== '') {
    $config['recaptcha_secret'] = $envSecret;
}

return $config;
