<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato recupero crediti Roma | Controversie e insoluti – Martinelli ASOR',
  'description' => 'Avvocato recupero crediti a Roma: insoluti, contratti e controversie per piccole imprese e privati. Appuntamento con l\'Avv. Domenico Martinelli. 06 86872978.',
  'keywords' => 'avvocato recupero crediti roma, recupero crediti roma, avvocato civilista imprese, avvocato martinelli',
  'canonical' => 'https://asor.info/avvocato-recupero-crediti-roma/',
  'h1' => 'Avvocato recupero crediti a Roma',
  'masthead' => 'Recupero crediti',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => 'Per insoluti, contratti non rispettati o controversie commerciali puoi rivolgerti all\'<strong>Avvocato Domenico Martinelli</strong> – ASOR. Assistenza a Roma per piccole imprese e privati.',
  'problema' => 'Un credito non pagato pesa su liquidità e organizzazione. Lo studio valuta documenti, tempi e strumenti concreti (stragiudiziali o giudiziali) per tutelare il credito in modo ordinato.',
  'per_chi' => 'Piccole imprese, professionisti e privati di Roma che devono recuperare un credito o gestire una controversia contrattuale.',
  'casi' => array(
    'Fatture e prestazioni non pagate',
    'Inadempimenti contrattuali',
    'Diffide e messa in mora',
    'Azioni monitorie e giudiziali',
    'Controversie tra privati e imprese'
  ),
  'documenti' => array(
    'Contratto, preventivo o ordine',
    'Fatture e prova delle prestazioni',
    'Corrispondenza con la controparte',
    'Estratti conto o quietanze'
  ),
  'metodo' => array(
    'Richiesta di contatto o appuntamento',
    'Inquadramento dell\'insoluto',
    'Verifica della documentazione',
    'Definizione del percorso di tutela'
  ),
  'faq' => array(
    array(
      'question' => 'Serve subito una causa?',
      'answer' => 'Non sempre. Spesso si valuta prima un percorso stragiudiziale; l\'azione giudiziale si considera quando è utile e sostenibile.'
    ),
    array(
      'question' => 'Potete seguire anche privati?',
      'answer' => 'Sì. L\'assistenza riguarda sia piccole imprese sia privati con crediti da tutelare.'
    ),
    array(
      'question' => 'Come contattare lo studio?',
      'answer' => 'Chiama il 06 86872978 oppure richiedi di essere ricontattato dalla pagina Contatti.'
    )
  ),
  'related' => array(
    array('href' => '/avvocato-diritto-civile-roma/', 'label' => 'Avvocato diritto civile Roma'),
    array('href' => '/avvocato-del-lavoro-roma/', 'label' => 'Avvocato del lavoro Roma'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli'),
    array('href' => '/articoli/diritto-civile/65-recuperare-un-credito-in-4-passi.html', 'label' => 'Recuperare un credito in 4 passi')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
