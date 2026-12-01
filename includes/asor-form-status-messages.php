<?php
declare(strict_types=1);

/**
 * Messaggi esito invio form (home / contatti).
 */
function asor_form_status_alert(string $page = 'home'): string
{
    $status = (string) ($_GET['status'] ?? '');
    if ($status === '') {
        return '';
    }

    $reason = (string) ($_GET['reason'] ?? '');
    $emailLink = '<!--email_off--><a href="mailto:asor@asor.info" class="asor-mailto-asor">asor@asor.info</a><!--/email_off-->';

    if ($status === 'ok') {
        $text = $page === 'home'
            ? 'Messaggio inviato correttamente. Ti risponderemo al più presto.'
            : 'Messaggio inviato correttamente. Ti risponderemo il prima possibile.';
        return '<div class="alert alert-success asor-form-alert" role="alert">' . $text . '</div>';
    }

    if ($status !== 'error') {
        return '';
    }

    $errors = [
        'fields' => 'Compila tutti i campi obbligatori, accetta la privacy e inserisci il risultato del calcolo anti-spam.',
        'email' => "L'indirizzo email inserito non è valido.",
        'message' => 'Il messaggio deve contenere almeno 4 caratteri (massimo 5000).',
        'captcha' => 'Il calcolo anti-spam non è corretto o è scaduto: ricarica la pagina e riprova.',
        'send' => 'I dati sono stati ricevuti ma l\'invio email dal server non è riuscito. Scrivi a ' . $emailLink . ' o chiama il 06 86872978.',
        'config' => 'Configurazione del modulo non completa sul server. Contatta l\'amministratore del sito.',
    ];

    $text = $errors[$reason] ?? ('Si è verificato un problema durante l\'invio. Controlla i campi e il captcha, oppure scrivi a ' . $emailLink . '.');
    $class = $page === 'home' ? 'alert alert-danger asor-form-alert' : 'alert alert-danger';

    return '<div class="' . $class . '" role="alert">' . $text . '</div>';
}
