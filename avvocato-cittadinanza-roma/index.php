<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato cittadinanza italiana Roma | Residenza, matrimonio, discendenza – ASOR',
  'description' => 'Cittadinanza italiana a Roma: richiesta per residenza, matrimonio o discendenza, documenti e ricorsi. Primo confronto con ASOR – Avv. Domenico Martinelli. 06 86872978.',
  'keywords' => 'avvocato cittadinanza roma, cittadinanza italiana, cittadinanza per matrimonio, cittadinanza per residenza, cittadinanza iure sanguinis, ASOR',
  'canonical' => 'https://asor.info/avvocato-cittadinanza-roma/',
  'h1' => 'Avvocato cittadinanza italiana a Roma',
  'masthead' => 'Cittadinanza',
  'cta_label' => 'Chiama ASOR',
  'intro' => 'Per la richiesta della <strong>cittadinanza italiana</strong> per residenza, matrimonio o discendenza puoi richiedere un primo confronto con <strong>ASOR Avvocati Solidali Riuniti</strong>, a Roma: verifichiamo insieme i requisiti, i documenti e la strada più adatta al tuo caso.',
  'problema' => 'Le pratiche di cittadinanza richiedono requisiti precisi, documenti tradotti e legalizzati e tempi spesso lunghi. Le regole, in particolare per la cittadinanza per discendenza, sono state modificate di recente. Lo studio aiuta a capire se i requisiti ci sono, a preparare la documentazione e, quando necessario, a valutare un ricorso contro ritardi o dinieghi.',
  'per_chi' => 'Cittadini stranieri residenti in Italia, coniugi di cittadini italiani e discendenti di italiani che vogliono avviare o sbloccare una pratica di cittadinanza.',
  'casi' => array(
    'Cittadinanza per residenza',
    'Cittadinanza per matrimonio o unione civile',
    'Cittadinanza per discendenza (iure sanguinis)',
    'Pratica ferma oltre i tempi previsti',
    'Diniego della domanda e possibile ricorso'
  ),
  'documenti' => array(
    'Documento d\'identità e permesso di soggiorno',
    'Certificato di nascita e, se sposato/a, di matrimonio',
    'Certificato penale del Paese d\'origine',
    'Documentazione su residenza e redditi',
    'Eventuali comunicazioni ricevute dalla Prefettura o dal Consolato'
  ),
  'metodo' => array(
    'Primo contatto telefonico riservato',
    'Indicazione del tipo di cittadinanza richiesta',
    'Elenco dei documenti necessari per il tuo caso',
    'Valutazione preliminare e passi successivi'
  ),
  'faq' => array(
    array(
      'question' => 'Posso chiamare anche se la domanda è già stata presentata?',
      'answer' => 'Sì. Si può valutare lo stato della pratica e, se i tempi sono stati superati o è arrivato un diniego, quali strade sono possibili.'
    ),
    array(
      'question' => 'I documenti stranieri vanno tradotti?',
      'answer' => 'Di norma sì: servono traduzione e legalizzazione o apostille. Nel primo confronto si indica cosa serve per il tuo Paese.'
    ),
    array(
      'question' => 'Dove si trova lo studio?',
      'answer' => 'Roma, Viale delle Medaglie d\'Oro 175. Telefono 06 86872978.'
    )
  ),
  'related' => array(
    array('href' => '/avvocato-immigrazione-roma/', 'label' => 'Avvocato immigrazione Roma'),
    array('href' => '/avvocato-diritto-famiglia-roma/', 'label' => 'Avvocato diritto di famiglia Roma'),
    array('href' => '/avvocato-diritto-civile-roma/', 'label' => 'Avvocato diritto civile Roma'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
