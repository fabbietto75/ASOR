<?php
declare(strict_types=1);

$config = require __DIR__ . '/includes/asor-contact-config.php';
require_once __DIR__ . '/includes/asor-math-captcha.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ' . $config['contact_redirect'], true, 302);
    exit;
}

function clean_field(string $value): string
{
    $value = trim($value);
    return str_replace(["\r", "\n"], ' ', $value);
}

function redirect_to(string $base, string $status, string $fragment = '', string $reason = ''): void
{
    $url = $base;
    $sep = (strpos($url, '?') === false) ? '?' : '&';
    $url .= $sep . 'status=' . rawurlencode($status);
    if ($reason !== '') {
        $url .= '&reason=' . rawurlencode($reason);
    }
    if ($fragment !== '') {
        $url .= $fragment;
    }
    header('Location: ' . $url, true, 302);
    exit;
}

function asor_send_mail(string $to, string $subject, string $body, string $from, string $fromName, string $replyTo = ''): bool
{
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $fromName . ' <' . $from . '>',
        'Return-Path: ' . $from,
        'X-Mailer: PHP/' . phpversion(),
    ];

    if ($replyTo !== '') {
        $headers[] = 'Reply-To: ' . $replyTo;
    }

    $headersStr = implode("\r\n", $headers);
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

    if (function_exists('ini_set')) {
        @ini_set('sendmail_from', $from);
    }

    return @mail($to, $encodedSubject, $body, $headersStr, '-f' . $from);
}

$source = ($_POST['form_source'] ?? '') === 'home' ? 'home' : 'contact';
$redirectBase = $source === 'home' ? $config['home_redirect'] : $config['contact_redirect'];
$fragment = $source === 'home' ? '#ja-form' : '';

$nome = clean_field((string) ($_POST['nome'] ?? $_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$telefono = clean_field((string) ($_POST['telefono'] ?? ''));
$indirizzo = clean_field((string) ($_POST['indirizzo'] ?? ''));
$oggetto = clean_field((string) ($_POST['oggetto'] ?? $_POST['subject'] ?? ''));
$messaggio = trim((string) ($_POST['messaggio'] ?? $_POST['text'] ?? ''));

$privacyOk = !empty($_POST['accetto_linformativa_sulla_privacy'])
    || (!empty($_POST['term_condition']) && (string) $_POST['term_condition'] !== '0');

$mathAnswer = trim((string) ($_POST['asor_math_answer'] ?? ''));

if (
    $nome === '' ||
    $email === '' ||
    $oggetto === '' ||
    $messaggio === '' ||
    !$privacyOk ||
    $mathAnswer === ''
) {
    redirect_to($redirectBase, 'error', $fragment, 'fields');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_to($redirectBase, 'error', $fragment, 'email');
}

if (strlen($messaggio) < 4 || strlen($messaggio) > 5000) {
    redirect_to($redirectBase, 'error', $fragment, 'message');
}

if (!asor_math_captcha_verify($mathAnswer, $_POST)) {
    redirect_to($redirectBase, 'error', $fragment, 'captcha');
}

$to = (string) $config['to_email'];
$from = (string) $config['from_email'];
$fromName = (string) $config['from_name'];

$subjectLabel = $source === 'home' ? 'Form home' : 'Form contatti';
$subject = '[ASOR] ' . $subjectLabel . ': ' . $oggetto;

$bodyLines = [
    'Nuovo messaggio dal sito ASOR',
    'Origine: ' . $subjectLabel,
    '',
    'Nome: ' . $nome,
    'Email: ' . $email,
    'Telefono: ' . ($telefono !== '' ? $telefono : '-'),
    'Indirizzo: ' . ($indirizzo !== '' ? $indirizzo : '-'),
    'Oggetto: ' . $oggetto,
    '',
    'Messaggio:',
    $messaggio,
];

$body = implode("\n", $bodyLines);

$sent = asor_send_mail($to, $subject, $body, $from, $fromName, $email);

// Gestionale: salva il contatto con la fonte della visita (non blocca mai l'invio)
if (is_file(__DIR__ . '/gestionale/lib/hook-contatti.php')) {
    require_once __DIR__ . '/gestionale/lib/hook-contatti.php';
    g_salva_contatto_dal_sito([
        'nome' => $nome, 'telefono' => $telefono, 'email' => $email, 'oggetto' => $oggetto, 'messaggio' => $messaggio,
        'fonte' => clean_field((string) ($_POST['asor_fonte'] ?? '')),
        'landing' => clean_field((string) ($_POST['asor_landing'] ?? '')),
        'termine' => clean_field((string) ($_POST['asor_termine'] ?? '')),
        'gclid' => preg_replace('/[^A-Za-z0-9_\-]/', '', (string) ($_POST['asor_gclid'] ?? '')),
    ]);
}

$wantsCopy = !empty($_POST['email_copy']) && (string) $_POST['email_copy'] !== '0';

if ($wantsCopy && $sent) {
    $copySubject = 'Copia del messaggio inviato ad ASOR: ' . $oggetto;
    $copyBody = implode("\n", [
        'Gentile ' . $nome . ',',
        '',
        'Questa è la copia del messaggio che hai inviato tramite il sito asor.info.',
        '',
        'Oggetto: ' . $oggetto,
        '',
        'Messaggio:',
        $messaggio,
        '',
        'Ti risponderemo al più presto all\'indirizzo ' . $email . '.',
        '',
        'Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti',
        'asor@asor.info',
        '06 86872978',
    ]);

    $copySent = asor_send_mail($email, $copySubject, $copyBody, $from, $fromName, $from);

    if (!$copySent) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0750, true);
        }
        $logLine = date('c') . "\tcopy-failed\t" . $email . "\t" . $oggetto . "\n";
        @file_put_contents($logDir . '/contact-mail-failed.log', $logLine, FILE_APPEND | LOCK_EX);
    }
}

if (!$sent) {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0750, true);
    }
    $logLine = date('c') . "\tmain-failed\t" . $email . "\t" . $oggetto . "\t" . str_replace(["\r", "\n"], ' ', $nome) . "\n";
    @file_put_contents($logDir . '/contact-mail-failed.log', $logLine, FILE_APPEND | LOCK_EX);
    redirect_to($redirectBase, 'error', $fragment, 'send');
}

$thanks = (string) ($config['thanks_redirect'] ?? '/grazie.html');
header('Location: ' . $thanks . '?status=ok', true, 302);
exit;
