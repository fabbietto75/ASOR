<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato Roma | Avv. Domenico Martinelli – ASOR Studio Legale',
  'description' => 'Avvocato a Roma: Avv. Domenico Martinelli – ASOR. Assistenza legale per privati e famiglie in civile, famiglia, lavoro, sovraindebitamento e risarcimento. Chiama 06 86872978. Viale delle Medaglie d\'Oro 175.',
  'keywords' => 'avvocato Roma, avvocato a Roma, studio legale Roma, avvocato Domenico Martinelli, ASOR avvocati Roma, consulenza legale Roma, avvocato vicino a me Roma',
  'canonical' => 'https://asor.info/avvocato-roma/',
  'h1' => 'Avvocato Roma – Avv. Domenico Martinelli',
  'masthead' => 'Avvocato Roma',
  'cta_label' => 'Chiama l\'Avvocato Martinelli a Roma',
  'intro' => 'Cerchi un <strong>avvocato a Roma</strong>? L\'<strong>Avvocato Domenico Martinelli</strong> – ASOR Avvocati Solidali Riuniti offre assistenza legale chiara, concreta e tempestiva per privati, famiglie e lavoratori. Studio in <strong>Viale delle Medaglie d\'Oro 175, Roma</strong>. Telefono <a href="tel:+390686872978"><strong>06 86872978</strong></a>.',
  'problema' => 'Chi cerca “avvocato Roma” ha un problema concreto e spesso urgente: vuole un professionista affidabile, non un elenco generico. Questa pagina ti orienta sulle aree di assistenza e su come contattare subito lo studio.',
  'per_chi' => 'Persone e famiglie di Roma e provincia che cercano un avvocato per questioni civili, familiari, di lavoro, debiti, incidenti o risarcimento danni.',
  'casi' => array(
    'Avvocato diritto di famiglia Roma (separazione, divorzio, affidamento)',
    'Avvocato del lavoro Roma (licenziamento, stipendi, mobbing)',
    'Avvocato sovraindebitamento Roma (debiti, pignoramenti)',
    'Avvocato incidente stradale Roma (risarcimento danni)',
    'Avvocato malasanità e recupero crediti a Roma'
  ),
  'documenti' => array(
    'Documento di identità',
    'Atti o lettere già ricevute (licenziamento, pignoramento, CAI, ecc.)',
    'Contratti, buste paga o referti pertinenti'
  ),
  'metodo' => array(
    'Chiami il 06 86872978 oppure richiedi di essere ricontattato',
    'Indichi l\'area del problema (famiglia, lavoro, debiti, incidente…)',
    'Ricevi una prima valutazione e i documenti utili',
    'Se procedi, l\'Avvocato Martinelli e lo studio ti accompagnano nelle fasi successive'
  ),
  'faq' => array(
    array(
      'question' => 'Dove trovo un avvocato a Roma con orari serali?',
      'answer' => 'Lo studio ASOR dell\'Avvocato Domenico Martinelli riceve a Roma in Viale delle Medaglie d\'Oro 175. Orari: lunedì–venerdì 09:00–20:30 e sabato 09:00–13:00.'
    ),
    array(
      'question' => 'Posso parlare direttamente con l\'Avvocato Martinelli?',
      'answer' => 'Sì. Il primo contatto telefonico è il canale principale: 06 86872978. I dettagli riservati si affrontano a voce, non nel form online.'
    ),
    array(
      'question' => 'Quali aree legali coprite a Roma?',
      'answer' => 'Diritto civile, famiglia, lavoro, sovraindebitamento, incidenti stradali, malasanità e recupero crediti, con professionisti dedicati alle diverse aree.'
    ),
    array(
      'question' => 'ASOR è uno studio legale a Roma?',
      'answer' => 'Sì. ASOR (Avvocati Solidali Riuniti) è lo studio; l\'Avvocato Domenico Martinelli ne è il riferimento professionale.'
    )
  ),
  'related' => array(
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Pagina Avvocato Domenico Martinelli'),
    array('href' => '/avvocato-del-lavoro-roma/', 'label' => 'Avvocato del lavoro Roma'),
    array('href' => '/avvocato-diritto-famiglia-roma/', 'label' => 'Avvocato diritto di famiglia Roma'),
    array('href' => '/avvocato-sovraindebitamento-roma/', 'label' => 'Avvocato sovraindebitamento Roma'),
    array('href' => '/avvocato-incidenti-stradali-roma/', 'label' => 'Avvocato incidenti stradali Roma'),
    array('href' => '/contattaci.html', 'label' => 'Contatti e richiamata')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
