<?php
/**
 * Configurazione del gestionale.
 * Lo stesso codice serve ASOR e CEDIM: cambia solo questo file (e la mappa delle parole in lib/sito-*.php).
 * Per usare MySQL di Aruba creare lib/config.local.php con i dati del database (vedi LEGGIMI.md).
 * Se MySQL non c'è, il gestionale usa da solo un database SQLite nella cartella dati/ (protetta).
 */
return [
    'sito'        => 'asor',
    'nome_sito'   => 'ASOR',
    'nome_esteso' => 'ASOR – Avvocati Solidali Riuniti',
    'marchio'     => 'A.SO.R',
    'sottotitolo' => 'Avvocati Solidali Riuniti',
    'dominio'     => 'asor.info',
    'logo'        => 'assets/logo.png',
    'tel_fisso'   => '06 86 872 978',
    'indirizzo'   => 'Via Luigi Settembrini 30, 00195 Roma',
    'wa_pulsante' => '1',
    'wa_messaggio' => 'Buongiorno, vorrei un primo colloquio con ASOR.',
    'budget_ads'  => '500',
    'privacy_url' => '/contattaci/privacy-cookies.html',  // informativa privacy del sito

    // Chi è, per Claude (annunci e articoli)
    'profilo' => 'ASOR – Avvocati Solidali Riuniti, studio legale a Roma (Via Luigi Settembrini 30, tel. 06 86 872 978). '
        . 'Aree: incidenti stradali, malasanità, lavoro, famiglia, cittadinanza, immigrazione, debiti e sovraindebitamento, recupero crediti, diritto civile. '
        . 'La malasanità come associazione di tutela è seguita dal sito CEDIM: per ASOR vanno bene solo le ricerche di chi cerca un avvocato o uno studio legale a Roma.',

    // Pubblicazione degli articoli sul sito: 'asor' o 'cedim'
    'pubblicazione' => 'asor',

    // Database: 'sqlite' (predefinito) oppure 'mysql'
    'db' => [
        'tipo'     => 'sqlite',
        'sqlite'   => __DIR__ . '/dati/gestionale.sqlite',
        'host'     => 'localhost',
        'nome'     => '',
        'utente'   => '',
        'password' => '',
    ],

    // Colori del sito
    'colore_blu' => '#1c2b3a',
    'colore_oro' => '#c29032',
];
