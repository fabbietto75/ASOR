<?php
/**
 * Configurazione del gestionale ASOR.
 * Per usare MySQL di Aruba copiare questo file in  lib/config.local.php
 * e compilare i dati del database (si trovano nel pannello Aruba > Database).
 * Se MySQL non c'è, il gestionale usa da solo un database SQLite nella cartella dati/ (protetta).
 */
return [
    'nome_sito'   => 'ASOR',
    'nome_esteso' => 'ASOR – Avvocati Solidali Riuniti',
    'dominio'     => 'asor.info',

    // Database: 'sqlite' (predefinito) oppure 'mysql'
    'db' => [
        'tipo'     => 'sqlite',
        'sqlite'   => __DIR__ . '/dati/gestionale-asor.sqlite',
        'host'     => 'localhost',
        'nome'     => '',
        'utente'   => '',
        'password' => '',
    ],

    // Colori del sito
    'colore_blu' => '#1c2b3a',
    'colore_oro' => '#c29032',
];
