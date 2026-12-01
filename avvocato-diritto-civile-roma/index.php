<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato diritto civile Roma | Avv. Domenico Martinelli – ASOR',
  'description' => 'Avvocato diritto civile a Roma: contratti, eredità, controversie e tutela patrimoniale con l\'Avv. Domenico Martinelli – ASOR. Chiama 06 86872978.',
  'keywords' => 'avvocato diritto civile roma, avvocato civilista roma, avvocato martinelli, asor',
  'canonical' => 'https://asor.info/avvocato-diritto-civile-roma/',
  'h1' => 'Avvocato diritto civile a Roma',
  'masthead' => 'Diritto civile',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => '<strong>Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti</strong> offre assistenza in diritto civile a Roma per privati, famiglie e piccole imprese. Esperienza trentennale, chiarezza sul percorso e risposta tempestiva.',
  'problema' => 'Quando nasce una controversia civile, tempi e documenti contano. Lo studio valuta la situazione concreta e indica le azioni più coerenti: dalla trattativa stragiudiziale all\'eventuale tutela giudiziale.',
  'per_chi' => 'Privati e famiglie di Roma e provincia; persone coinvolte in controversie contrattuali, ereditarie o patrimoniali; chi cerca un referente chiaro e raggiungibile anche negli orari serali.',
  'casi' => array(
    'Controversie contrattuali e inadempimenti',
    'Successioni, eredità e divisioni',
    'Contenziosi tra privati',
    'Tutela di diritti patrimoniali',
    'Assistenza stragiudiziale e giudiziale'
  ),
  'documenti' => array(
    'Contratti, scritture private o corrispondenza rilevante',
    'Documenti di identità e codice fiscale',
    'Atti notarili o sentenze già esistenti',
    'Prove di pagamento, bollette, estratti conto se pertinenti'
  ),
  'metodo' => array(
    'Chiami o richiedi di essere ricontattato',
    'Descrivi l\'area generale del problema (i dettagli riservati si affrontano a voce)',
    'Ricevi una prima valutazione e le indicazioni sui documenti utili',
    'Se procedi, un referente accompagna le fasi successive'
  ),
  'faq' => array(
    array(
      'question' => 'Devo già avere tutti i documenti per la prima chiamata?',
      'answer' => 'No. Per il primo contatto basta indicare l\'area del problema. I documenti utili verranno richiesti dopo, in modo ordinato.'
    ),
    array(
      'question' => 'Lo studio è a Roma?',
      'answer' => 'Sì. Lo studio si trova in Viale delle Medaglie d\'Oro 175, Roma. È possibile anche un primo confronto telefonico.'
    ),
    array(
      'question' => 'Posso chiamare dopo il lavoro?',
      'answer' => 'Sì. Orari: lunedì–venerdì 09:00–20:30 e sabato 09:00–13:00.'
    )
  ),
  'related' => array(
    array('href' => '/avvocato-diritto-famiglia-roma/', 'label' => 'Avvocato diritto di famiglia Roma'),
    array('href' => '/avvocato-recupero-crediti-roma/', 'label' => 'Avvocato recupero crediti Roma'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli'),
    array('href' => '/articoli/diritto-civile.html', 'label' => 'Articoli di diritto civile')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
