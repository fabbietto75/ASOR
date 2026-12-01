<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato incidente stradale Roma | Risarcimento danni – Martinelli ASOR',
  'description' => 'Avvocato incidente stradale a Roma: risarcimento danni, gestione assicurativa e tutela del danneggiato. Chiama l\'Avv. Domenico Martinelli: 06 86872978.',
  'keywords' => 'avvocato incidente stradale roma, avvocato risarcimento danni roma, infortunistica stradale, avvocato martinelli',
  'canonical' => 'https://asor.info/avvocato-incidenti-stradali-roma/',
  'h1' => 'Avvocato incidenti stradali a Roma',
  'masthead' => 'Incidenti stradali',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => 'Dopo un incidente stradale puoi contattare subito l\'<strong>Avvocato Domenico Martinelli</strong> – ASOR. Assistenza per risarcimento danni e gestione del rapporto con le assicurazioni, a Roma.',
  'problema' => 'Dopo un sinistro è facile sentirsi disorientati tra CAI, perizie e proposte assicurative. Lo studio aiuta a ordinare i documenti e a valutare le tutele più coerenti con il caso.',
  'per_chi' => 'Vittime di incidenti stradali, pedoni, ciclisti, motociclisti e automobilisti danneggiati che cercano un referente chiaro e raggiungibile.',
  'casi' => array(
    'Sinistro con lesioni personali',
    'Sinistro con soli danni materiali',
    'Gestione della pratica assicurativa',
    'Contestazione di proposte di liquidazione',
    'Casi complessi e responsabilità contestata'
  ),
  'documenti' => array(
    'Modulo CAI / verbale / denuncia',
    'Documentazione fotografica del sinistro',
    'Referti medici e spese sostenute',
    'Polizza e comunicazioni assicurative'
  ),
  'metodo' => array(
    'Chiamata immediata allo studio',
    'Inquadramento dell\'incidente in termini generali',
    'Indicazione dei documenti da raccogliere',
    'Gestione successiva della pratica con un referente'
  ),
  'faq' => array(
    array(
      'question' => 'Devo accettare subito l\'offerta dell\'assicurazione?',
      'answer' => 'Meglio non firmare nulla di definitivo senza una valutazione. Una telefonata tempestiva aiuta a evitare scelte premature.'
    ),
    array(
      'question' => 'Assistite anche in caso di soli danni al veicolo?',
      'answer' => 'Sì. Lo studio segue sia i sinistri con lesioni sia quelli con soli danni materiali.'
    ),
    array(
      'question' => 'Qual è il numero da chiamare?',
      'answer' => '06 86872978. Orari: lun–ven 09:00–20:30, sab 09:00–13:00.'
    )
  ),
  'related' => array(
    array('href' => '/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.html', 'label' => 'Cosa fare dopo un incidente stradale a Roma'),
    array('href' => '/servizi/sinistro-stradale-solo-danni.html', 'label' => 'Sinistro stradale solo danni'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
