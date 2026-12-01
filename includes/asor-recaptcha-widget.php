<?php
declare(strict_types=1);

if (!isset($asor_contact_cfg) || !is_array($asor_contact_cfg)) {
    $asor_contact_cfg = require __DIR__ . '/asor-contact-config.php';
}

$asor_recaptcha_site_key = '6Lfo8essAAAAAD69ZzvuXtwMHDppi48pj_66HNDq';
$fromConfig = (string) ($asor_contact_cfg['recaptcha_site_key'] ?? '');
if ($fromConfig !== '' && strpos($fromConfig, 'INCOLLA') === false) {
    $asor_recaptcha_site_key = $fromConfig;
}

$asor_recaptcha_theme = (string) ($asor_recaptcha_theme ?? 'light');
?>
<div class="asor-recaptcha-wrap">
    <div class="asor-g-recaptcha"
         data-sitekey="<?php echo htmlspecialchars($asor_recaptcha_site_key, ENT_QUOTES, 'UTF-8'); ?>"
         data-theme="<?php echo htmlspecialchars($asor_recaptcha_theme, ENT_QUOTES, 'UTF-8'); ?>"></div>
    <p class="asor-recaptcha-hint jl_error" style="display:none;" role="alert"></p>
</div>
