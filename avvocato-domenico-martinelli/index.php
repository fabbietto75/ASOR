<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato Domenico Martinelli Roma | ASOR Avvocati Solidali Riuniti',
  'description' => 'Avvocato Domenico Martinelli a Roma – ASOR Avvocati Solidali Riuniti. Assistenza legale chiara e tempestiva in civile, famiglia, lavoro, sovraindebitamento e risarcimento. 06 86872978.',
  'keywords' => 'avvocato domenico martinelli, avvocato martinelli roma, asor avvocati solidali riuniti, studio legale roma',
  'canonical' => 'https://asor.info/avvocato-domenico-martinelli/',
  'h1' => 'A.SO.R Avvocati Solidali Riuniti',
  'h1_brand' => true,
  'masthead' => 'Avv. Domenico Martinelli',
  'cta_label' => 'Chiama ASOR',
  'intro' => 'L\'<strong>Avvocato Domenico Martinelli</strong> guida lo studio <strong>ASOR – Avvocati Solidali Riuniti</strong> a Roma. Posizionamento chiaro: assistenza legale concreta e tempestiva per privati, famiglie e lavoratori. Esperienza trentennale, orari estesi e contatto telefonico diretto.',
  'problema' => 'Chi cerca un avvocato non vuole un elenco generico di materie: vuole una persona affidabile, un metodo trasparente e sapere cosa succede dopo la telefonata. Questa pagina presenta il professionista, lo studio e il percorso di primo contatto.',
  'per_chi' => 'Persone di Roma e dintorni con un problema legale concreto — spesso urgente — che preferiscono parlare con un referente chiaro, senza linguaggio giuridico confuso.',
  'casi' => array(
    'Diritto civile e controversie patrimoniali',
    'Diritto di famiglia (separazione, divorzio, affidamento)',
    'Diritto del lavoro (licenziamento, stipendi, mobbing)',
    'Sovraindebitamento e pignoramenti',
    'Incidenti stradali e risarcimento danni',
    'Malasanità e recupero crediti'
  ),
  'documenti' => array(
    'Documento di identità',
    'Atti o comunicazioni già ricevute (se presenti)',
    'Contratti o referti pertinenti all\'area del problema'
  ),
  'metodo' => array(
    'Chiami il 06 86872978 oppure richiedi di essere ricontattato',
    'Indichi solo l\'area generale del problema',
    'Ricevi una prima valutazione e le indicazioni sui documenti',
    'Se procedi, un referente accompagna le fasi successive con chiarezza su tempi e costi'
  ),
  'faq' => array(
    array(
      'question' => 'ASOR e Avvocato Martinelli sono la stessa realtà?',
      'answer' => 'ASOR (Avvocati Solidali Riuniti) è lo studio; l\'Avvocato Domenico Martinelli ne è il riferimento professionale. La comunicazione unisce marchio e persona per maggiore chiarezza e fiducia.'
    ),
    array(
      'question' => 'Dove si trova lo studio?',
      'answer' => 'Viale delle Medaglie d\'Oro 175, 00136 Roma. Telefono 06 86872978. Orari: lun–ven 09:00–20:30, sab 09:00–13:00.'
    ),
    array(
      'question' => 'Posso scrivere dettagli molto riservati nel modulo online?',
      'answer' => 'Meglio indicare solo l\'area generale. I dettagli riservati si affrontano direttamente con il professionista, nel rispetto della privacy.'
    )
  ),
  'related' => array(
    array('href' => '/avvocato-diritto-famiglia-roma/', 'label' => 'Avvocato diritto di famiglia Roma'),
    array('href' => '/avvocato-del-lavoro-roma/', 'label' => 'Avvocato del lavoro Roma'),
    array('href' => '/avvocato-sovraindebitamento-roma/', 'label' => 'Avvocato sovraindebitamento Roma'),
    array('href' => '/avvocato-incidenti-stradali-roma/', 'label' => 'Avvocato incidenti stradali Roma'),
    array('href' => '/chi-siamo.html', 'label' => 'Chi siamo'),
    array('href' => '/contattaci.html', 'label' => 'Contatti')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
