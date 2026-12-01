<?php
require_once dirname(__DIR__) . '/includes/asor-root.php';

$asor_landing = array(
  'title' => 'Avvocato sovraindebitamento Roma | Debiti e pignoramenti – Martinelli ASOR',
  'description' => 'Avvocato sovraindebitamento a Roma: rate non sostenibili, pignoramenti e procedure per privati e famiglie. Contatta l\'Avv. Domenico Martinelli. 06 86872978.',
  'keywords' => 'avvocato sovraindebitamento roma, esdebitazione roma, pignoramento roma, avvocato martinelli',
  'canonical' => 'https://asor.info/avvocato-sovraindebitamento-roma/',
  'h1' => 'Avvocato sovraindebitamento a Roma',
  'masthead' => 'Sovraindebitamento',
  'cta_label' => 'Chiama l\'Avvocato Martinelli',
  'intro' => 'Debiti, rate insostenibili o pignoramenti? L\'<strong>Avvocato Domenico Martinelli</strong> – ASOR Avvocati Solidali Riuniti offre assistenza sul sovraindebitamento a Roma, con approccio chiaro e concreto.',
  'problema' => 'Quando i debiti diventano ingestibili, serve capire se esistono percorsi di ristrutturazione o esdebitazione coerenti con la propria situazione. Lo studio valuta il quadro complessivo e spiega i passi successivi senza promesse di esito.',
  'per_chi' => 'Privati e famiglie di Roma in difficoltà economica, debitori con più creditori, persone esposte a pignoramenti o esecuzioni.',
  'casi' => array(
    'Sovraindebitamento del consumatore',
    'Rate e finanziamenti non più sostenibili',
    'Pignoramenti e esecuzioni forzate',
    'Sovraindebitamento familiare',
    'Orientamento su esdebitazione e piani di rientro'
  ),
  'documenti' => array(
    'Elenco dei debiti e dei creditori (anche approssimativo)',
    'Estratti conto e contratti di finanziamento',
    'Avvisi di pignoramento o atti giudiziari',
    'Documenti di reddito e situazione familiare'
  ),
  'metodo' => array(
    'Richiesta urgente di contatto telefonico',
    'Inquadramento della situazione debitoria in termini generali',
    'Raccolta ordinata dei documenti essenziali',
    'Definizione del percorso più adatto al caso concreto'
  ),
  'faq' => array(
    array(
      'question' => 'Il sovraindebitamento è solo per le imprese?',
      'answer' => 'No. Esistono percorsi pensati anche per privati e famiglie consumatrici, da valutare caso per caso.'
    ),
    array(
      'question' => 'Se ho un pignoramento in corso posso comunque chiamare?',
      'answer' => 'Sì. È utile farlo quanto prima, così da verificare tempestivamente le opzioni concrete.'
    ),
    array(
      'question' => 'Dove ricevete?',
      'answer' => 'A Roma, Viale delle Medaglie d\'Oro 175. È possibile anche un primo confronto telefonico.'
    )
  ),
  'related' => array(
    array('href' => '/articoli/sovraindebitamento/come-funziona-il-sovraindebitamento-per-un-privato-a-roma.html', 'label' => 'Come funziona il sovraindebitamento per un privato a Roma'),
    array('href' => '/avvocato-domenico-martinelli/', 'label' => 'Avvocato Domenico Martinelli'),
    array('href' => '/articoli/sovraindebitamento.html', 'label' => 'Articoli sul sovraindebitamento')
  )
);

include ASOR_SITE_ROOT . '/includes/asor-seo-landing-render.php';
