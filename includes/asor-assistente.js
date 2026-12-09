/**
 * ASOR – Assistente virtuale (dicembre 2026, Cavalieri Design) – versione 2
 * Pulsante in basso a destra con 60 domande e risposte su studio, servizi e articoli,
 * ricerca che tollera errori di battitura e sinonimi, ricerca in tutti gli articoli
 * del sito e saluto automatico con le domande della pagina in cui ci si trova.
 *
 * Funziona senza server e senza intelligenza artificiale: cerca nelle domande e
 * nell'indice degli articoli qui sotto. Non invia né salva ciò che l'utente scrive
 * (ricorda solo, per la visita in corso, se il saluto è già stato mostrato).
 *
 * Per modificare domande, risposte o collegamenti: elenco FAQ.
 * I collegamenti si scrivono come sul sito vero (es. '/contattaci.html').
 * L'elenco INDICE (articoli e pagine) si rigenera con scripts/asor-assistente-indice.py
 */
(function () {
  'use strict';
  if (window.__asorAssistente) return;
  window.__asorAssistente = true;

  /* ---------- Impostazioni ---------- */
  var me = document.currentScript || document.querySelector('script[src*="asor-assistente.js"]');
  var src = me ? me.getAttribute('src') || '' : '';
  var BASE = src.split('/includes/')[0] || '';            // '' sul sito vero, '/ASOR' sull'anteprima GitHub
  if (/^https?:/.test(BASE)) BASE = BASE.replace(/^https?:\/\/[^/]+/, '');
  var STATIC = BASE !== '';                                // anteprima: le pagine sono .html
  var WA = ((me && me.getAttribute('data-wa')) || '').replace(/\D/g, '');
  var TEL = '+390686872978', TEL_TXT = '06 86872978', MAIL = 'asor@asor.info';
  var SALUTO_DOPO_MS = 7000;                               // dopo quanto compare il fumetto "Posso aiutarti?"

  function url(p) {
    if (/^(https?:|tel:|mailto:|#)/.test(p)) return p;
    if (STATIC) p = p.replace(/\.php(?=$|[?#])/, '.html');
    return BASE + p;
  }

  /* ---------- 60 domande e risposte ---------- */
  var L = function (t, h) { return { t: t, h: h }; };
  var CONTATTI = [L('Chiama ' + TEL_TXT, 'tel:' + TEL), L('Richiedi di essere ricontattato', '/contattaci.html')];

  var FAQ = [
    { c: 'studio', q: 'Che cos’è ASOR?', k: 'asor cos chi siete studio avvocati solidali riuniti associazione',
      a: 'A.SO.R – Avvocati Solidali Riuniti è uno studio legale di Roma che si ispira a principi di solidarietà sociale: analizza la situazione di ogni persona per trovare la soluzione più adatta, in ambito stragiudiziale e giudiziale.',
      l: [L('Chi siamo', '/chi-siamo.html'), L('Come funziona', '/funzionamento.html')] },
    { c: 'studio', q: 'Chi è l’Avvocato Domenico Martinelli?', k: 'martinelli domenico avvocato chi titolare',
      a: 'L’Avv. Domenico Martinelli guida lo studio ASOR a Roma, con un’esperienza trentennale. Si avvale di avvocati, medici legali e specialisti che hanno sottoscritto il codice etico dello studio.',
      l: [L('Avv. Domenico Martinelli', '/avvocato-domenico-martinelli/'), L('Gli avvocati', '/lo-studio/avvocati.html'), L('Codice etico', '/funzionamento/codice-etico.html'), L('Profilo LinkedIn', 'https://www.linkedin.com/in/domenico-martinelli-98b375bb/')] },
    { c: 'studio', q: 'Dove si trova lo studio?', k: 'dove indirizzo sede sedi studio roma viale medaglie oro avezzano carsoli come arrivare',
      a: 'Lo studio si trova a Roma, in Viale delle Medaglie d’Oro 175 (00136). Ci sono anche sedi zonali, ad esempio ad Avezzano e Carsoli.',
      l: [L('Sedi operative', '/lo-studio/sedi-operative.html'), L('Apri in Google Maps', 'https://www.google.com/maps/search/?api=1&query=Viale+delle+Medaglie+d%27Oro+175+Roma')] },
    { c: 'studio', q: 'Quali sono gli orari?', k: 'orari orario aperti quando sabato apertura',
      a: 'Dal lunedì al venerdì dalle 9:00 alle 20:30, il sabato dalle 9:00 alle 13:00.',
      l: CONTATTI },
    { c: 'contatti', q: 'Come posso contattarvi?', k: 'contatto contattare telefono numero chiamare email mail scrivere',
      a: 'Puoi chiamare lo ' + TEL_TXT + ', scrivere a ' + MAIL + ' oppure compilare il modulo “Richiedi di essere ricontattato”: verrai richiamato nella fascia oraria che preferisci.',
      l: [L('Chiama ' + TEL_TXT, 'tel:' + TEL), L('Scrivi una email', 'mailto:' + MAIL), L('Modulo contatti', '/contattaci.html')] },
    { c: 'contatti', q: 'Come funziona il primo contatto?', k: 'primo contatto funziona appuntamento consulenza iniziare come si fa procedura',
      a: 'Ci racconti in breve l’area del problema (al telefono, via email o con il modulo). Un professionista ti ricontatta, ti dice quali documenti servono e valuta con te i passi successivi.',
      l: [L('Primo contatto', '/funzionamento.html')].concat(CONTATTI) },
    { c: 'contatti', q: 'Il primo contatto ha un costo?', k: 'costo costa prezzo gratis gratuito pagare tariffe parcella quanto',
      a: 'Il primo contatto è senza impegno: serve a capire la tua situazione. Se poi decidi di affidare l’incarico, modalità e costi ti vengono spiegati con chiarezza dal professionista prima di iniziare.',
      l: CONTATTI },
    { c: 'contatti', q: 'Posso essere richiamato?', k: 'richiamare richiamata ricontattato richiamami modulo form',
      a: 'Sì. Compila il modulo con nome, email, area del problema e la fascia oraria che preferisci. Non serve scrivere dettagli riservati.',
      l: [L('Richiedi di essere ricontattato', '/contattaci.html')] },
    { c: 'contatti', q: 'Posso scrivervi su WhatsApp?', k: 'whatsapp whats app messaggio chat',
      a: WA ? 'Sì, puoi scriverci su WhatsApp: indica solo l’area del problema e quando preferisci essere ricontattato.'
            : 'Per ora il modo più rapido è la telefonata allo ' + TEL_TXT + ' oppure il modulo di richiamata.',
      l: WA ? [L('Scrivi su WhatsApp', 'https://wa.me/' + WA + '?text=' + encodeURIComponent('Buongiorno, vorrei un primo contatto con lo studio ASOR.'))].concat(CONTATTI) : CONTATTI },
    { c: 'aree', q: 'Di cosa vi occupate?', k: 'aree servizi materie occupate fate settori specializzazioni',
      a: 'Diritto civile, diritto del lavoro, diritto di famiglia, sovraindebitamento, incidenti stradali, malasanità, recupero crediti, cittadinanza e immigrazione.',
      l: [L('Diritto civile', '/avvocato-diritto-civile-roma/'), L('Lavoro', '/avvocato-del-lavoro-roma/'), L('Famiglia', '/avvocato-diritto-famiglia-roma/'), L('Sovraindebitamento', '/avvocato-sovraindebitamento-roma/'), L('Incidenti stradali', '/avvocato-incidenti-stradali-roma/'), L('Malasanità', '/avvocato-malasanita-roma/'), L('Cittadinanza', '/avvocato-cittadinanza-roma/'), L('Immigrazione', '/avvocato-immigrazione-roma/')] },
    { c: 'strada', q: 'Ho avuto un incidente stradale: cosa devo fare?', k: 'incidente stradale sinistro auto moto scontro tamponamento investito pedone assicurazione cid constatazione risarcimento danni',
      a: 'Metti al sicuro te e gli altri, chiama i soccorsi se ci sono feriti, raccogli dati dei veicoli, testimoni e foto, e conserva referti e ricevute. La guida spiega i passi uno per uno.',
      l: [L('Cosa fare dopo un incidente', '/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.html'), L('Avvocato incidenti stradali', '/avvocato-incidenti-stradali-roma/'), L('Sinistro con soli danni', '/servizi/sinistro-stradale-solo-danni.html')] },
    { c: 'strada', q: 'Posso chiedere i danni per una buca in strada?', k: 'buca buche strada manto stradale comune gestore caduta',
      a: 'In molti casi sì: il gestore della strada può essere responsabile dei danni causati da buche non segnalate. Conta documentare subito il punto, i danni e le cure.',
      l: [L('Risarcimento per buche stradali', '/articoli/infortunistica-stradale/91-risarcimento-per-buche-stradali-quando-e-possibile-e-come-chiederlo.html'), L('Quando la colpa è del gestore', '/articoli/normativa/47-buche-stradali-quando-la-colpa-e-del-gestore.html')] },
    { c: 'salute', q: 'Penso di aver subito un errore medico', k: 'malasanita errore medico medica diagnosi errata sbagliata ospedale intervento chirurgico trasfusione responsabilita sanitaria',
      a: 'Si parte dalla documentazione: cartelle cliniche, referti ed esami. Lo studio ti aiuta a capire cosa raccogliere e valuta il caso con il supporto di medici legali.',
      l: [L('Avvocato malasanità', '/avvocato-malasanita-roma/'), L('Danno da errata diagnosi', '/articoli/diritto-civile/77-risarcimento-del-danno-per-errata-diagnosi-2.html')] },
    { c: 'lavoro', q: 'Sono stato licenziato: cosa faccio?', k: 'licenziato licenziamento lettera impugnare impugnazione giusta causa 60 giorni lavoro',
      a: 'Non aspettare: per contestare un licenziamento ci sono termini brevi. Conserva la lettera e il contratto e chiedi subito una valutazione.',
      l: [L('Cosa fare dopo un licenziamento', '/articoli/lavoro/cosa-fare-dopo-un-licenziamento-a-roma.html'), L('Avvocato del lavoro', '/avvocato-del-lavoro-roma/')] },
    { c: 'lavoro', q: 'Il datore di lavoro non mi paga lo stipendio', k: 'stipendio non pagato busta paga retribuzione arretrati datore vertenza',
      a: 'Raccogli contratto, buste paga ed estratti conto. Si può partire da una richiesta formale e, se serve, da una vertenza.',
      l: [L('Stipendio non pagato', '/articoli/lavoro/stipendio-non-pagato-cosa-fare-a-roma.html'), L('Vertenza contro il datore di lavoro', '/articoli/lavoro/69-vertenza-sindacale-contro-il-datore-di-lavoro-quando-farla-tempi-e-costi.html')] },
    { c: 'lavoro', q: 'Subisco mobbing sul lavoro', k: 'mobbing vessazioni demansionamento capo colleghi stress lavoro',
      a: 'È importante annotare episodi, date e testimoni e conservare email o messaggi. La guida spiega come difendersi.',
      l: [L('Mobbing sul lavoro', '/articoli/lavoro/73-mobbing-sul-lavoro-cos-e-come-difendersi-e-farsi-risarcire.html'), L('Avvocato del lavoro', '/avvocato-del-lavoro-roma/')] },
    { c: 'lavoro', q: 'Come si calcola il TFR?', k: 'tfr liquidazione trattamento fine rapporto calcolo buonuscita',
      a: 'Il TFR si accantona ogni anno in base alla retribuzione e viene rivalutato. L’articolo spiega il calcolo e cosa fare se non viene pagato.',
      l: [L('TFR: cos’è e come si calcola', '/articoli/lavoro/72-trattamento-di-fine-rapporto-tfr-cos-e-e-come-si-calcola-la-liquidazione.html')] },
    { c: 'famiglia', q: 'Voglio separarmi o divorziare', k: 'separazione divorzio separarmi divorziare coniuge marito moglie consensuale giudiziale affidamento figli',
      a: 'Si può procedere in modo consensuale o giudiziale. Ti aiutiamo a capire documenti, affidamento dei figli e mantenimento.',
      l: [L('Separazione e divorzio: primi passi', '/articoli/diritto-di-famiglia/separazione-e-divorzio-a-roma-documenti-e-primi-passi.html'), L('Differenza tra separazione e divorzio', '/articoli/diritto-civile/66-che-differenza-c-e-tra-separazione-e-divorzio.html'), L('Avvocato diritto di famiglia', '/avvocato-diritto-famiglia-roma/')] },
    { c: 'famiglia', q: 'Come funziona l’assegno di mantenimento?', k: 'assegno mantenimento alimenti figli ex coniuge importo',
      a: 'L’assegno dipende dai redditi e dalle esigenze delle parti e dei figli, e può essere rivisto se le condizioni cambiano.',
      l: [L('L’assegno di mantenimento', '/articoli/diritto-di-famiglia/81-l-assegno-di-mantenimento-in-sede-di-separazione-e-divorzio.html')] },
    { c: 'famiglia', q: 'Informazioni su adozioni e amministratore di sostegno', k: 'adozione adozioni adottare amministratore sostegno anziano tutela incapace',
      a: 'Sul sito trovi due guide: una su adozioni nazionali e internazionali, una sulla nomina dell’amministratore di sostegno.',
      l: [L('Adozioni', '/articoli/diritto-di-famiglia/79-adozioni-nazionali-e-internazionali-differenze-tempi-e-requisiti.html'), L('Amministratore di sostegno', '/articoli/diritto-di-famiglia/80-nomina-dell-amministratore-di-sostegno-criteri-oggettivi-per-operare-la-scelta.html')] },
    { c: 'debiti', q: 'Ho troppi debiti e non riesco a pagarli', k: 'debiti sovraindebitamento non riesco pagare rate finanziaria banca pignoramento esecuzione crisi',
      a: 'La legge prevede procedure di sovraindebitamento per privati e famiglie in difficoltà. Valutiamo insieme la tua situazione e lo strumento più adatto.',
      l: [L('Sovraindebitamento per un privato', '/articoli/sovraindebitamento/come-funziona-il-sovraindebitamento-per-un-privato-a-roma.html'), L('Avvocato sovraindebitamento', '/avvocato-sovraindebitamento-roma/'), L('Guida al sovraindebitamento', '/articoli/sovraindebitamento/89-guida-al-sovraindebitamento.html')] },
    { c: 'debiti', q: 'Cos’è l’esdebitazione?', k: 'esdebitazione liberarsi debiti cancellare piano consumatore rinegoziazione',
      a: 'È la liberazione dai debiti residui al termine di una procedura di sovraindebitamento, se ci sono i requisiti. Collegato: il piano del consumatore.',
      l: [L('Come ottenere l’esdebitazione', '/articoli/sovraindebitamento/88-come-ottenere-l-esdebitazione.html'), L('Piano del consumatore', '/articoli/sovraindebitamento/87-piano-del-consumatore-guida-alla-rinegoziazione-del-debito.html')] },
    { c: 'civile', q: 'Devo recuperare un credito', k: 'credito recupero crediti insoluto fattura non pagata debitore decreto ingiuntivo soldi prestati',
      a: 'Si parte da un sollecito formale e, se serve, si passa alle vie legali come il decreto ingiuntivo.',
      l: [L('Recuperare un credito in 4 passi', '/articoli/diritto-civile/65-recuperare-un-credito-in-4-passi.html'), L('Avvocato recupero crediti', '/avvocato-recupero-crediti-roma/')] },
    { c: 'civile', q: 'L’inquilino non paga l’affitto', k: 'sfratto morosita affitto inquilino canone locazione casa proprietario',
      a: 'Con lo sfratto per morosità il proprietario può chiedere il rilascio dell’immobile e il pagamento dei canoni. La guida rapida spiega i passaggi.',
      l: [L('Sfratto per morosità', '/articoli/diritto-civile/64-sfratto-per-morosita-una-guida-rapida.html'), L('Avvocato diritto civile', '/avvocato-diritto-civile-roma/')] },
    { c: 'civile', q: 'Come funziona una causa civile?', k: 'causa civile processo tribunale giudice tempi udienza contratto',
      a: 'L’articolo spiega le fasi principali di una causa civile. Trovi anche una guida sugli elementi essenziali del contratto.',
      l: [L('Come funziona una causa civile', '/articoli/diritto-civile/67-come-funziona-una-causa-civile.html'), L('Elementi essenziali del contratto', '/articoli/diritto-civile/68-gli-elementi-essenziali-del-contratto.html')] },
    { c: 'stranieri', q: 'Vorrei la cittadinanza italiana', k: 'cittadinanza italiana italiano passaporto residenza matrimonio discendenza iure sanguinis naturalizzazione',
      a: 'Si può chiedere per residenza, matrimonio o discendenza, con requisiti e documenti diversi. Verifichiamo insieme il tuo caso, anche se la domanda è già stata presentata.',
      l: [L('Cittadinanza italiana', '/avvocato-cittadinanza-roma/')] },
    { c: 'stranieri', q: 'Ho bisogno di aiuto per il permesso di soggiorno', k: 'permesso soggiorno immigrazione straniero rinnovo questura ricongiungimento familiare diniego visto',
      a: 'Assistiamo per rilascio, rinnovo e conversione del permesso, ricongiungimento familiare e ricorsi contro i dinieghi. Se hai ricevuto un diniego, chiama subito: i termini sono brevi.',
      l: [L('Immigrazione', '/avvocato-immigrazione-roma/')] },
    { c: 'contatti', q: 'Cosa devo scrivere nel modulo? E la privacy?', k: 'privacy dati riservatezza riservato modulo scrivere cosa cookie',
      a: 'Nel modulo basta l’area generale (es. famiglia, lavoro, debiti) e la fascia oraria. I dettagli riservati si affrontano solo con il professionista.',
      l: [L('Privacy e cookie', '/contattaci/privacy-cookies.html'), L('Modulo contatti', '/contattaci.html')] },
    { c: 'contatti', q: 'Quali documenti devo preparare?', k: 'documenti preparare portare servono carte',
      a: 'Dipende dal caso: in generale documento d’identità, eventuali contratti, lettere ricevute, referti o verbali. Al primo contatto ti diciamo con precisione cosa serve.',
      l: CONTATTI },
    { c: 'articoli', q: 'Dove trovo gli articoli e le guide?', k: 'articoli guide approfondimenti news notizie normativa leggere blog',
      a: 'Gli articoli sono divisi per argomento nel menu “Approfondimenti”. Eccoli tutti:',
      l: [L('Diritto civile', '/articoli/diritto-civile.html'), L('Lavoro', '/articoli/lavoro.html'), L('Famiglia', '/articoli/diritto-di-famiglia.html'), L('Sovraindebitamento', '/articoli/sovraindebitamento.html'), L('Infortunistica stradale', '/articoli/infortunistica-stradale.html'), L('Normativa', '/articoli/normativa.html'), L('News', '/articoli/news.html'), L('Domande frequenti', '/domande-frequenti-f-a-q.html')] }
  ];
  FAQ = FAQ.concat([
    /* --- Lo studio --- */
    { c: 'studio', q: 'Seguite solo casi a Roma?', k: 'roma fuori provincia lazio altre citta italia lontano distanza sede zonale',
      a: 'La sede principale è a Roma; ci sono anche sedi zonali (ad esempio Avezzano e Carsoli). Il primo contatto si può avviare comunque per telefono, email o con il modulo, ovunque ti trovi.',
      l: [L('Sedi operative', '/lo-studio/sedi-operative.html')].concat(CONTATTI) },
    { c: 'studio', q: 'Chi lavora con lo studio?', k: 'staff squadra team medici legali specialisti professionisti collaboratori periti consulenti',
      a: 'Oltre agli avvocati, lo studio si avvale di medici legali e specialisti tecnici, che valutano gli aspetti medici e tecnici dei casi.',
      l: [L('Staff tecnico scientifico', '/lo-studio/staff-tecnico-scientifico.html'), L('Gli avvocati', '/lo-studio/avvocati.html')] },
    { c: 'studio', q: 'Che cos’è il codice etico?', k: 'codice etico regole correttezza deontologia trasparenza',
      a: 'È l’insieme di regole di correttezza e trasparenza che avvocati e professionisti collegati allo studio si impegnano a rispettare.',
      l: [L('Codice etico', '/funzionamento/codice-etico.html')] },
    { c: 'studio', q: 'Con quali enti e associazioni collaborate?', k: 'partner partners enti associazioni collaborazioni convenzioni aira',
      a: 'Lo studio collabora con enti e associazioni a livello nazionale: trovi l’elenco nella pagina dei partner.',
      l: [L('Partners ASOR', '/lo-studio/partners-aira.html')] },
    /* --- Contatti --- */
    { c: 'contatti', q: 'Posso fissare un appuntamento in studio?', k: 'appuntamento incontro studio venire visita ricevere colloquio',
      a: 'Sì. Chiama lo ' + TEL_TXT + ' oppure chiedi di essere ricontattato: insieme si fissa giorno e ora dell’incontro.',
      l: CONTATTI },
    { c: 'contatti', q: 'Quando mi richiamate?', k: 'quando richiamate tempi attesa risposta quanto tempo richiamata urgente urgenza',
      a: 'Lo studio richiama nella fascia oraria che indichi nel modulo, nei giorni e negli orari di apertura. Se la questione è urgente, conviene telefonare direttamente.',
      l: CONTATTI },
    { c: 'contatti', q: 'Qual è l’indirizzo email?', k: 'email mail posta elettronica indirizzo scrivere',
      a: 'Puoi scrivere a ' + MAIL + '. Indica l’area del problema e un recapito: i dettagli riservati si affrontano poi con il professionista.',
      l: [L('Scrivi una email', 'mailto:' + MAIL)] },
    /* --- Incidenti stradali --- */
    { c: 'strada', q: 'Cos’è il modulo CAI (constatazione amichevole)?', k: 'cai constatazione amichevole modulo blu firmare compilare',
      a: 'È il modulo che i conducenti compilano insieme dopo un incidente per descrivere com’è andata. Va compilato con attenzione: la guida spiega cosa controllare prima di firmare.',
      l: [L('Cosa fare dopo un incidente', '/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.html')] },
    { c: 'strada', q: 'L’assicurazione offre poco o non paga', k: 'assicurazione offerta bassa non paga rifiuta liquidazione perito compagnia risarcimento giusto',
      a: 'Non firmare quietanze di cui non sei convinto. Si può far valutare il danno e, se l’offerta non è adeguata, contestarla.',
      l: [L('Diritto a un giusto risarcimento', '/articoli/diritto-civile/76-diritto-ad-un-giusto-risarcimento-2.html'), L('Avvocato incidenti stradali', '/avvocato-incidenti-stradali-roma/')] },
    { c: 'strada', q: 'Un mio familiare è morto in un incidente', k: 'morto deceduto morte familiare lutto incidente mortale omicidio stradale colposo vittima',
      a: 'Siamo vicini a chi sta vivendo questo momento. I familiari possono avere diritto a un risarcimento: lo studio segue anche gli aspetti legali legati al procedimento penale.',
      l: [L('Sinistro stradale e omicidio colposo', '/servizi/sinistro-stradale-e-omicidio-colposo.html')].concat(CONTATTI) },
    { c: 'strada', q: 'Sono stato investito come pedone', k: 'pedone investito strisce attraversamento travolto',
      a: 'Il pedone investito ha diritto a essere risarcito; la responsabilità dell’automobilista può esserci anche fuori dalle strisce. Conserva referti e dati dei testimoni.',
      l: [L('Pedone fuori dalle strisce: la sentenza', '/articoli/normativa/59-incidente-stradale-anche-se-il-pedone-non-usa-le-strisce-automobilista-condannato.html'), L('Avvocato incidenti stradali', '/avvocato-incidenti-stradali-roma/')] },
    { c: 'strada', q: 'Incidente in moto: cosa sapere?', k: 'moto motociclista motorino scooter casco guardrail',
      a: 'Le regole per il risarcimento sono le stesse degli altri incidenti. Sul sito trovi anche articoli sulla sicurezza di chi va in moto e sui guardrail pericolosi.',
      l: [L('Incidenti in moto', '/articoli/news/44-sicurezza-stradale-incidenti-in-moto-la-velocita-non-e-l-unica-colpevole.html'), L('Lotta ai guard-rail ghigliottina', '/articoli/infortunistica-stradale/43-lotta-ai-guard-rail-ghigliottina.html'), L('Cosa fare dopo un incidente', '/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.html')] },
    { c: 'strada', q: 'Cosa sono le truffe assicurative sui falsi incidenti?', k: 'truffa truffe falsi incidenti frode assicurazione denuncia',
      a: 'Sono incidenti inventati o gonfiati per ottenere risarcimenti non dovuti. L’articolo racconta un caso di cronaca e perché è importante documentare bene ogni sinistro.',
      l: [L('Truffa alle assicurazioni e falsi incidenti', '/articoli/infortunistica-stradale/37-truffa-alle-assicurazioni-e-falsi-incidenti-14-denunce.html')] },
    /* --- Malasanità --- */
    { c: 'salute', q: 'Entro quando devo agire per un caso di malasanità?', k: 'tempo termini prescrizione entro quando scadenza anni malasanita',
      a: 'I termini cambiano secondo il tipo di responsabilità e il caso concreto. Per non rischiare di perdere un diritto, è meglio far valutare la situazione il prima possibile.',
      l: [L('Avvocato malasanità', '/avvocato-malasanita-roma/')].concat(CONTATTI) },
    { c: 'salute', q: 'Un familiare è morto dopo un intervento', k: 'morto deceduto intervento operazione ospedale familiare decesso',
      a: 'In questi casi è importante chiedere subito la cartella clinica completa. Lo studio valuta con i medici legali se ci sono state responsabilità.',
      l: [L('Avvocato malasanità', '/avvocato-malasanita-roma/'), L('Un caso di cronaca', '/articoli/news/31-muore-dopo-l-intervento-chiesti-900-mila-euro-di-risarcimento-al-medico.html')] },
    { c: 'salute', q: 'Come ottengo la mia cartella clinica?', k: 'cartella clinica richiesta copia ospedale documenti sanitari referti',
      a: 'Si chiede alla struttura sanitaria, di solito all’ufficio cartelle cliniche, anche per conto di un familiare con delega. Al primo contatto ti diciamo quali documenti servono per il tuo caso.',
      l: [L('Avvocato malasanità', '/avvocato-malasanita-roma/')] },
    /* --- Lavoro --- */
    { c: 'lavoro', q: 'Cos’è la causa di servizio?', k: 'causa servizio dipendente pubblico infermita equo indennizzo',
      a: 'Riguarda le malattie o infermità legate al servizio, soprattutto nel pubblico impiego. L’articolo spiega come è cambiata la disciplina.',
      l: [L('Causa di servizio', '/articoli/lavoro/70-causa-di-servizio.html')] },
    { c: 'lavoro', q: 'Quando fare una vertenza contro il datore di lavoro?', k: 'vertenza sindacale datore lavoro conciliazione diffida crediti lavoro',
      a: 'Quando ci sono somme non pagate, mansioni o orari non rispettati o altri diritti negati. L’articolo spiega quando farla e come funziona.',
      l: [L('Vertenza contro il datore di lavoro', '/articoli/lavoro/69-vertenza-sindacale-contro-il-datore-di-lavoro-quando-farla-tempi-e-costi.html'), L('Avvocato del lavoro', '/avvocato-del-lavoro-roma/')] },
    { c: 'lavoro', q: 'Mi hanno cambiato mansioni o ridotto lo stipendio', k: 'demansionamento mansioni inferiori ridotto stipendio trasferimento cambiato ruolo',
      a: 'Cambi di mansione o di retribuzione devono rispettare limiti precisi. Conserva contratto, buste paga e comunicazioni ricevute e chiedi una valutazione.',
      l: [L('Avvocato del lavoro', '/avvocato-del-lavoro-roma/'), L('Mobbing sul lavoro', '/articoli/lavoro/73-mobbing-sul-lavoro-cos-e-come-difendersi-e-farsi-risarcire.html')] },
    /* --- Famiglia --- */
    { c: 'famiglia', q: 'Cos’è il divorzio giudiziale?', k: 'divorzio giudiziale tribunale non consensuale tempi procedura',
      a: 'È il divorzio deciso dal giudice quando i coniugi non trovano un accordo. L’articolo spiega tempi e procedura.',
      l: [L('Il divorzio giudiziale', '/articoli/diritto-di-famiglia/82-cos-e-il-divorzio-giudiziale-dei-coniugi-tempi-e-procedura.html')] },
    { c: 'famiglia', q: 'Come funziona l’affidamento dei figli?', k: 'affidamento figli minori condiviso esclusivo collocamento visite bambini',
      a: 'Di regola l’affidamento è condiviso tra i genitori; il giudice decide sempre nell’interesse dei figli. Ne parliamo nella guida su separazione e divorzio.',
      l: [L('Separazione e divorzio: primi passi', '/articoli/diritto-di-famiglia/separazione-e-divorzio-a-roma-documenti-e-primi-passi.html'), L('Avvocato diritto di famiglia', '/avvocato-diritto-famiglia-roma/')] },
    /* --- Debiti --- */
    { c: 'debiti', q: 'Mi pignorano lo stipendio o la casa', k: 'pignoramento stipendio casa conto esecuzione forzata asta ufficiale giudiziario',
      a: 'Anche con un pignoramento in corso può essere utile valutare una procedura di sovraindebitamento. Agire presto lascia più possibilità.',
      l: [L('Sovraindebitamento ed esecuzioni forzate', '/articoli/sovraindebitamento/86-sovraindebitamento-familiare-ed-esecuzioni-forzate.html'), L('Avvocato sovraindebitamento', '/avvocato-sovraindebitamento-roma/')] },
    { c: 'debiti', q: 'Tutta la famiglia ha debiti: si può fare qualcosa?', k: 'famiglia familiari debiti insieme coniugi sovraindebitamento familiare',
      a: 'Sì: la legge prevede anche procedure per i componenti della stessa famiglia. Gli articoli spiegano come funzionano.',
      l: [L('Il sovraindebitamento familiare', '/articoli/sovraindebitamento/84-il-sovraindebitamento-familiare.html'), L('Le famiglie possono liberarsi dei debiti', '/articoli/sovraindebitamento/85-le-famiglie-possono-liberarsi-dei-debiti-grazie-alla-procedura-di-sovraindebitamento.html')] },
    { c: 'debiti', q: 'Sono un piccolo imprenditore pieno di debiti', k: 'imprenditore piccola impresa partita iva professionista azienda ditta debiti fornitori',
      a: 'Le procedure di sovraindebitamento possono riguardare anche piccoli imprenditori e professionisti, a certe condizioni. Valutiamo insieme se rientri.',
      l: [L('Introduzione al sovraindebitamento', '/articoli/introduzione-al-sovraindebitamento.html'), L('Avvocato sovraindebitamento', '/avvocato-sovraindebitamento-roma/')] },
    /* --- Civile --- */
    { c: 'civile', q: 'Ho un problema di eredità', k: 'eredita successione testamento eredi divisione lascito parenti defunto',
      a: 'Lo studio assiste in successioni, testamenti e divisioni tra eredi, anche quando c’è disaccordo in famiglia.',
      l: [L('Avvocato diritto civile', '/avvocato-diritto-civile-roma/')].concat(CONTATTI) },
    { c: 'civile', q: 'Qualcuno non ha rispettato un contratto', k: 'contratto inadempimento non rispettato accordo violato penale responsabilita contrattuale',
      a: 'Si può chiedere l’adempimento o il risarcimento dei danni. Gli articoli spiegano gli elementi del contratto e la responsabilità contrattuale.',
      l: [L('Responsabilità contrattuale', '/articoli/normativa/36-la-responsabilita-contrattuale.html'), L('Elementi essenziali del contratto', '/articoli/diritto-civile/68-gli-elementi-essenziali-del-contratto.html'), L('Avvocato diritto civile', '/avvocato-diritto-civile-roma/')] },
    { c: 'civile', q: 'Qualcuno mi ha causato un danno', k: 'danno causato vicino caduta infiltrazioni responsabilita extracontrattuale risarcimento cane',
      a: 'Chi causa un danno ingiusto deve risarcirlo (responsabilità extracontrattuale). Documenta subito il danno con foto e ricevute.',
      l: [L('Responsabilità extracontrattuale', '/articoli/normativa/32-la-responsabilita-extracontrattuale.html'), L('Avvocato diritto civile', '/avvocato-diritto-civile-roma/')] },
    { c: 'civile', q: 'Cosa prevede la legge 124 del 2017?', k: 'legge 124 2017 concorrenza assicurazioni rc auto',
      a: 'È la legge sulla concorrenza, con novità anche per le assicurazioni RC auto. La spieghiamo in due articoli.',
      l: [L('Legge 124/2017 (parte 1)', '/articoli/normativa/39-legge-n-124-del-4-agosto-2017-parte-1.html'), L('Legge 124/2017 (parte 2)', '/articoli/normativa/42-legge-n-124-del-4-agosto-2017-parte-2.html')] },
    /* --- Cittadinanza e immigrazione --- */
    { c: 'stranieri', q: 'Cittadinanza per matrimonio con un italiano', k: 'matrimonio sposato sposata coniuge marito moglie italiano cittadinanza',
      a: 'Il coniuge di un cittadino italiano può chiedere la cittadinanza dopo un periodo di matrimonio e residenza previsto dalla legge. Verifichiamo i requisiti nel tuo caso.',
      l: [L('Cittadinanza italiana', '/avvocato-cittadinanza-roma/')] },
    { c: 'stranieri', q: 'Voglio far venire in Italia la mia famiglia', k: 'ricongiungimento familiare famiglia figli genitori coniuge venire italia nulla osta',
      a: 'Con il ricongiungimento familiare puoi chiedere di far entrare alcuni familiari, se hai i requisiti di reddito e alloggio richiesti.',
      l: [L('Immigrazione', '/avvocato-immigrazione-roma/')] },
    { c: 'stranieri', q: 'Il mio permesso di soggiorno è scaduto', k: 'permesso scaduto scadenza rinnovo ritardo irregolare',
      a: 'Conviene muoversi subito: le possibilità dipendono da quanto tempo è passato e dal motivo del ritardo. Porta con te permesso e ricevute.',
      l: [L('Immigrazione', '/avvocato-immigrazione-roma/')].concat(CONTATTI) },
    /* --- Articoli --- */
    { c: 'articoli', q: 'Dove trovo notizie sulla sicurezza stradale?', k: 'notizie news sicurezza stradale giovani educazione',
      a: 'Nella sezione News trovi notizie commentate su sicurezza stradale e risarcimenti.',
      l: [L('News', '/articoli/news.html'), L('Educazione dei giovani alla sicurezza stradale', '/articoli/news/35-educazione-dei-giovani-alla-sicurezza-stradale.html')] }
  ]);

  var TEMI = [
    ['studio', 'Lo studio'], ['contatti', 'Contatti'], ['strada', 'Incidenti'], ['salute', 'Malasanità'],
    ['lavoro', 'Lavoro'], ['famiglia', 'Famiglia'], ['debiti', 'Debiti'], ['civile', 'Civile'],
    ['stranieri', 'Cittadinanza e immigrazione'], ['articoli', 'Articoli']
  ];

  /* ---------- Indice di articoli e pagine del sito (per la ricerca) ---------- */
  var INDICE = [{"t": "Diritto Civile", "u": "/articoli/diritto-civile.html", "d": "Diritto Civile: consulenza legale e tutela dei tuoi diritti", "c": "Articoli", "b": ""}, {"t": "Sfratto per morosità: una guida rapida", "u": "/articoli/diritto-civile/64-sfratto-per-morosita-una-guida-rapida.html", "d": "", "c": "Diritto civile", "b": "Lo sfratto per morosità – indice Cos’è I presupposti Come si richiede Ipotesi per il conduttore Quando non si presenta Cos’è lo sfratto Lo sfratto per morosità è un procedimento che permette al locatore (spesso, il “padrone di casa”) di pot"}, {"t": "Recuperare un credito in 4 passi", "u": "/articoli/diritto-civile/65-recuperare-un-credito-in-4-passi.html", "d": "", "c": "Diritto civile", "b": "Una guida schematica su come procedere al recupero dei propri crediti e l'iter da compiere. Come procedere al recupero di un credito? Ecco una guida schematica sui \"4 passi\" da compiere: La messa in mora Il ricorso per decreto ingiuntivo L'"}, {"t": "Che differenza c'è tra separazione e divorzio", "u": "/articoli/diritto-civile/66-che-differenza-c-e-tra-separazione-e-divorzio.html", "d": "", "c": "Diritto civile", "b": "Nella lingua parlata di oggi, non si pone molta attenzione a considerare la differenza tra i termini 'separazione' e 'divorzio' e spesso si tende a utilizzarli come sinonimi. Ecco una guida pratica che vi spiegherà di cosa si tratta. Separa"}, {"t": "Come funziona una causa civile?", "u": "/articoli/diritto-civile/67-come-funziona-una-causa-civile.html", "d": "", "c": "Diritto civile", "b": "Una causa civile è finalizzata alla tutela dei diritti soggettivi del cittadino riconosciuti ai privati dalla legge, l’accertamento dei fatti non ha un interesse pubblico (o non solo pubblico), ma ha lo scopo di valutare e comporre conflitt"}, {"t": "Gli elementi essenziali del contratto", "u": "/articoli/diritto-civile/68-gli-elementi-essenziali-del-contratto.html", "d": "", "c": "Diritto civile", "b": "La manifestazione dell’accordo Lo stabilisce l’ articolo 1325 del codice civile ai sensi del quale “I requisiti del contratto sono l’accordo delle parti, la causa, l’oggetto, la forma, quando risulta che è prescritta dalla legge sotto pena "}, {"t": "Diritto ad un giusto risarcimento", "u": "/articoli/diritto-civile/76-diritto-ad-un-giusto-risarcimento-2.html", "d": "", "c": "Diritto civile", "b": "Quotidianamente nel nostro paese numerosi pazienti perdono la vita o sono vittima di errori medici gravi, questi cittadini per la incompleta o mancata conoscenza dei propri diritti o per essere stati consigliati e seguiti in maniera inadegu"}, {"t": "Risarcimento del danno per errata diagnosi", "u": "/articoli/diritto-civile/77-risarcimento-del-danno-per-errata-diagnosi-2.html", "d": "", "c": "Diritto civile", "b": "Capita sempre più spesso di avere a che fare con casi di diagnosi errate che causano danni più o meno seri, sino ad arrivare, nelle situazioni più gravi, alla perdita della vita. Le tipologie di errori medici che possono arrecare danno alla"}, {"t": "Diritto di Famiglia", "u": "/articoli/diritto-di-famiglia.html", "d": "Diritto di Famiglia: separazione, divorzio e tutela dei minori", "c": "Articoli", "b": ""}, {"t": "Adozioni nazionali e internazionali", "u": "/articoli/diritto-di-famiglia/79-adozioni-nazionali-e-internazionali-differenze-tempi-e-requisiti.html", "d": "Adozioni nazionali e internazionali: differenze, tempi e requisiti", "c": "Famiglia", "b": "Adozioni nazionali e internazionali: differenze, tempi e requisiti L'avvocato Alessandra Provenzano spiega le procedure più semplici per adottare un bambino. L’adozione di bambini da parte di una coppia, sia nazionale che internazionale, ri"}, {"t": "Nomina dell’Amministratore di Sostegno, criteri oggettivi per operare la scelta", "u": "/articoli/diritto-di-famiglia/80-nomina-dell-amministratore-di-sostegno-criteri-oggettivi-per-operare-la-scelta.html", "d": "", "c": "Famiglia", "b": "Al cuore dell'amministrazione di sostegno, ovvero più in generale al centro delle misure di protezione delle persone prive in tutto o in parte di autonomia nell'espletamento delle funzioni della vita quotidiana, è posto dalla legge istituti"}, {"t": "L’assegno di mantenimento in sede di separazione e divorzio", "u": "/articoli/diritto-di-famiglia/81-l-assegno-di-mantenimento-in-sede-di-separazione-e-divorzio.html", "d": "", "c": "Famiglia", "b": "L’assegno di mantenimento – indice: Dei figli Presupposti Del coniuge L’assegno divorzile Il diritto del coniuge economicamente più debole e dei figli non autosufficienti a percepire l’assegno di mantenimento trova fonte in diverse disposiz"}, {"t": "Cos’è il divorzio giudiziale dei coniugi", "u": "/articoli/diritto-di-famiglia/82-cos-e-il-divorzio-giudiziale-dei-coniugi-tempi-e-procedura.html", "d": "Cos’è il divorzio giudiziale dei coniugi: tempi e procedura", "c": "Famiglia", "b": "Il divorzio giudiziale è una tipologia di scioglimento del matrimonio che prevede tempi variabili a seconda della conflittualità tra i coniugi e delle prove che sono chieste dal Giudice. La procedura è introdotta con un ricorso da depositar"}, {"t": "Separazione e divorzio a Roma: documenti e primi passi", "u": "/articoli/diritto-di-famiglia/separazione-e-divorzio-a-roma-documenti-e-primi-passi.html", "d": "Separazione e divorzio a Roma: documenti, affidamento, mantenimento e primi passi. Parla con l'Avvocato Domenico Martinelli – ASOR: 06 86872978.", "c": "Famiglia", "b": ""}, {"t": "Infortunistica stradale e risarcimento danni", "u": "/articoli/infortunistica-stradale.html", "d": "", "c": "Articoli", "b": ""}, {"t": "Truffa alle assicurazioni e falsi incidenti: 14 denunce", "u": "/articoli/infortunistica-stradale/37-truffa-alle-assicurazioni-e-falsi-incidenti-14-denunce.html", "d": "", "c": "Incidenti stradali", "b": "Carabinieri della Compagnia di Baiano a termine delle indagini coordinate dalla Procura hanno denunciato 14 persone, di cui molti con pregiudizi penali, residenti tra i comuni del Vallo di Lauro ed alcuni dell’ hinterland di Napoli, per ave"}, {"t": "Lotta ai guard-rail ghigliottina", "u": "/articoli/infortunistica-stradale/43-lotta-ai-guard-rail-ghigliottina.html", "d": "", "c": "Incidenti stradali", "b": "Perchè AMI è impegnata nella lotta contro i guard-rail assassini? Ci auguriamo che queste proposte vengano tenute in considerazione al momento della costruzione di una strada. COS’È UN GUARD RAIL? Per definizione è una sbarra in lamiera ond"}, {"t": "Incidenti motociclisti", "u": "/articoli/infortunistica-stradale/45-incidenti-motociclisti-nel-secondo-fine-settimana-di-febbraio-si-sono-verificati-tre-incidenti-mortali-con-tre-vittime.html", "d": "Incidenti motociclisti: Nel secondo fine settimana di febbraio si sono verificati tre incidenti mortali con tre vittime", "c": "Incidenti stradali", "b": "Nel secondo fine settimana di febbraio (7-9 febbraio 2020) secondo i dati raccolti dall’Osservatorio ASAPS ci sono stati 3 incidenti mortali col coinvolgimento di motociclisti con 3 vittime, in aumento rispetto alla settimana scorsa (1 inci"}, {"t": "Risarcimento per buche stradali", "u": "/articoli/infortunistica-stradale/91-risarcimento-per-buche-stradali-quando-e-possibile-e-come-chiederlo.html", "d": "Risarcimento per buche stradali: quando è possibile e come chiederlo", "c": "Incidenti stradali", "b": "Capita sempre più spesso di leggere di utenti della strada danneggiati dalle buche stradali. In questo articolo analizziamo le responsabilità dei gestori e degli utenti, per chiarire se e come sia possibile un risarcimento. Come chiedere un"}, {"t": "Richiedere risarcimento per incidenti causati dalle buche sulla strada", "u": "/articoli/infortunistica-stradale/92-richiedere-risarcimento-per-incidenti-causati-dalle-buche-sulla-strada-ecco-come.html", "d": "Richiedere risarcimento per incidenti causati dalle buche sulla strada: ecco come", "c": "Incidenti stradali", "b": "Purtroppo questo è un problema che accomuna tanti, tantissimi centri italiani: le buche sulla strada sono una piaga per gran parte degli automobilisti del nostro Paese. L’asfalto rovinato crea infatti parecchi disagi, dall’aumento dell’usur"}, {"t": "Cosa fare dopo un incidente stradale a Roma", "u": "/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.html", "d": "Incidente stradale a Roma: cosa fare subito, CAI, documenti e risarcimento danni. Chiama l'Avvocato Domenico Martinelli – ASOR: 06 86872978.", "c": "Incidenti stradali", "b": ""}, {"t": "Introduzione al sovraindebitamento", "u": "/articoli/introduzione-al-sovraindebitamento.html", "d": "", "c": "Articoli", "b": "La normativa per la tutela del cittadino sovraindebitato è stata posta nel sistema giuridico italiano dalla legge 3/2012, “Disposizioni in materia di usura e di estorsione, nonché di composizione delle crisi da sovraindebitamento”, tale cat"}, {"t": "Diritto del Lavoro", "u": "/articoli/lavoro.html", "d": "Diritto del Lavoro: tutela del lavoratore e difesa nei contenziosi", "c": "Articoli", "b": ""}, {"t": "Vertenza sindacale contro il datore di lavoro", "u": "/articoli/lavoro/69-vertenza-sindacale-contro-il-datore-di-lavoro-quando-farla-tempi-e-costi.html", "d": "Vertenza sindacale contro il datore di lavoro: quando farla, tempi e costi", "c": "Lavoro", "b": "La vertenza sindacale è lo strumento con cui il dipendente rivendica i propri diritti violati dal datore di lavoro; può essere presentata in diversi casi, mentre il costo dipende dall’eventuale iscrizione al sindacato al quale ci si rivolge"}, {"t": "Causa di Servizio", "u": "/articoli/lavoro/70-causa-di-servizio.html", "d": "", "c": "Lavoro", "b": "L'art. 6 del Decreto Legge 201/2011 (decreto Salva Italia) ha abrogato gli istituti dell'accertamento della dipendenza dell'infermità da causa di servizio, del rimborso delle spese di degenza per causa di servizio, dell'equo indennizzo e de"}, {"t": "Decreto Rilancio, finché non arriva le aziende possono licenziare", "u": "/articoli/lavoro/71-decreto-rilancio-finche-non-arriva-le-aziende-possono-licenziare.html", "d": "", "c": "Lavoro", "b": "Il divieto di licenziamento per giustificato motivo oggettivo, previsto fino al 16 maggio dal decreto Cura Italia, ha cessato i suoi effetti da sabato scorso. È questo uno degli effetti del ritardo nella pubblicazione in Gazzetta Ufficiale "}, {"t": "Trattamento di Fine Rapporto (TFR)", "u": "/articoli/lavoro/72-trattamento-di-fine-rapporto-tfr-cos-e-e-come-si-calcola-la-liquidazione.html", "d": "Trattamento di Fine Rapporto (TFR): cos’è e come si calcola la liquidazione", "c": "Lavoro", "b": "Il trattamento di fine rapporto (TFR) spetta in tutti i casi di cessazione del rapporto di lavoro; vediamo cos’è e come si calcola Cos’è il TFR? Come si calcola il trattamento di fine rapporto? La cosiddetta liquidazione o buona uscita è un"}, {"t": "Mobbing sul lavoro", "u": "/articoli/lavoro/73-mobbing-sul-lavoro-cos-e-come-difendersi-e-farsi-risarcire.html", "d": "Mobbing sul lavoro: cos’è, come difendersi e farsi risarcire", "c": "Lavoro", "b": "Il mobbing lavoro è un insieme di comportamenti violenti perpetrati da parte di superiori e/o colleghi nei confronti di un lavoratore, prolungato nel tempo e lesivo della dignità personale e professionale nonché della salute psicofisica del"}, {"t": "Cosa fare dopo un licenziamento a Roma", "u": "/articoli/lavoro/cosa-fare-dopo-un-licenziamento-a-roma.html", "d": "Licenziamento a Roma: cosa fare subito, termini di 60 giorni per impugnare, documenti utili. Chiama l'Avvocato Domenico Martinelli – ASOR: 06 86872978.", "c": "Lavoro", "b": ""}, {"t": "Stipendio non pagato a Roma: cosa fare", "u": "/articoli/lavoro/stipendio-non-pagato-cosa-fare-a-roma.html", "d": "Stipendio non pagato a Roma: diffida, decreto ingiuntivo, documenti e tempi. Contatta l'Avvocato Domenico Martinelli – ASOR: 06 86872978.", "c": "Lavoro", "b": ""}, {"t": "News legali", "u": "/articoli/news.html", "d": "news", "c": "Articoli", "b": ""}, {"t": "Muore dopo l’intervento, chiesti 900 mila euro di risarcimento al medico", "u": "/articoli/news/31-muore-dopo-l-intervento-chiesti-900-mila-euro-di-risarcimento-al-medico.html", "d": "", "c": "News", "b": "La procura contabile chiede al medico di risarcire l'azienda sanitaria L’Asl2, chiamata a rispondere in solido dal giudice penale, aveva pagato la provvisionale di 900 mila euro prima della sentenza d’appello . Ora, la procura contabile chi"}, {"t": "Educazione dei giovani alla sicurezza stradale", "u": "/articoli/news/35-educazione-dei-giovani-alla-sicurezza-stradale.html", "d": "", "c": "News", "b": "Molti giovani sono vittime di comportamenti errati alla guida come alta velocità, guida distratta e mancato rispetto del codice della strada, abuso di alcool. Intendiamo produrre un cambiamento positivo sensibilizzando alla prevenzione dei "}, {"t": "Helsinki come Oslo: zero pedoni e ciclisti morti", "u": "/articoli/news/40-helsinki-come-oslo-zero-pedoni-e-zero-ciclisti-morti-nel-2019.html", "d": "Helsinki come Oslo: zero pedoni e zero ciclisti morti nel 2019", "c": "News", "b": "Helsinki, la Capitale della Finlandia insegue i cugini della Norvegia, in particolare di Oslo, e diventa una città con zero incidenti mortali che coinvolgono pedoni e ciclisti. Un successo arrivato nell’anno appena trascorso, il 2019, dove "}, {"t": "Moto: morti in crescita e nuovi guardrail", "u": "/articoli/news/41-moto-morti-in-crescita-attesi-benefici-da-nuovi-guardrail.html", "d": "Moto: morti in crescita, attesi benefici da nuovi guardrail", "c": "News", "b": "Il numero di incidenti che in Italia coinvolgono chi guida uno scooter, un ciclomotore o una moto sono in crescita, aumentano morti e feriti, con importanti riflessi anche in termini di costi sociali ma l'introduzione dei nuovi guardrail co"}, {"t": "Sicurezza stradale - Incidenti in moto", "u": "/articoli/news/44-sicurezza-stradale-incidenti-in-moto-la-velocita-non-e-l-unica-colpevole.html", "d": "Sicurezza stradale - Incidenti in moto: la velocità non è l'unica colpevole", "c": "News", "b": "Quando si parla di incidenti moto, il principale argomento resta quello dell'eccessiva velocità. Ma secondo uno studio recente, ci sono molti altri parametri da prendere in considerazione, persino gli orari della giornata... Per molti anni "}, {"t": "Normativa", "u": "/articoli/normativa.html", "d": "", "c": "Articoli", "b": ""}, {"t": "La responsabilità extracontrattuale", "u": "/articoli/normativa/32-la-responsabilita-extracontrattuale.html", "d": "", "c": "Normativa", "b": "Che cosa è la responsabilità extracontrattuale? La responsabilità extracontrattuale, anche detta \"aquiliana\" (dal nome della legge romana che disciplinò per prima la responsabilità ex delicto ), è quella che consegue allorché un soggetto vi"}, {"t": "La responsabilità contrattuale", "u": "/articoli/normativa/36-la-responsabilita-contrattuale.html", "d": "", "c": "Normativa", "b": "L'ordinamento giuridico italiano è connotato da due differenti ipotesi di responsabilità civile : una di natura contrattuale conseguente all'inadempimento di un'obbligazione assunta (art. 1218 c.c.), l'altra extracontrattuale o aquiliana pe"}, {"t": "Sicurezza stradale", "u": "/articoli/normativa/38-sicurezza-stradale-le-nuove-norme-europee-per-ridurre-il-numero-degli-incidenti-d-auto.html", "d": "Sicurezza stradale: le nuove norme europee per ridurre il numero degli incidenti d’auto", "c": "Normativa", "b": "Il Parlamento ha votato nuove misure per migliorare la sicurezza stradale e ridurre gli incidenti. Le norme rendono obbligatori 30 dispositivi di sicurezza nelle nuove auto. Il Parlamento europeo al lavoro per garantire maggiore sicurezza s"}, {"t": "Legge n. 124 del 4 agosto 2017 (parte 1)", "u": "/articoli/normativa/39-legge-n-124-del-4-agosto-2017-parte-1.html", "d": "", "c": "Normativa", "b": "La Legge n. 124 del 4 agosto 2017, pubblicata sulla Gazzetta Ufficiale il 14.08.2017 e avente come oggetto: “Legge annuale per il mercato e la concorrenza\", che ha introdotto diverse novità, in particolare, nel settore delle assicurazioni, "}, {"t": "Legge n. 124 del 4 agosto 2017 (parte 2)", "u": "/articoli/normativa/42-legge-n-124-del-4-agosto-2017-parte-2.html", "d": "", "c": "Normativa", "b": "La Legge 124 del 2017 prende sul punto una posizione rivoluzionaria, riconoscendo alle predette registrazioni l’efficacia di piena prova; sicchè d’ora innanzi nei processi civili verrà riconosciuta ai dati ricavabili dalla “ scatola nera” e"}, {"t": "Buche stradali: quando la colpa è del gestore", "u": "/articoli/normativa/47-buche-stradali-quando-la-colpa-e-del-gestore.html", "d": "", "c": "Normativa", "b": "Le buche stradali possono essere la causa di danni ai veicoli - ad esempio la foratura di un pneumatico - ma possono essere anche all'origine di un incidente, magari per aver causato lo sbandamento di un veicolo o la caduta di un motociclis"}, {"t": "Incidente stradale, anche se il pedone non usa le strisce automobilista condannato", "u": "/articoli/normativa/59-incidente-stradale-anche-se-il-pedone-non-usa-le-strisce-automobilista-condannato.html", "d": "", "c": "Normativa", "b": "Colpevole l'automobilista che investe un pedone che non attraversa sulle strisce La Cassazione ha chiarito che il conducente del veicolo ha l'obbligo di prevedere i comportamenti del pedone. Il conducente di un automezzo deve usare una part"}, {"t": "Sovraindebitamento: strumenti legali per uscire dai debiti", "u": "/articoli/sovraindebitamento.html", "d": "", "c": "Articoli", "b": ""}, {"t": "Il sovraindebitamento familiare", "u": "/articoli/sovraindebitamento/84-il-sovraindebitamento-familiare.html", "d": "", "c": "Debiti", "b": "Il complesso quadro macroeconomico che si è generato a seguito del lockdown del 2020 ed aggravato dalle successive limitazioni connesse all’emergenza epidemiologica da COVID-19 , ha indotto il Legislatore ad intervenire in favore di micro-i"}, {"t": "Le famiglie possono liberarsi dei debiti grazie alla procedura di sovraindebitamento", "u": "/articoli/sovraindebitamento/85-le-famiglie-possono-liberarsi-dei-debiti-grazie-alla-procedura-di-sovraindebitamento.html", "d": "", "c": "Debiti", "b": "Nell'ambito del nuovo Codice della Crisi con il termine sovraindebitamento si intende lo stato di crisi o di insolvenza del consumatore, del professionista, dell'imprenditore minore, dell'imprenditore agricolo, delle c.d. start-up innovativ"}, {"t": "Sovraindebitamento familiare ed esecuzioni forzate", "u": "/articoli/sovraindebitamento/86-sovraindebitamento-familiare-ed-esecuzioni-forzate.html", "d": "", "c": "Debiti", "b": "Un focus sul complesso rapporto fra il sovraindebitamento familiare e le espropriazioni forzate individuali in corso al momento dell'apertura della procedura concorsuale o suscettibili in quella fase d'essere intraprese 1. L’introduzione de"}, {"t": "Piano del consumatore", "u": "/articoli/sovraindebitamento/87-piano-del-consumatore-guida-alla-rinegoziazione-del-debito.html", "d": "Piano del consumatore: guida alla rinegoziazione del debito", "c": "Debiti", "b": "Il piano del consumatore è uno strumento giuridico molto vantaggioso, a disposizione di chi si trova in una situazione di sovraindebitamento perché non riesce a far fronte ai debiti con il proprio reddito e patrimonio. Il vantaggio principa"}, {"t": "Come ottenere l’esdebitazione", "u": "/articoli/sovraindebitamento/88-come-ottenere-l-esdebitazione.html", "d": "", "c": "Debiti", "b": "Stai cercando informazioni sulla possibilità di ottenere l‘esdebitazione? Vuoi cancellare i debiti che non sei più in grado di pagare? In questo articolo ti spiegheremo in maniera chiara a cosa serve e come funziona la procedura di esdebita"}, {"t": "Guida al sovraindebitamento", "u": "/articoli/sovraindebitamento/89-guida-al-sovraindebitamento.html", "d": "", "c": "Debiti", "b": "Sovraindebitamento, cos'è Si trova in sovraindebitamento chi, nonostante gli sforzi, non riesce più a sostenere i propri impegni economici e rimborsare finanziamenti o debiti. Il sovraindebitamento può derivare, per esempio, da diversi acqu"}, {"t": "Sovraindebitamento Roma: come funziona per un privato", "u": "/articoli/sovraindebitamento/come-funziona-il-sovraindebitamento-per-un-privato-a-roma.html", "d": "Sovraindebitamento a Roma per privati e famiglie: rate, pignoramenti, esdebitazione", "c": "Debiti", "b": ""}, {"t": "Sinistro stradale e omicidio colposo", "u": "/servizi/sinistro-stradale-e-omicidio-colposo.html", "d": "", "c": "Incidenti stradali", "b": "La morte improvvisa di un proprio caro è sempre un evento che lascia un vuoto e apre un dramma insostenibile dal punto di vista psicologico e a volte anche economico. La legge riconosce ai prossimi congiunti di una vittima di omicidio colpo"}, {"t": "Sinistro stradale solo danni", "u": "/servizi/sinistro-stradale-solo-danni.html", "d": "", "c": "Incidenti stradali", "b": "A seguito di un incidente stradale o altro tipo di sinistro in cui è stato danneggiato un qualsiasi bene materiale, spetta al responsabile civile o, se assicurato, alla compagnia assicurativa, risarcire l'intero danno. Se vi siete rivolti a"}, {"t": "Avvocato cittadinanza italiana Roma", "u": "/avvocato-cittadinanza-roma/", "d": "Cittadinanza italiana a Roma: richiesta per residenza, matrimonio o discendenza, documenti e ricorsi. Primo confronto con ASOR – Avv. Domenico Martinelli. 06 86", "c": "Area legale", "b": "Per la richiesta della cittadinanza italiana per residenza, matrimonio o discendenza puoi richiedere un primo confronto con ASOR Avvocati Solidali Riuniti , a Roma: verifichiamo insieme i requisiti, i documenti e la strada più adatta al tuo"}, {"t": "Avvocato del lavoro Roma", "u": "/avvocato-del-lavoro-roma/", "d": "Avvocato del lavoro a Roma: licenziamento, stipendi non pagati, mobbing e vertenze. Valutazione del caso con l'Avv. Domenico Martinelli. Chiama 06 86872978.", "c": "Area legale", "b": "Se hai subito un licenziamento, non ricevi lo stipendio o vivi una situazione di mobbing, puoi contattare l' Avvocato Domenico Martinelli – ASOR. Assistenza concreta a Roma, con tempi di risposta rapidi."}, {"t": "Avvocato diritto civile Roma", "u": "/avvocato-diritto-civile-roma/", "d": "Avvocato diritto civile a Roma: contratti, eredità, controversie e tutela patrimoniale con l'Avv. Domenico Martinelli – ASOR. Chiama 06 86872978.", "c": "Area legale", "b": "Avv. Domenico Martinelli – ASOR Avvocati Solidali Riuniti offre assistenza in diritto civile a Roma per privati, famiglie e piccole imprese. Esperienza trentennale, chiarezza sul percorso e risposta tempestiva."}, {"t": "Avvocato diritto di famiglia Roma", "u": "/avvocato-diritto-famiglia-roma/", "d": "Avvocato divorzista e diritto di famiglia a Roma: separazione, affidamento, mantenimento ed eredità. Parla con l'Avv. Domenico Martinelli. 06 86872978.", "c": "Area legale", "b": "Per separazione, divorzio, affidamento o questioni ereditarie puoi parlare direttamente con l' Avvocato Domenico Martinelli – ASOR Avvocati Solidali Riuniti. Assistenza riservata a Roma, con esperienza trentennale."}, {"t": "Avvocato Domenico Martinelli Roma", "u": "/avvocato-domenico-martinelli/", "d": "Avvocato Domenico Martinelli a Roma – ASOR Avvocati Solidali Riuniti. Assistenza legale chiara e tempestiva in civile, famiglia, lavoro, sovraindebitamento e ri", "c": "Area legale", "b": "L' Avvocato Domenico Martinelli guida lo studio ASOR – Avvocati Solidali Riuniti a Roma. Posizionamento chiaro: assistenza legale concreta e tempestiva per privati, famiglie e lavoratori. Esperienza trentennale, orari estesi e contatto tele"}, {"t": "Avvocato immigrazione Roma", "u": "/avvocato-immigrazione-roma/", "d": "Immigrazione a Roma: permessi di soggiorno, rinnovi, ricongiungimento familiare e ricorsi contro i dinieghi. Primo confronto con ASOR – Avv. Domenico Martinelli", "c": "Area legale", "b": "Per permessi di soggiorno , rinnovi, conversioni e ricongiungimento familiare puoi richiedere un primo confronto con ASOR Avvocati Solidali Riuniti , a Roma, per orientarti tra le pratiche e le scadenze."}, {"t": "Avvocato incidente stradale Roma", "u": "/avvocato-incidenti-stradali-roma/", "d": "Avvocato incidente stradale a Roma: risarcimento danni, gestione assicurativa e tutela del danneggiato. Chiama l'Avv. Domenico Martinelli: 06 86872978.", "c": "Area legale", "b": "Dopo un incidente stradale puoi contattare subito l' Avvocato Domenico Martinelli – ASOR. Assistenza per risarcimento danni e gestione del rapporto con le assicurazioni, a Roma."}, {"t": "Avvocato malasanità Roma", "u": "/avvocato-malasanita-roma/", "d": "Avvocato malasanità a Roma: errata diagnosi, responsabilità medica e danni da trasfusione. Primo confronto con l'Avv. Domenico Martinelli. 06 86872978.", "c": "Area legale", "b": "Per casi di malasanità, errata diagnosi o danni da trasfusione puoi richiedere un primo confronto con l' Avvocato Domenico Martinelli – ASOR Avvocati Solidali Riuniti, a Roma."}, {"t": "Avvocato recupero crediti Roma", "u": "/avvocato-recupero-crediti-roma/", "d": "Avvocato recupero crediti a Roma: insoluti, contratti e controversie per piccole imprese e privati. Appuntamento con l'Avv. Domenico Martinelli. 06 86872978.", "c": "Area legale", "b": "Per insoluti, contratti non rispettati o controversie commerciali puoi rivolgerti all' Avvocato Domenico Martinelli – ASOR. Assistenza a Roma per piccole imprese e privati."}, {"t": "Avvocato Roma", "u": "/avvocato-roma/", "d": "Avvocato a Roma: Avv. Domenico Martinelli – ASOR. Assistenza legale per privati e famiglie in civile, famiglia, lavoro, sovraindebitamento e risarcimento. Chiam", "c": "Area legale", "b": "Cerchi un avvocato a Roma ? L' Avvocato Domenico Martinelli – ASOR Avvocati Solidali Riuniti offre assistenza legale chiara, concreta e tempestiva per privati, famiglie e lavoratori. Studio in Viale delle Medaglie d'Oro 175, Roma . Telefono"}, {"t": "Avvocato sovraindebitamento Roma", "u": "/avvocato-sovraindebitamento-roma/", "d": "Avvocato sovraindebitamento a Roma: rate non sostenibili, pignoramenti e procedure per privati e famiglie. Contatta l'Avv. Domenico Martinelli. 06 86872978.", "c": "Area legale", "b": "Debiti, rate insostenibili o pignoramenti? L' Avvocato Domenico Martinelli – ASOR Avvocati Solidali Riuniti offre assistenza sul sovraindebitamento a Roma, con approccio chiaro e concreto."}, {"t": "Chi siamo - Avv. Domenico Martinelli", "u": "/chi-siamo.html", "d": "ASOR Avvocati Solidali Riuniti e l'Avvocato Domenico Martinelli: studio legale a Roma per tutela in diritto civile, famiglia, lavoro e risarcimento danni.", "c": "Lo studio", "b": "A.SO.R (Avvocati Solidali Riuniti) , con riferimento dell’ Avvocato Domenico Martinelli , è uno studio legale nato con lo scopo di prestare la propria assistenza secondo principi etici ispirati a criteri di solidarietà sociale e si rivolge "}, {"t": "Funzionamento", "u": "/funzionamento.html", "d": "", "c": "Lo studio", "b": "Dalla home page è possibile accedere direttamente al servizio richiesto, in questa fase verranno richiesti i dati principali relativi al caso in esame. Nel giro di qualche giorno, dopo aver analizzato i vostri dati, verrà inviata una email "}, {"t": "Codice etico", "u": "/funzionamento/codice-etico.html", "d": "", "c": "Lo studio", "b": "Con il presente Codice Etico, lo Studio Legale A.SO.R intende formalmente adottare i principi di solidarietà sociale, legittimità, congruità, trasparenza e comportamento a cui improntare la propria condotta . Tale impegno è diretto a determ"}, {"t": "Avvocati – Avv. Domenico Martinelli", "u": "/lo-studio/avvocati.html", "d": "Team legale ASOR guidato dall'Avvocato Domenico Martinelli a Roma: professionisti in diritto civile, famiglia, lavoro, sovraindebitamento e risarcimento danni.", "c": "Lo studio", "b": "Avv. Domenico Martinelli – ASOR \"Avvocati Solidali Riuniti\" si avvale di esperti professionisti specializzati nelle varie branche del diritto ed offre consulenza ed assistenza legale di alto livello, in tempi rapidi ed a costi contenuti. I "}, {"t": "Sedi Operative", "u": "/lo-studio/sedi-operative.html", "d": "", "c": "Lo studio", "b": "- Sede principale Roma (RM), Via Luigi Settembrini n. 30, CAP 00195, n. Tel. 06 86 872 978, mail asor@asor.info - Sede provinciale Pescara (PE), V.le Pindaro n.238, CAP 65127, n. Tel. 06 86 872 978, mail asor@asor.info - Sede provinciale Napol"}, {"t": "Partners ASOR", "u": "/lo-studio/partners-aira.html", "d": "", "c": "Lo studio", "b": "Enti ed associazioni di caratura nazionale hanno aderito al progetto AIRA fornendo supporto di carattere tecnico-scientifico ed organizzativo. Tra i principali sostenitori dell'associazione riteniamo opportuno menzionare: ESAARCO CISAL FASP"}, {"t": "Staff Tecnico Scientifico", "u": "/lo-studio/staff-tecnico-scientifico.html", "d": "", "c": "Lo studio", "b": "AREA LEGALE: Avv. Domenico Martinelli Avv. Massimiliano De Luca Avv. Antonello Lucangeli Avv. Vincenzo Dragone AREA MEDICO-LEGALE: Dott. Prof. Enrico Mei Dott. Giorgio Troiani Dott. Osvaldo Cipriani AREA ASSISTENZA PSICOLOGICA: Dott.ssa Eli"}];

  /* ---------- Ricerca: errori di battitura, sinonimi, radici delle parole ---------- */
  function norm(s) {
    return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[’']/g, ' ').replace(/[^a-z0-9 ]+/g, ' ').replace(/\s+/g, ' ').trim();
  }
  var STOP = {};
  ('il lo la i gli le un uno una di a da in con su per tra fra e ed o od che non mi ti si ci vi ne del dello della dei degli delle al allo alla ai agli alle ' +
   'dal dallo dalla dai dagli dalle nel nello nella nei negli nelle sul sullo sulla sui sugli sulle come cosa sono ho ha hai abbiamo hanno devo deve posso puo ' +
   'vorrei voglio mio mia miei mie tuo tua suo sua quale quali quando chi perche fare faccio fatto essere stato stata sto sta molto tanto anche ma se ' +
   'questo questa quello quella cui gia ancora poi piu meno bene buongiorno salve ciao grazie prego aiuto aiutare informazioni info vorremmo avere avete fate ' +
   'qualcosa qualcuno niente nulla tutto tutti era sia sei siamo siete io tu lui lei noi voi loro me te una uno ad ieri oggi domani').split(' ').forEach(function (w) { STOP[w] = 1; });

  /* parole diverse con lo stesso significato -> parola usata nelle domande */
  var SINONIMI = {
    cacciato: 'licenziato', cacciata: 'licenziato', mandato: 'licenziato', licenziata: 'licenziato', licenziano: 'licenziato', licenziare: 'licenziato',
    padrone: 'datore', titolare: 'datore', capo: 'datore', azienda: 'datore', ditta: 'datore',
    paga: 'stipendio', salario: 'stipendio', mensilita: 'stipendio', retribuzione: 'stipendio', pagato: 'stipendio',
    macchina: 'auto', automobile: 'auto', vettura: 'auto', motorino: 'moto', scooter: 'moto', bici: 'pedone', bicicletta: 'pedone',
    botta: 'incidente', tamponato: 'incidente', tamponamento: 'incidente', sinistro: 'incidente', scontro: 'incidente', urto: 'incidente', investita: 'investito',
    assicurazioni: 'assicurazione', compagnia: 'assicurazione', polizza: 'assicurazione',
    dottore: 'medico', medici: 'medico', chirurgo: 'medico', ospedali: 'ospedale', clinica: 'ospedale', operazione: 'intervento', operato: 'intervento', sbagliata: 'errore', sbaglio: 'errore', errori: 'errore',
    lasciarmi: 'separazione', lasciare: 'separazione', separare: 'separazione', separato: 'separazione', separata: 'separazione', separarsi: 'separazione',
    divorziare: 'divorzio', divorziato: 'divorzio', ex: 'coniuge', marito: 'coniuge', moglie: 'coniuge', figlio: 'figli', figlia: 'figli', bambino: 'figli', bambini: 'figli', mantenere: 'mantenimento', alimenti: 'mantenimento',
    debito: 'debiti', rate: 'debiti', rata: 'debiti', prestito: 'debiti', mutuo: 'debiti', finanziamento: 'debiti', banche: 'banca', pignorato: 'pignoramento', pignorano: 'pignoramento', pignorare: 'pignoramento',
    soldi: 'credito', prestati: 'credito', fattura: 'credito', fatture: 'credito', deve: 'credito',
    affittuario: 'inquilino', conduttore: 'inquilino', locatario: 'inquilino', affitto: 'canone', pigione: 'canone',
    passaporto: 'cittadinanza', italiana: 'cittadinanza', italiano: 'cittadinanza', straniero: 'permesso', stranieri: 'permesso', extracomunitario: 'permesso', questura: 'permesso', soggiornante: 'soggiorno',
    costi: 'costo', prezzi: 'costo', prezzo: 'costo', parcella: 'costo', onorario: 'costo', pagare: 'costo', gratuito: 'costo', gratis: 'costo', tariffa: 'costo',
    telefonare: 'chiamare', chiamo: 'chiamare', telefono: 'chiamare', cellulare: 'chiamare', numero: 'chiamare',
    aperti: 'orari', apertura: 'orari', chiusi: 'orari', ore: 'orari', orario: 'orari',
    indirizzo: 'dove', trovate: 'dove', sede: 'dove', ufficio: 'dove', arrivare: 'dove',
    whatsup: 'whatsapp', watsapp: 'whatsapp', wapp: 'whatsapp', messaggio: 'whatsapp',
    morta: 'morto', morti: 'morto', deceduta: 'morto', decesso: 'morto', mancato: 'morto', scomparso: 'morto',
    eredi: 'eredita', erede: 'eredita', testamento: 'eredita', successione: 'eredita'
  };

  function radice(w) {
    if (w.length <= 4) return w;
    return w.replace(/(zioni|zione|menti|mento|mente|ando|endo|ato|ata|ati|ate|ito|ita|iti|ite|are|ere|ire|i|e|a|o)$/, '');
  }
  function lev(a, b, max) {
    if (Math.abs(a.length - b.length) > max) return max + 1;
    var prev = [], cur, i, j;
    for (j = 0; j <= b.length; j++) prev[j] = j;
    for (i = 1; i <= a.length; i++) {
      cur = [i];
      var best = i;
      for (j = 1; j <= b.length; j++) {
        cur[j] = Math.min(prev[j] + 1, cur[j - 1] + 1, prev[j - 1] + (a.charAt(i - 1) === b.charAt(j - 1) ? 0 : 1));
        if (cur[j] < best) best = cur[j];
      }
      if (best > max) return max + 1;
      prev = cur;
    }
    return prev[b.length];
  }
  function parole(s) {
    return norm(s).split(' ').filter(function (w) { return w.length > 1 && !STOP[w]; });
  }
  function prepara(testo) {
    var set = {};
    parole(testo).forEach(function (w) {
      set[w] = 1; set[radice(w)] = 1;
      if (SINONIMI[w]) { set[SINONIMI[w]] = 1; set[radice(SINONIMI[w])] = 1; }
    });
    return set;
  }
  FAQ.forEach(function (f) { f.forte = prepara(f.q + ' ' + f.k); f.debole = prepara(f.a); });
  INDICE.forEach(function (p) { p.forte = prepara(p.t); p.medio = prepara(p.d); p.debole = prepara(p.b); });

  /* quanto una parola cercata corrisponde a un insieme di parole */
  function vale(w, set) {
    if (set[w]) return 1;
    var r = radice(w);
    if (r.length > 3 && set[r]) return 0.9;
    if (w.length < 5) return 0;
    var max = w.length >= 8 ? 2 : 1, k;
    for (k in set) {
      if (k.length < 4) continue;
      if (lev(w, k, max) <= max) return 0.7;
    }
    return 0;
  }
  /* vocabolario dell'assistente: serve a correggere le parole scritte male */
  var VOCAB = {};
  FAQ.forEach(function (f) { parole(f.q + ' ' + f.k).forEach(function (w) { VOCAB[w] = 1; }); });
  Object.keys(SINONIMI).forEach(function (w) { VOCAB[w] = 1; VOCAB[SINONIMI[w]] = 1; });
  function correggi(w) {
    if (VOCAB[w] || w.length < 4 || /\d/.test(w)) return w;
    var max = w.length >= 8 ? 2 : 1, best = w, bestD = max + 1, k, d;
    for (k in VOCAB) {
      if (k.length < 4) continue;
      d = lev(w, k, max);
      if (d < bestD) { bestD = d; best = k; }
    }
    return best;
  }
  function chiavi(testo) {
    var out = [];
    parole(testo).forEach(function (w) {
      w = correggi(w);
      var s = SINONIMI[w] || w;
      if (out.indexOf(s) < 0) out.push(s);
    });
    return out;
  }
  function cercaFaq(testo) {
    var q = chiavi(testo);
    if (!q.length) return [];
    return FAQ.map(function (f) {
      var p = 0, trovate = 0;
      q.forEach(function (w) {
        var v = Math.max(vale(w, f.forte) * 3, vale(w, f.debole));
        if (v > 0) trovate++;
        p += v;
      });
      p = p * (0.6 + 0.4 * trovate / q.length);
      return { f: f, p: p };
    }).filter(function (r) { return r.p >= 2; }).sort(function (a, b) { return b.p - a.p; }).slice(0, 3);
  }
  function cercaArticoli(testo, escludi) {
    var q = chiavi(testo);
    if (!q.length) return [];
    escludi = escludi || [];
    return INDICE.map(function (a) {
      var p = 0;
      q.forEach(function (w) { p += Math.max(vale(w, a.forte) * 3, vale(w, a.medio) * 2, vale(w, a.debole)); });
      return { a: a, p: p };
    }).filter(function (r) { return r.p >= 2.4 && escludi.indexOf(r.a.u) < 0; })
      .sort(function (x, y) { return y.p - x.p; }).slice(0, 4);
  }

  /* ---------- Domande suggerite in base alla pagina ---------- */
  function temaPagina() {
    var p = (location.pathname || '').toLowerCase();
    var mappa = [
      [/incident|infortunistica|sinistro|strisce|buche|guard-rail|moto|sicurezza-stradale|truffa/, 'strada'],
      [/malasanita|diagnosi|intervento/, 'salute'],
      [/lavoro|licenzia|mobbing|tfr|vertenza|stipendio|causa-di-servizio/, 'lavoro'],
      [/famiglia|divorzi|separazione|adozion|amministratore|mantenimento/, 'famiglia'],
      [/sovraindebitamento|esdebitazione|consumatore|debiti/, 'debiti'],
      [/cittadinanza|immigrazione/, 'stranieri'],
      [/crediti|civile|contratt|sfratto|responsabilita|legge-n-124/, 'civile'],
      [/contatt|privacy/, 'contatti'],
      [/studio|chi-siamo|martinelli|funzionamento|codice-etico|sedi|partners|staff/, 'studio']
    ];
    for (var i = 0; i < mappa.length; i++) if (mappa[i][0].test(p)) return mappa[i][1];
    return '';
  }
  var IN_EVIDENZA = ['Come funziona il primo contatto?', 'Ho avuto un incidente stradale: cosa devo fare?', 'Sono stato licenziato: cosa faccio?'];
  function domandePagina() {
    var t = temaPagina();
    var lista = t ? FAQ.filter(function (f) { return f.c === t; }) : FAQ.filter(function (f) { return IN_EVIDENZA.indexOf(f.q) >= 0; });
    return lista.slice(0, 3);
  }

  /* ---------- Stile ---------- */
  var css = '' +
    '.asor-va{--va-navy:#1c2b3a;--va-gold:#c29032;--va-ink:#1f2933;--va-muted:#5b6672;position:fixed;right:22px;bottom:58px;z-index:99990;font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;transition:opacity .25s ease,transform .25s ease}' +
    '.asor-va *{box-sizing:border-box}' +
    '.asor-va .va-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}' +
    '.asor-va__launcher{display:flex;align-items:center;gap:10px;border:2px solid var(--va-gold);background:var(--va-navy);color:#fff;border-radius:999px;padding:8px 18px 8px 8px;cursor:pointer;box-shadow:0 10px 28px rgba(16,24,33,.35);font:600 14px/1 Poppins,system-ui,sans-serif;transition:transform .2s ease;margin-left:auto}' +
    '.asor-va__launcher:hover{transform:translateY(-2px)}' +
    '.asor-va__launcher:focus-visible,.asor-va button:focus-visible,.asor-va a:focus-visible,.asor-va input:focus-visible{outline:3px solid #f2c46d;outline-offset:2px}' +
    '.asor-va__avatar{width:40px;height:40px;border-radius:50%;background:#fff url(' + JSON.stringify(url('/images/Logo-ASOR-200px.png')) + ') center/88% no-repeat;flex:0 0 auto}' +
    '.asor-va__panel{position:absolute;right:0;bottom:0;width:390px;max-width:calc(100vw - 24px);height:min(620px,calc(100vh - 90px));background:#fff;border-radius:14px;box-shadow:0 24px 60px rgba(16,24,33,.38);display:none;flex-direction:column;overflow:hidden;border:1px solid rgba(28,43,58,.12)}' +
    '.asor-va.is-open .asor-va__panel{display:flex}.asor-va.is-open .asor-va__launcher,.asor-va.is-open .asor-va__bubble{display:none}' +
    '.asor-va__head{background:var(--va-navy);color:#fff;padding:14px 14px 12px 16px;display:flex;align-items:center;gap:12px;border-bottom:3px solid var(--va-gold)}' +
    '.asor-va__head strong{display:block;font:400 19px/1.2 "Playfair Display",Georgia,serif;color:#fff}' +
    '.asor-va__head span{display:block;font-size:12px;color:rgba(255,255,255,.78);margin-top:2px}' +
    '.asor-va__close{margin-left:auto;background:transparent;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:4px 8px}' +
    '.asor-va__body{flex:1;overflow-y:auto;padding:14px;background:#f6f4ef;-webkit-overflow-scrolling:touch}' +
    '.asor-va__msg{max-width:92%;margin:0 0 10px;padding:10px 13px;border-radius:12px;font-size:14px;line-height:1.5;color:var(--va-ink);background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.06)}' +
    '.asor-va__msg--me{margin-left:auto;background:var(--va-navy);color:#fff}' +
    '.asor-va__msg b{color:var(--va-navy)}' +
    '.asor-va__links{display:flex;flex-wrap:wrap;gap:6px;margin-top:9px}' +
    '.asor-va__links a{display:inline-block;padding:6px 10px;border-radius:6px;border:1px solid var(--va-gold);color:var(--va-navy)!important;background:#fffaf0;font-size:12.5px;font-weight:600;text-decoration:none!important;line-height:1.3}' +
    '.asor-va__links a:hover{background:var(--va-gold);color:#fff!important}' +
    '.asor-va__arts{list-style:none;margin:8px 0 0;padding:0}' +
    '.asor-va__arts li{margin:0 0 6px;padding:0;list-style:none}' +
    '.asor-va__arts a{display:block;padding:8px 10px;border-radius:8px;background:#fbfaf7;border:1px solid #e6e1d6;text-decoration:none!important;color:var(--va-ink)!important}' +
    '.asor-va__arts a:hover{border-color:var(--va-gold);background:#fffaf0}' +
    '.asor-va__arts small{display:block;font-size:10.5px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--va-gold)}' +
    '.asor-va__arts span{display:block;font-size:13px;font-weight:600;line-height:1.35;color:var(--va-navy)}' +
    '.asor-va__chips{display:flex;flex-wrap:wrap;gap:6px;margin:4px 0 10px}' +
    '.asor-va__chip{border:1px solid rgba(28,43,58,.25);background:#fff;color:var(--va-navy);border-radius:999px;padding:6px 11px;font:600 12.5px/1.25 Poppins,system-ui,sans-serif;cursor:pointer;text-align:left}' +
    '.asor-va__chip:hover{border-color:var(--va-gold);background:#fffaf0}' +
    '.asor-va__chip--q{border-radius:8px;width:100%;font-weight:500}' +
    '.asor-va__form{display:flex;gap:8px;padding:10px;border-top:1px solid #e6e1d6;background:#fff}' +
    '.asor-va__form input{flex:1;min-width:0;border:1px solid #cfd5db;border-radius:8px;padding:10px 12px;font:16px/1.2 Poppins,system-ui,sans-serif;color:var(--va-ink)}' +
    '.asor-va__form button{border:0;background:var(--va-gold);color:#fff;border-radius:8px;padding:0 14px;font:600 14px Poppins,system-ui,sans-serif;cursor:pointer}' +
    '.asor-va__note{font-size:11px;color:var(--va-muted);text-align:center;padding:0 10px 8px;background:#fff}' +
    /* fumetto di saluto */
    '.asor-va__bubble{position:absolute;right:0;bottom:calc(100% + 12px);width:300px;max-width:calc(100vw - 24px);background:#fff;border-radius:14px;box-shadow:0 16px 40px rgba(16,24,33,.30);border:1px solid rgba(28,43,58,.12);padding:14px 14px 10px;display:none;animation:asorVaIn .35s ease}' +
    '.asor-va__bubble::after{content:"";position:absolute;right:26px;bottom:-8px;width:16px;height:16px;background:#fff;transform:rotate(45deg);border-right:1px solid rgba(28,43,58,.12);border-bottom:1px solid rgba(28,43,58,.12)}' +
    '.asor-va.has-bubble .asor-va__bubble{display:block}' +
    '.asor-va__bubble p{margin:0 22px 8px 0;font-size:14px;line-height:1.45;color:var(--va-ink)}' +
    '.asor-va__bubble p b{color:var(--va-navy)}' +
    '.asor-va__bubble .asor-va__chips{margin:0}' +
    '.asor-va__bubble-x{position:absolute;top:6px;right:6px;border:0;background:transparent;color:var(--va-muted);font-size:20px;line-height:1;cursor:pointer;padding:4px 7px}' +
    '@keyframes asorVaIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}' +
    '@media (max-width:912px){.asor-va{right:12px;bottom:84px}.asor-va__launcher{padding:6px}.asor-va__launcher-label{display:none}.asor-va__panel{position:fixed;right:8px;left:8px;bottom:80px;width:auto;max-width:none;height:min(560px,calc(100vh - 100px))}.asor-va__bubble{width:min(290px,calc(100vw - 30px))}.asor-va__bubble .asor-va__chip--q:nth-child(n+3){display:none}}' +
    '@media (min-width:913px) and (max-width:1499px),(min-width:913px) and (max-height:859px){.asor-va__launcher{padding:6px}.asor-va__launcher .asor-va__launcher-label{display:none}.asor-va__launcher:hover .asor-va__launcher-label{display:inline;padding-right:10px}}' +
    '.asor-va.is-attesa:not(.is-open){opacity:0;pointer-events:none;transform:translateY(12px)}' +
    '@media (prefers-reduced-motion:reduce){.asor-va,.asor-va__bubble,.asor-va__launcher{animation:none!important;transition:none!important}}' +
    '@media print{.asor-va{display:none!important}}';

  /* ---------- Interfaccia ---------- */
  function el(tag, cls, html) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (html != null) e.innerHTML = html;
    return e;
  }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function memoria(k, v) {
    try {
      if (v === undefined) return window.sessionStorage.getItem('asorVa_' + k);
      window.sessionStorage.setItem('asorVa_' + k, v);
    } catch (e) { return null; }
    return null;
  }

  function init() {
    var st = el('style'); st.textContent = css; document.head.appendChild(st);

    var root = el('div', 'asor-va');
    root.innerHTML =
      '<div class="asor-va__bubble" role="dialog" aria-label="Suggerimenti dell’assistente ASOR">' +
        '<button type="button" class="asor-va__bubble-x" aria-label="Chiudi suggerimenti">&times;</button>' +
        '<p><b>Posso aiutarti?</b> Ecco le domande più frequenti:</p><div class="asor-va__chips"></div></div>' +
      '<button type="button" class="asor-va__launcher" aria-expanded="false" aria-controls="asor-va-panel">' +
        '<span class="asor-va__avatar" aria-hidden="true"></span><span class="asor-va__launcher-label">Hai una domanda?</span>' +
        '<span class="va-sr">Apri l’assistente virtuale ASOR</span>' +
      '</button>' +
      '<div class="asor-va__panel" id="asor-va-panel" role="dialog" aria-label="Assistente virtuale ASOR">' +
        '<div class="asor-va__head"><span class="asor-va__avatar" aria-hidden="true"></span>' +
          '<div><strong>Assistente ASOR</strong><span>Risposte rapide su studio, servizi e articoli</span></div>' +
          '<button type="button" class="asor-va__close" aria-label="Chiudi">&times;</button></div>' +
        '<div class="asor-va__body" aria-live="polite"></div>' +
        '<form class="asor-va__form" autocomplete="off"><label class="va-sr" for="asor-va-q">Scrivi la tua domanda</label>' +
          '<input id="asor-va-q" type="text" placeholder="Scrivi una domanda o un argomento…" maxlength="160" />' +
          '<button type="submit">Invia</button></form>' +
        '<div class="asor-va__note">Assistente automatico: non sostituisce il parere dell’avvocato.</div>' +
      '</div>';
    document.body.appendChild(root);

    var body = root.querySelector('.asor-va__body');
    var input = root.querySelector('input');
    var launcher = root.querySelector('.asor-va__launcher');
    var bubble = root.querySelector('.asor-va__bubble');
    var started = false;

    function scroll() { body.scrollTop = body.scrollHeight; }
    function linksHtml(l) {
      if (!l || !l.length) return '';
      return '<div class="asor-va__links">' + l.map(function (x) {
        var h = url(x.h), ext = /^https?:/.test(h);
        return '<a href="' + esc(h) + '"' + (ext ? ' target="_blank" rel="noopener"' : '') + ' data-asor-cta="assistente">' + esc(x.t) + '</a>';
      }).join('') + '</div>';
    }
    function artsHtml(lista) {
      return '<ul class="asor-va__arts">' + lista.map(function (r) {
        return '<li><a href="' + esc(url(r.a.u)) + '" data-asor-cta="assistente_articolo"><small>' + esc(r.a.c) + '</small><span>' + esc(r.a.t) + '</span></a></li>';
      }).join('') + '</ul>';
    }
    function bot(html) { var m = el('div', 'asor-va__msg', html); body.appendChild(m); scroll(); return m; }
    function io(text) { body.appendChild(el('div', 'asor-va__msg asor-va__msg--me', esc(text))); scroll(); }
    function chips(list, cls, dove) {
      var w = dove || el('div', 'asor-va__chips');
      w.innerHTML = '';
      list.forEach(function (it) {
        var b = el('button', 'asor-va__chip' + (cls ? ' ' + cls : ''), esc(it.label));
        b.type = 'button';
        b.addEventListener('click', it.go);
        w.appendChild(b);
      });
      if (!dove) { body.appendChild(w); scroll(); }
    }
    function chipDomanda(f) { return { label: f.q, go: function () { apri(true); io(f.q); rispondi(f); } }; }
    function rispondi(f, scritto) {
      bot('<b>' + esc(f.q) + '</b><br>' + esc(f.a) + linksHtml(f.l));
      var gia = (f.l || []).map(function (x) { return x.h; });
      var arts = scritto ? cercaArticoli(scritto, gia) : [];
      cercaArticoli(f.q + ' ' + f.k, gia).forEach(function (r) {
        if (!arts.some(function (x) { return x.a.u === r.a.u; })) arts.push(r);
      });
      arts = arts.slice(0, 2);
      if (arts.length) bot('Articoli che possono esserti utili:' + artsHtml(arts));
      altro();
    }
    function altro() {
      chips([{ label: '← Torna ai temi', go: temi }, { label: 'Parla con lo studio', go: function () { io('Parla con lo studio'); bot('Puoi chiamarci o chiedere di essere ricontattato:' + linksHtml(CONTATTI)); altro(); } }]);
    }
    function tema(c, nome) {
      io(nome);
      bot('Ecco le domande su <b>' + esc(nome) + '</b>:');
      chips(FAQ.filter(function (f) { return f.c === c; }).map(chipDomanda), 'asor-va__chip--q');
    }
    function temi() {
      bot('Scegli un argomento oppure scrivi la tua domanda qui sotto, anche con parole tue.');
      chips(TEMI.map(function (t) { return { label: t[1], go: function () { tema(t[0], t[1]); } }; }));
    }
    function start() {
      if (started) return;
      started = true;
      bot('Buongiorno! Sono l’assistente virtuale di <b>ASOR – Avvocati Solidali Riuniti</b>. Ti aiuto a trovare risposte, pagine e articoli del sito.');
      var t = temaPagina(), nome = '';
      TEMI.forEach(function (x) { if (x[0] === t) nome = x[1]; });
      if (nome) {
        bot('Stai leggendo una pagina su <b>' + esc(nome) + '</b>: ecco le domande più utili.');
        chips(FAQ.filter(function (f) { return f.c === t; }).slice(0, 5).map(chipDomanda), 'asor-va__chip--q');
        bot('Oppure scegli un altro argomento:');
        chips(TEMI.map(function (x) { return { label: x[1], go: function () { tema(x[0], x[1]); } }; }));
      } else {
        temi();
      }
    }
    function nascondiFumetto() { root.classList.remove('has-bubble'); }
    function apri(silenzioso) {
      nascondiFumetto(); memoria('saluto', '1');
      root.classList.add('is-open'); launcher.setAttribute('aria-expanded', 'true');
      start();
      if (!silenzioso) setTimeout(function () { input.focus({ preventScroll: true }); }, 60);
    }
    function chiudi() { root.classList.remove('is-open'); launcher.setAttribute('aria-expanded', 'false'); launcher.focus(); }

    launcher.addEventListener('click', function () { apri(false); });
    root.querySelector('.asor-va__close').addEventListener('click', chiudi);
    root.querySelector('.asor-va__bubble-x').addEventListener('click', function () { nascondiFumetto(); memoria('saluto', '1'); });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      if (root.classList.contains('is-open')) chiudi();
      else if (root.classList.contains('has-bubble')) { nascondiFumetto(); memoria('saluto', '1'); }
    });
    root.querySelector('form').addEventListener('submit', function (e) {
      e.preventDefault();
      var t = input.value.trim();
      if (!t) return;
      input.value = '';
      io(t);
      var r = cercaFaq(t);
      if (r.length) {
        rispondi(r[0].f, t);
        if (r.length > 1) {
          bot('Potrebbe interessarti anche:');
          chips(r.slice(1).map(function (x) { return { label: x.f.q, go: function () { io(x.f.q); rispondi(x.f); } }; }), 'asor-va__chip--q');
        }
        return;
      }
      var arts = cercaArticoli(t);
      if (arts.length) {
        bot('Non ho una risposta pronta, ma nel sito ho trovato questi articoli e pagine:' + artsHtml(arts));
        altro();
        return;
      }
      bot('Non ho trovato una risposta precisa. Prova con parole come “incidente”, “licenziamento”, “debiti” o “orari”, oppure parla direttamente con lo studio:' + linksHtml(CONTATTI));
      altro();
    });

    /* In home, su schermi stretti, il pulsante compare dopo aver iniziato a scorrere
       (in apertura coprirebbe la quarta scheda delle aree legali). */
    /* nel sito a volte scorre il <body> invece della finestra: si leggono entrambi */
    function scorrimento() {
      return Math.max(window.pageYOffset || 0, document.documentElement.scrollTop || 0, document.body.scrollTop || 0);
    }
    function attesa() {
      var home = document.body.classList.contains('asor-home');
      var w = window.innerWidth || 0;
      root.classList.toggle('is-attesa', home && w > 912 && w < 1200 && scorrimento() < 120);
    }
    attesa();
    document.addEventListener('scroll', attesa, { passive: true, capture: true });
    window.addEventListener('resize', attesa);

    /* Fumetto "Posso aiutarti?": una volta per visita, dopo qualche secondo */
    chips(domandePagina().map(chipDomanda), 'asor-va__chip--q', bubble.querySelector('.asor-va__chips'));
    if (!memoria('saluto')) {
      setTimeout(function () {
        if (root.classList.contains('is-open') || memoria('saluto')) return;
        if (root.classList.contains('is-attesa')) {
          var aspetta = function () {
            if (root.classList.contains('is-attesa')) return;
            document.removeEventListener('scroll', aspetta, true);
            if (!root.classList.contains('is-open') && !memoria('saluto')) { root.classList.add('has-bubble'); memoria('saluto', '1'); }
          };
          document.addEventListener('scroll', aspetta, { passive: true, capture: true });
          return;
        }
        root.classList.add('has-bubble');
        memoria('saluto', '1');
        if ((window.innerWidth || 0) <= 912) setTimeout(nascondiFumetto, 15000);
      }, SALUTO_DOPO_MS);
    }

    window.asorAssistenteApri = function () { apri(false); };
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
