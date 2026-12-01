<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato malasanità Roma | Errata diagnosi e risarcimento – Martinelli ASOR',
  'description' => 'Avvocato malasanità a Roma: errata diagnosi, responsabilità medica e danni da trasfusione. Primo confronto con l\'Avv. Domenico Martinelli. 06 86872978.',
  'keywords' => 'avvocato malasanità roma, avvocato responsabilità medica roma, errata diagnosi, avvocato martinelli',
  'canonical' => 'https://asor.info/avvocato-malasanita-roma/',
  'h1' => 'Avvocato malasanità a Roma',
  'masthead' => 'Malasanità',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => 'Per casi di malasanità, errata diagnosi o danni da trasfusione puoi richiedere un primo confronto con l\'<strong>Avvocato Domenico Martinelli</strong> – ASOR Avvocati Solidali Riuniti, a Roma.',
  'problema' => 'Le controversie mediche sono complesse e richiedono documentazione clinica accurata. Lo studio orienta sulla raccolta degli atti e sulla valutazione preliminare del caso, con trasparenza e senza promesse di risultato.',
  'per_chi' => 'Persone danneggiate e familiari che sospettano un errore sanitario e cercano un confronto chiaro e riservato.',
  'casi' => array(
    'Sospetta malpratica medica',
    'Errata o ritardata diagnosi',
    'Danni da trasfusione',
    'Richiesta di documentazione sanitaria',
    'Orientamento su perizie medico-legali'
  ),
  'documenti' => array(
    'Cartelle cliniche e referti',
    'Prescrizioni e esami eseguiti',
    'Documentazione delle spese sostenute',
    'Cronologia degli eventi (anche sintetica)'
  ),
  'metodo' => array(
    'Primo contatto telefonico riservato',
    'Indicazione dell\'area (malasanità / diagnosi / trasfusione)',
    'Elenco dei documenti clinici utili',
    'Valutazione preliminare e passi successivi'
  ),
  'faq' => array(
    array(
      'question' => 'Devo già avere una perizia per chiamare?',
      'answer' => 'No. Il primo confronto serve proprio a capire quali documenti e quali valutazioni tecniche possono essere utili.'
    ),
    array(
      'question' => 'Il caso viene trattato con riservatezza?',
      'answer' => 'Sì. Nel modulo online si indica solo l\'area generale; i dettagli sanitari si affrontano direttamente con il professionista.'
    ),
    array(
      'question' => 'Dove si trova lo studio?',
      'answer' => 'Roma, Viale delle Medaglie d\'Oro 175. Telefono 06 86872978.'
    )
  ),
  'related' => array(
    array('href' => '/articoli/diritto-civile/77-risarcimento-del-danno-per-errata-diagnosi-2.html', 'label' => 'Articolo: risarcimento del danno per errata diagnosi'),
    array('href' => '/avvocato-incidenti-stradali-roma/', 'label' => 'Avvocato incidenti stradali Roma'),
    array('href' => '/avvocato-diritto-civile-roma/', 'label' => 'Avvocato diritto civile Roma'),
    array('href' => '/lo-studio/partners-aira.html', 'label' => 'Partners ASOR'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
