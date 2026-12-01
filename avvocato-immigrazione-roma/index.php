<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato immigrazione Roma | Permesso di soggiorno e ricongiungimento – ASOR',
  'description' => 'Immigrazione a Roma: permessi di soggiorno, rinnovi, ricongiungimento familiare e ricorsi contro i dinieghi. Primo confronto con ASOR – Avv. Domenico Martinelli. 06 86872978.',
  'keywords' => 'avvocato immigrazione roma, permesso di soggiorno, rinnovo permesso, ricongiungimento familiare, ricorso diniego, ASOR',
  'canonical' => 'https://asor.info/avvocato-immigrazione-roma/',
  'h1' => 'Avvocato immigrazione a Roma',
  'masthead' => 'Immigrazione',
  'cta_label' => 'Chiama ASOR',
  'intro' => 'Per <strong>permessi di soggiorno</strong>, rinnovi, conversioni e <strong>ricongiungimento familiare</strong> puoi richiedere un primo confronto con <strong>ASOR Avvocati Solidali Riuniti</strong>, a Roma, per orientarti tra le pratiche e le scadenze.',
  'problema' => 'Le procedure dell\'immigrazione hanno scadenze rigide, moduli diversi per ogni tipo di permesso e passaggi tra Questura, Prefettura e Sportello Unico. Un ritardo o un documento mancante può portare a un rifiuto. Lo studio aiuta a preparare correttamente la pratica e, in caso di diniego o revoca, a valutare il ricorso nei termini previsti.',
  'per_chi' => 'Cittadini stranieri che vivono o lavorano in Italia, le loro famiglie e i datori di lavoro che devono gestire una pratica di soggiorno.',
  'casi' => array(
    'Rilascio e rinnovo del permesso di soggiorno',
    'Conversione del permesso (studio, lavoro, famiglia)',
    'Ricongiungimento familiare',
    'Permesso di soggiorno UE per soggiornanti di lungo periodo',
    'Diniego, revoca o mancato rinnovo e possibile ricorso'
  ),
  'documenti' => array(
    'Passaporto e permesso di soggiorno (anche scaduto)',
    'Ricevute di presentazione delle domande',
    'Contratto di lavoro, buste paga o dichiarazione dei redditi',
    'Documentazione sull\'alloggio',
    'Eventuali provvedimenti ricevuti da Questura o Prefettura'
  ),
  'metodo' => array(
    'Primo contatto telefonico riservato',
    'Indicazione della pratica e delle scadenze',
    'Elenco dei documenti necessari per il tuo caso',
    'Valutazione preliminare e passi successivi'
  ),
  'faq' => array(
    array(
      'question' => 'Ho ricevuto un diniego: quanto tempo ho per reagire?',
      'answer' => 'I termini per il ricorso sono brevi e dipendono dal tipo di provvedimento: è importante chiamare subito, portando il documento ricevuto.'
    ),
    array(
      'question' => 'Il permesso è scaduto: posso ancora rinnovarlo?',
      'answer' => 'Dipende da quanto tempo è passato e dal motivo del ritardo. Nel primo confronto si valuta la situazione concreta.'
    ),
    array(
      'question' => 'Dove si trova lo studio?',
      'answer' => 'Roma, Viale delle Medaglie d\'Oro 175. Telefono 06 86872978.'
    )
  ),
  'related' => array(
    array('href' => '/avvocato-cittadinanza-roma/', 'label' => 'Avvocato cittadinanza Roma'),
    array('href' => '/avvocato-del-lavoro-roma/', 'label' => 'Avvocato del lavoro Roma'),
    array('href' => '/avvocato-diritto-famiglia-roma/', 'label' => 'Avvocato diritto di famiglia Roma'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
