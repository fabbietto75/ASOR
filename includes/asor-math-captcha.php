<?php
declare(strict_types=1);

function asor_math_captcha_secret(): string
{
    static $secret = null;
    if ($secret !== null) {
        return $secret;
    }

    $cfg = require __DIR__ . '/asor-contact-config.php';
    $secret = trim((string) ($cfg['captcha_hmac_secret'] ?? ''));
    if ($secret === '') {
        $secret = hash('sha256', __DIR__ . '|' . php_uname('n')); // chiave reale in asor-contact-config.local.php
    }

    return $secret;
}

function asor_math_captcha_sign(int $a, int $b, int $answer, int $timestamp): string
{
    $payload = $a . '|' . $b . '|' . $answer . '|' . $timestamp;
    return hash_hmac('sha256', $payload, asor_math_captcha_secret());
}

function asor_math_captcha_parse_post(array $post): ?array
{
    $token = trim((string) ($post['asor_captcha_token'] ?? ''));
    if ($token !== '') {
        $decoded = base64_decode(strtr($token, '-_', '+/'), true);
        if ($decoded === false) {
            return null;
        }
        $parts = explode('|', $decoded, 4);
        if (count($parts) !== 4) {
            return null;
        }
        return [
            'a' => (int) $parts[0],
            'b' => (int) $parts[1],
            'ts' => (int) $parts[2],
            'sig' => (string) $parts[3],
        ];
    }

    $a = (int) ($post['asor_captcha_a'] ?? 0);
    $b = (int) ($post['asor_captcha_b'] ?? 0);
    if ($a < 1 || $b < 1) {
        return null;
    }

    return [
        'a' => $a,
        'b' => $b,
        'ts' => (int) ($post['asor_captcha_ts'] ?? 0),
        'sig' => (string) ($post['asor_captcha_sig'] ?? ''),
    ];
}

function asor_math_captcha_render(): void
{
    $a = random_int(2, 12);
    $b = random_int(2, 12);
    $answer = $a + $b;
    $timestamp = time();
    $signature = asor_math_captcha_sign($a, $b, $answer, $timestamp);
    $token = rtrim(strtr(base64_encode($a . '|' . $b . '|' . $timestamp . '|' . $signature), '+/', '-_'), '=');
    ?>
<input type="hidden" name="asor_captcha_token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>" />
<div class="asor-math-captcha-wrap" data-captcha-a="<?php echo $a; ?>" data-captcha-b="<?php echo $b; ?>">
    <label class="asor-math-captcha-label" for="asor_math_answer">
        Verifica anti-spam: quanto fa <strong><?php echo $a; ?> + <?php echo $b; ?></strong>?
    </label>
    <input type="number"
           name="asor_math_answer"
           id="asor_math_answer"
           class="asor-math-captcha-input"
           inputmode="numeric"
           autocomplete="off"
           required
           aria-required="true"
           placeholder="Risposta" />
</div>
    <?php
}

function asor_math_captcha_verify(string $userAnswer, array $post): bool
{
    $parsed = asor_math_captcha_parse_post($post);
    if ($parsed === null) {
        return false;
    }

    $a = $parsed['a'];
    $b = $parsed['b'];
    $timestamp = $parsed['ts'];
    $signature = $parsed['sig'];

    if ($a < 1 || $b < 1 || $timestamp < 1 || $signature === '') {
        return false;
    }

    if (time() - $timestamp > 7200) {
        return false;
    }

    $answer = $a + $b;
    $expectedSig = asor_math_captcha_sign($a, $b, $answer, $timestamp);

    if (!hash_equals($expectedSig, $signature)) {
        return false;
    }

    return (int) trim($userAnswer) === $answer;
}
