<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato diritto di famiglia Roma | Separazione e divorzio – Martinelli ASOR',
  'description' => 'Avvocato divorzista e diritto di famiglia a Roma: separazione, affidamento, mantenimento ed eredità. Parla con l\'Avv. Domenico Martinelli. 06 86872978.',
  'keywords' => 'avvocato diritto di famiglia roma, avvocato divorzista roma, separazione roma, avvocato martinelli',
  'canonical' => 'https://asor.info/avvocato-diritto-famiglia-roma/',
  'h1' => 'Avvocato diritto di famiglia a Roma',
  'masthead' => 'Diritto di famiglia',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => 'Per separazione, divorzio, affidamento o questioni ereditarie puoi parlare direttamente con l\'<strong>Avvocato Domenico Martinelli</strong> – ASOR Avvocati Solidali Riuniti. Assistenza riservata a Roma, con esperienza trentennale.',
  'problema' => 'Le questioni di famiglia richiedono delicatezza e chiarezza. Lo studio aiuta a capire diritti, obblighi e passi concreti, evitando linguaggio giuridico inutile e senza promesse di risultati.',
  'per_chi' => 'Privati e famiglie di Roma che affrontano separazione, divorzio, affidamento dei figli, assegno di mantenimento, successioni o conflitti familiari.',
  'casi' => array(
    'Separazione consensuale o giudiziale',
    'Divorzio e relative conseguenze',
    'Affidamento e frequentazione dei figli',
    'Assegno di mantenimento',
    'Successioni e questioni ereditarie'
  ),
  'documenti' => array(
    'Documento di identità e codice fiscale',
    'Estratto di matrimonio / stato di famiglia',
    'Documentazione economica utile (se già disponibile)',
    'Provvedimenti già emessi dal Tribunale'
  ),
  'metodo' => array(
    'Telefonata riservata o richiesta di richiamata',
    'Inquadramento dell\'area (famiglia / affidamento / eredità)',
    'Indicazione dei documenti utili',
    'Definizione del percorso successivo con trasparenza'
  ),
  'faq' => array(
    array(
      'question' => 'La prima chiamata è riservata?',
      'answer' => 'Sì. Nel primo contatto si chiedono solo dati generali; i dettagli personali si affrontano direttamente con il professionista.'
    ),
    array(
      'question' => 'Serve già un accordo tra i coniugi?',
      'answer' => 'No. Si può valutare sia un percorso consensuale sia, ove necessario, le tutele giudiziali più adatte al caso.'
    ),
    array(
      'question' => 'Dove si trova lo studio?',
      'answer' => 'A Roma, in Viale delle Medaglie d\'Oro 175. Orari estesi fino alle 20:30 nei giorni feriali.'
    )
  ),
  'related' => array(
    array('href' => '/articoli/diritto-di-famiglia/separazione-e-divorzio-a-roma-documenti-e-primi-passi.html', 'label' => 'Separazione e divorzio a Roma: documenti e primi passi'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli'),
    array('href' => '/articoli/diritto-di-famiglia.html', 'label' => 'Articoli di diritto di famiglia')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
