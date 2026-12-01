<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato del lavoro Roma | Licenziamento e mobbing – Martinelli ASOR',
  'description' => 'Avvocato del lavoro a Roma: licenziamento, stipendi non pagati, mobbing e vertenze. Valutazione del caso con l\'Avv. Domenico Martinelli. Chiama 06 86872978.',
  'keywords' => 'avvocato del lavoro roma, avvocato licenziamento roma, mobbing roma, avvocato martinelli',
  'canonical' => 'https://asor.info/avvocato-del-lavoro-roma/',
  'h1' => 'Avvocato del lavoro a Roma',
  'masthead' => 'Diritto del lavoro',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => 'Se hai subito un licenziamento, non ricevi lo stipendio o vivi una situazione di mobbing, puoi contattare l\'<strong>Avvocato Domenico Martinelli</strong> – ASOR. Assistenza concreta a Roma, con tempi di risposta rapidi.',
  'problema' => 'Nelle controversie di lavoro i termini sono spesso stretti. Una valutazione tempestiva aiuta a capire se e come agire, quali documenti servono e quali tutele sono realisticamente perseguibili.',
  'per_chi' => 'Lavoratori dipendenti, collaboratori e chi cerca una valutazione chiara del proprio caso a Roma, senza linguaggio giuridico confuso.',
  'casi' => array(
    'Licenziamento e impugnazione',
    'Stipendi e competenze non pagate',
    'Mobbing e demansionamento',
    'Vertenze contro il datore di lavoro',
    'TFR e fine rapporto'
  ),
  'documenti' => array(
    'Lettera di licenziamento o comunicazioni aziendali',
    'Buste paga e contratto di lavoro',
    'Corrispondenza email / messaggi pertinenti',
    'Eventuali certificati medici o denunce già presentate'
  ),
  'metodo' => array(
    'Chiami lo studio o chiedi di essere ricontattato',
    'Indichi l\'area (licenziamento, stipendi, mobbing)',
    'Ricevi indicazioni sui documenti e sui tempi',
    'Si valuta insieme il percorso più coerente'
  ),
  'faq' => array(
    array(
      'question' => 'Dopo un licenziamento quanto tempo ho?',
      'answer' => 'I termini possono essere molto brevi. È consigliabile chiamare subito per una prima verifica, anche solo con le informazioni essenziali.'
    ),
    array(
      'question' => 'Devo descrivere tutto per iscritto nel modulo?',
      'answer' => 'No. Basta l\'area generale della richiesta: i dettagli riservati si affrontano a voce con il professionista.'
    ),
    array(
      'question' => 'Posso chiamare la sera?',
      'answer' => 'Sì, fino alle 20:30 dal lunedì al venerdì. Sabato mattina 09:00–13:00.'
    )
  ),
  'related' => array(
    array('href' => '/articoli/lavoro/cosa-fare-dopo-un-licenziamento-a-roma.html', 'label' => 'Cosa fare dopo un licenziamento a Roma'),
    array('href' => '/articoli/lavoro/stipendio-non-pagato-cosa-fare-a-roma.html', 'label' => 'Stipendio non pagato a Roma'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli'),
    array('href' => '/articoli/lavoro.html', 'label' => 'Articoli di diritto del lavoro')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
