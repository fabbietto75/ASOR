/**
 * ASOR – Assistente virtuale (dicembre 2026, Cavalieri Design)
 * Pulsante in basso a destra con 30 domande e risposte su studio, servizi e articoli.
 * Funziona senza server e senza intelligenza artificiale: cerca per parole chiave
 * nelle domande qui sotto. Non salva né invia nulla di ciò che l'utente scrive.
 *
 * Per modificare domande, risposte o collegamenti: modificare l'elenco FAQ.
 * I collegamenti si scrivono come sul sito vero (es. '/contattaci.php').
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

  function url(p) {
    if (/^(https?:|tel:|mailto:|#)/.test(p)) return p;
    if (STATIC) p = p.replace(/\.php(?=$|[?#])/, '.html');
    return BASE + p;
  }

  /* ---------- 30 domande e risposte ---------- */
  var L = function (t, h) { return { t: t, h: h }; };
  var CONTATTI = [L('Chiama ' + TEL_TXT, 'tel:' + TEL), L('Richiedi di essere ricontattato', '/contattaci.php')];

  var FAQ = [
    { c: 'studio', q: 'Che cos’è ASOR?', k: 'asor cos chi siete studio avvocati solidali riuniti associazione',
      a: 'A.SO.R – Avvocati Solidali Riuniti è uno studio legale di Roma che si ispira a principi di solidarietà sociale: analizza la situazione di ogni persona per trovare la soluzione più adatta, in ambito stragiudiziale e giudiziale.',
      l: [L('Chi siamo', '/chi-siamo.php'), L('Come funziona', '/funzionamento.php')] },
    { c: 'studio', q: 'Chi è l’Avvocato Domenico Martinelli?', k: 'martinelli domenico avvocato chi titolare',
      a: 'L’Avv. Domenico Martinelli guida lo studio ASOR a Roma, con un’esperienza trentennale. Si avvale di avvocati, medici legali e specialisti che hanno sottoscritto il codice etico dello studio.',
      l: [L('Avv. Domenico Martinelli', '/avvocato-domenico-martinelli/'), L('Gli avvocati', '/lo-studio/avvocati.php'), L('Codice etico', '/funzionamento/codice-etico.php')] },
    { c: 'studio', q: 'Dove si trova lo studio?', k: 'dove indirizzo sede sedi studio roma viale medaglie oro avezzano carsoli come arrivare',
      a: 'Lo studio si trova a Roma, in Viale delle Medaglie d’Oro 175 (00136). Ci sono anche sedi zonali, ad esempio ad Avezzano e Carsoli.',
      l: [L('Sedi operative', '/lo-studio/sedi-operative.php'), L('Apri in Google Maps', 'https://www.google.com/maps/search/?api=1&query=Viale+delle+Medaglie+d%27Oro+175+Roma')] },
    { c: 'studio', q: 'Quali sono gli orari?', k: 'orari orario aperti quando sabato apertura',
      a: 'Dal lunedì al venerdì dalle 9:00 alle 20:30, il sabato dalle 9:00 alle 13:00.',
      l: CONTATTI },
    { c: 'contatti', q: 'Come posso contattarvi?', k: 'contatto contattare telefono numero chiamare email mail scrivere',
      a: 'Puoi chiamare lo ' + TEL_TXT + ', scrivere a ' + MAIL + ' oppure compilare il modulo “Richiedi di essere ricontattato”: verrai richiamato nella fascia oraria che preferisci.',
      l: [L('Chiama ' + TEL_TXT, 'tel:' + TEL), L('Scrivi una email', 'mailto:' + MAIL), L('Modulo contatti', '/contattaci.php')] },
    { c: 'contatti', q: 'Come funziona il primo contatto?', k: 'primo contatto funziona appuntamento consulenza iniziare come si fa procedura',
      a: 'Ci racconti in breve l’area del problema (al telefono, via email o con il modulo). Un professionista ti ricontatta, ti dice quali documenti servono e valuta con te i passi successivi.',
      l: [L('Primo contatto', '/funzionamento.php')].concat(CONTATTI) },
    { c: 'contatti', q: 'Il primo contatto ha un costo?', k: 'costo costa prezzo gratis gratuito pagare tariffe parcella quanto',
      a: 'Il primo contatto è senza impegno: serve a capire la tua situazione. Se poi decidi di affidare l’incarico, modalità e costi ti vengono spiegati con chiarezza dal professionista prima di iniziare.',
      l: CONTATTI },
    { c: 'contatti', q: 'Posso essere richiamato?', k: 'richiamare richiamata ricontattato richiamami modulo form',
      a: 'Sì. Compila il modulo con nome, email, area del problema e la fascia oraria che preferisci. Non serve scrivere dettagli riservati.',
      l: [L('Richiedi di essere ricontattato', '/contattaci.php')] },
    { c: 'contatti', q: 'Posso scrivervi su WhatsApp?', k: 'whatsapp whats app messaggio chat',
      a: WA ? 'Sì, puoi scriverci su WhatsApp: indica solo l’area del problema e quando preferisci essere ricontattato.'
            : 'Per ora il modo più rapido è la telefonata allo ' + TEL_TXT + ' oppure il modulo di richiamata.',
      l: WA ? [L('Scrivi su WhatsApp', 'https://wa.me/' + WA + '?text=' + encodeURIComponent('Buongiorno, vorrei un primo contatto con lo studio ASOR.'))].concat(CONTATTI) : CONTATTI },
    { c: 'aree', q: 'Di cosa vi occupate?', k: 'aree servizi materie occupate fate settori specializzazioni',
      a: 'Diritto civile, diritto del lavoro, diritto di famiglia, sovraindebitamento, incidenti stradali, malasanità, recupero crediti, cittadinanza e immigrazione.',
      l: [L('Diritto civile', '/avvocato-diritto-civile-roma/'), L('Lavoro', '/avvocato-del-lavoro-roma/'), L('Famiglia', '/avvocato-diritto-famiglia-roma/'), L('Sovraindebitamento', '/avvocato-sovraindebitamento-roma/'), L('Incidenti stradali', '/avvocato-incidenti-stradali-roma/'), L('Malasanità', '/avvocato-malasanita-roma/'), L('Cittadinanza', '/avvocato-cittadinanza-roma/'), L('Immigrazione', '/avvocato-immigrazione-roma/')] },
    { c: 'strada', q: 'Ho avuto un incidente stradale: cosa devo fare?', k: 'incidente stradale sinistro auto moto scontro tamponamento investito pedone assicurazione cid constatazione risarcimento danni',
      a: 'Metti al sicuro te e gli altri, chiama i soccorsi se ci sono feriti, raccogli dati dei veicoli, testimoni e foto, e conserva referti e ricevute. La guida spiega i passi uno per uno.',
      l: [L('Cosa fare dopo un incidente', '/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.php'), L('Avvocato incidenti stradali', '/avvocato-incidenti-stradali-roma/'), L('Sinistro con soli danni', '/servizi/sinistro-stradale-solo-danni.php')] },
    { c: 'strada', q: 'Posso chiedere i danni per una buca in strada?', k: 'buca buche strada manto stradale comune gestore caduta',
      a: 'In molti casi sì: il gestore della strada può essere responsabile dei danni causati da buche non segnalate. Conta documentare subito il punto, i danni e le cure.',
      l: [L('Risarcimento per buche stradali', '/articoli/infortunistica-stradale/91-risarcimento-per-buche-stradali-quando-e-possibile-e-come-chiederlo.php'), L('Quando la colpa è del gestore', '/articoli/normativa/47-buche-stradali-quando-la-colpa-e-del-gestore.php')] },
    { c: 'salute', q: 'Penso di aver subito un errore medico', k: 'malasanita errore medico medica diagnosi errata sbagliata ospedale intervento chirurgico trasfusione responsabilita sanitaria',
      a: 'Si parte dalla documentazione: cartelle cliniche, referti ed esami. Lo studio ti aiuta a capire cosa raccogliere e valuta il caso con il supporto di medici legali.',
      l: [L('Avvocato malasanità', '/avvocato-malasanita-roma/'), L('Danno da errata diagnosi', '/articoli/diritto-civile/77-risarcimento-del-danno-per-errata-diagnosi-2.php')] },
    { c: 'lavoro', q: 'Sono stato licenziato: cosa faccio?', k: 'licenziato licenziamento lettera impugnare impugnazione giusta causa 60 giorni lavoro',
      a: 'Non aspettare: per contestare un licenziamento ci sono termini brevi. Conserva la lettera e il contratto e chiedi subito una valutazione.',
      l: [L('Cosa fare dopo un licenziamento', '/articoli/lavoro/cosa-fare-dopo-un-licenziamento-a-roma.php'), L('Avvocato del lavoro', '/avvocato-del-lavoro-roma/')] },
    { c: 'lavoro', q: 'Il datore di lavoro non mi paga lo stipendio', k: 'stipendio non pagato busta paga retribuzione arretrati datore vertenza',
      a: 'Raccogli contratto, buste paga ed estratti conto. Si può partire da una richiesta formale e, se serve, da una vertenza.',
      l: [L('Stipendio non pagato', '/articoli/lavoro/stipendio-non-pagato-cosa-fare-a-roma.php'), L('Vertenza contro il datore di lavoro', '/articoli/lavoro/69-vertenza-sindacale-contro-il-datore-di-lavoro-quando-farla-tempi-e-costi.php')] },
    { c: 'lavoro', q: 'Subisco mobbing sul lavoro', k: 'mobbing vessazioni demansionamento capo colleghi stress lavoro',
      a: 'È importante annotare episodi, date e testimoni e conservare email o messaggi. La guida spiega come difendersi.',
      l: [L('Mobbing sul lavoro', '/articoli/lavoro/73-mobbing-sul-lavoro-cos-e-come-difendersi-e-farsi-risarcire.php'), L('Avvocato del lavoro', '/avvocato-del-lavoro-roma/')] },
    { c: 'lavoro', q: 'Come si calcola il TFR?', k: 'tfr liquidazione trattamento fine rapporto calcolo buonuscita',
      a: 'Il TFR si accantona ogni anno in base alla retribuzione e viene rivalutato. L’articolo spiega il calcolo e cosa fare se non viene pagato.',
      l: [L('TFR: cos’è e come si calcola', '/articoli/lavoro/72-trattamento-di-fine-rapporto-tfr-cos-e-e-come-si-calcola-la-liquidazione.php')] },
    { c: 'famiglia', q: 'Voglio separarmi o divorziare', k: 'separazione divorzio separarmi divorziare coniuge marito moglie consensuale giudiziale affidamento figli',
      a: 'Si può procedere in modo consensuale o giudiziale. Ti aiutiamo a capire documenti, affidamento dei figli e mantenimento.',
      l: [L('Separazione e divorzio: primi passi', '/articoli/diritto-di-famiglia/separazione-e-divorzio-a-roma-documenti-e-primi-passi.php'), L('Differenza tra separazione e divorzio', '/articoli/diritto-civile/66-che-differenza-c-e-tra-separazione-e-divorzio.php'), L('Avvocato diritto di famiglia', '/avvocato-diritto-famiglia-roma/')] },
    { c: 'famiglia', q: 'Come funziona l’assegno di mantenimento?', k: 'assegno mantenimento alimenti figli ex coniuge importo',
      a: 'L’assegno dipende dai redditi e dalle esigenze delle parti e dei figli, e può essere rivisto se le condizioni cambiano.',
      l: [L('L’assegno di mantenimento', '/articoli/diritto-di-famiglia/81-l-assegno-di-mantenimento-in-sede-di-separazione-e-divorzio.php')] },
    { c: 'famiglia', q: 'Informazioni su adozioni e amministratore di sostegno', k: 'adozione adozioni adottare amministratore sostegno anziano tutela incapace',
      a: 'Sul sito trovi due guide: una su adozioni nazionali e internazionali, una sulla nomina dell’amministratore di sostegno.',
      l: [L('Adozioni', '/articoli/diritto-di-famiglia/79-adozioni-nazionali-e-internazionali-differenze-tempi-e-requisiti.php'), L('Amministratore di sostegno', '/articoli/diritto-di-famiglia/80-nomina-dell-amministratore-di-sostegno-criteri-oggettivi-per-operare-la-scelta.php')] },
    { c: 'debiti', q: 'Ho troppi debiti e non riesco a pagarli', k: 'debiti sovraindebitamento non riesco pagare rate finanziaria banca pignoramento esecuzione crisi',
      a: 'La legge prevede procedure di sovraindebitamento per privati e famiglie in difficoltà. Valutiamo insieme la tua situazione e lo strumento più adatto.',
      l: [L('Sovraindebitamento per un privato', '/articoli/sovraindebitamento/come-funziona-il-sovraindebitamento-per-un-privato-a-roma.php'), L('Avvocato sovraindebitamento', '/avvocato-sovraindebitamento-roma/'), L('Guida al sovraindebitamento', '/articoli/sovraindebitamento/89-guida-al-sovraindebitamento.php')] },
    { c: 'debiti', q: 'Cos’è l’esdebitazione?', k: 'esdebitazione liberarsi debiti cancellare piano consumatore rinegoziazione',
      a: 'È la liberazione dai debiti residui al termine di una procedura di sovraindebitamento, se ci sono i requisiti. Collegato: il piano del consumatore.',
      l: [L('Come ottenere l’esdebitazione', '/articoli/sovraindebitamento/88-come-ottenere-l-esdebitazione.php'), L('Piano del consumatore', '/articoli/sovraindebitamento/87-piano-del-consumatore-guida-alla-rinegoziazione-del-debito.php')] },
    { c: 'civile', q: 'Devo recuperare un credito', k: 'credito recupero crediti insoluto fattura non pagata debitore decreto ingiuntivo soldi prestati',
      a: 'Si parte da un sollecito formale e, se serve, si passa alle vie legali come il decreto ingiuntivo.',
      l: [L('Recuperare un credito in 4 passi', '/articoli/diritto-civile/65-recuperare-un-credito-in-4-passi.php'), L('Avvocato recupero crediti', '/avvocato-recupero-crediti-roma/')] },
    { c: 'civile', q: 'L’inquilino non paga l’affitto', k: 'sfratto morosita affitto inquilino canone locazione casa proprietario',
      a: 'Con lo sfratto per morosità il proprietario può chiedere il rilascio dell’immobile e il pagamento dei canoni. La guida rapida spiega i passaggi.',
      l: [L('Sfratto per morosità', '/articoli/diritto-civile/64-sfratto-per-morosita-una-guida-rapida.php'), L('Avvocato diritto civile', '/avvocato-diritto-civile-roma/')] },
    { c: 'civile', q: 'Come funziona una causa civile?', k: 'causa civile processo tribunale giudice tempi udienza contratto',
      a: 'L’articolo spiega le fasi principali di una causa civile. Trovi anche una guida sugli elementi essenziali del contratto.',
      l: [L('Come funziona una causa civile', '/articoli/diritto-civile/67-come-funziona-una-causa-civile.php'), L('Elementi essenziali del contratto', '/articoli/diritto-civile/68-gli-elementi-essenziali-del-contratto.php')] },
    { c: 'stranieri', q: 'Vorrei la cittadinanza italiana', k: 'cittadinanza italiana italiano passaporto residenza matrimonio discendenza iure sanguinis naturalizzazione',
      a: 'Si può chiedere per residenza, matrimonio o discendenza, con requisiti e documenti diversi. Verifichiamo insieme il tuo caso, anche se la domanda è già stata presentata.',
      l: [L('Cittadinanza italiana', '/avvocato-cittadinanza-roma/')] },
    { c: 'stranieri', q: 'Ho bisogno di aiuto per il permesso di soggiorno', k: 'permesso soggiorno immigrazione straniero rinnovo questura ricongiungimento familiare diniego visto',
      a: 'Assistiamo per rilascio, rinnovo e conversione del permesso, ricongiungimento familiare e ricorsi contro i dinieghi. Se hai ricevuto un diniego, chiama subito: i termini sono brevi.',
      l: [L('Immigrazione', '/avvocato-immigrazione-roma/')] },
    { c: 'contatti', q: 'Cosa devo scrivere nel modulo? E la privacy?', k: 'privacy dati riservatezza riservato modulo scrivere cosa cookie',
      a: 'Nel modulo basta l’area generale (es. famiglia, lavoro, debiti) e la fascia oraria. I dettagli riservati si affrontano solo con il professionista.',
      l: [L('Privacy e cookie', '/contattaci/privacy-cookies.php'), L('Modulo contatti', '/contattaci.php')] },
    { c: 'contatti', q: 'Quali documenti devo preparare?', k: 'documenti preparare portare servono carte',
      a: 'Dipende dal caso: in generale documento d’identità, eventuali contratti, lettere ricevute, referti o verbali. Al primo contatto ti diciamo con precisione cosa serve.',
      l: CONTATTI },
    { c: 'articoli', q: 'Dove trovo gli articoli e le guide?', k: 'articoli guide approfondimenti news notizie normativa leggere blog',
      a: 'Gli articoli sono divisi per argomento nel menu “Approfondimenti”. Eccoli tutti:',
      l: [L('Diritto civile', '/articoli/diritto-civile.php'), L('Lavoro', '/articoli/lavoro.php'), L('Famiglia', '/articoli/diritto-di-famiglia.php'), L('Sovraindebitamento', '/articoli/sovraindebitamento.php'), L('Infortunistica stradale', '/articoli/infortunistica-stradale.php'), L('Normativa', '/articoli/normativa.php'), L('News', '/articoli/news.php'), L('Domande frequenti', '/domande-frequenti-f-a-q.php')] }
  ];

  var TEMI = [
    ['studio', 'Lo studio'], ['contatti', 'Contatti'], ['strada', 'Incidenti'], ['salute', 'Malasanità'],
    ['lavoro', 'Lavoro'], ['famiglia', 'Famiglia'], ['debiti', 'Debiti'], ['civile', 'Civile'],
    ['stranieri', 'Cittadinanza e immigrazione'], ['articoli', 'Articoli']
  ];

  /* ---------- Ricerca ---------- */
  function norm(s) {
    return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9 ]+/g, ' ').replace(/\s+/g, ' ').trim();
  }
  var STOP = ' il lo la i gli le un uno una di a da in con su per tra fra e o che non mi ti si ci vi del della dei degli delle al allo alla ai agli alle dal dalla nel nella sul sulla come cosa sono ho ha hai devo posso vorrei voglio mio mia miei mie quale quali quando dove chi perche fare faccio essere stato stata ';
  FAQ.forEach(function (f) { f.idx = ' ' + norm(f.q + ' ' + f.k) + ' '; });
  function cerca(testo) {
    var parole = norm(testo).split(' ').filter(function (w) { return w.length > 2 && STOP.indexOf(' ' + w + ' ') < 0; });
    if (!parole.length) return [];
    return FAQ.map(function (f) {
      var p = 0;
      parole.forEach(function (w) {
        if (f.idx.indexOf(' ' + w + ' ') >= 0) p += 3;
        else if (w.length > 4 && f.idx.indexOf(' ' + w.slice(0, w.length - 2)) >= 0) p += 2;
        else if (f.idx.indexOf(w) >= 0) p += 1;
      });
      return { f: f, p: p };
    }).filter(function (r) { return r.p >= 2; }).sort(function (a, b) { return b.p - a.p; }).slice(0, 3);
  }

  /* ---------- Stile ---------- */
  var css = '' +
    '.asor-va{--va-navy:#1c2b3a;--va-gold:#c29032;--va-ink:#1f2933;--va-muted:#5b6672;position:fixed;right:22px;bottom:58px;z-index:99990;font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif}' +
    '.asor-va *{box-sizing:border-box}' +
    '.asor-va__launcher{display:flex;align-items:center;gap:10px;border:2px solid var(--va-gold);background:var(--va-navy);color:#fff;border-radius:999px;padding:8px 18px 8px 8px;cursor:pointer;box-shadow:0 10px 28px rgba(16,24,33,.35);font:600 14px/1 Poppins,system-ui,sans-serif;transition:transform .2s ease}' +
    '.asor-va__launcher:hover{transform:translateY(-2px)}' +
    '.asor-va__launcher:focus-visible,.asor-va button:focus-visible,.asor-va a:focus-visible,.asor-va input:focus-visible{outline:3px solid #f2c46d;outline-offset:2px}' +
    '.asor-va__avatar{width:40px;height:40px;border-radius:50%;background:#fff url(' + JSON.stringify(url('/images/Logo-ASOR-200px.png')) + ') center/88% no-repeat;flex:0 0 auto}' +
    '.asor-va__panel{position:absolute;right:0;bottom:0;width:380px;max-width:calc(100vw - 24px);height:min(600px,calc(100vh - 90px));background:#fff;border-radius:14px;box-shadow:0 24px 60px rgba(16,24,33,.38);display:none;flex-direction:column;overflow:hidden;border:1px solid rgba(28,43,58,.12)}' +
    '.asor-va.is-open .asor-va__panel{display:flex}.asor-va.is-open .asor-va__launcher{display:none}' +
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
    '.asor-va__chips{display:flex;flex-wrap:wrap;gap:6px;margin:4px 0 10px}' +
    '.asor-va__chip{border:1px solid rgba(28,43,58,.25);background:#fff;color:var(--va-navy);border-radius:999px;padding:6px 11px;font:600 12.5px/1.2 Poppins,system-ui,sans-serif;cursor:pointer;text-align:left}' +
    '.asor-va__chip:hover{border-color:var(--va-gold);background:#fffaf0}' +
    '.asor-va__chip--q{border-radius:8px;width:100%;font-weight:500}' +
    '.asor-va__form{display:flex;gap:8px;padding:10px;border-top:1px solid #e6e1d6;background:#fff}' +
    '.asor-va__form input{flex:1;min-width:0;border:1px solid #cfd5db;border-radius:8px;padding:10px 12px;font:16px/1.2 Poppins,system-ui,sans-serif;color:var(--va-ink)}' +
    '.asor-va__form button{border:0;background:var(--va-gold);color:#fff;border-radius:8px;padding:0 14px;font:600 14px Poppins,system-ui,sans-serif;cursor:pointer}' +
    '.asor-va__note{font-size:11px;color:var(--va-muted);text-align:center;padding:0 10px 8px;background:#fff}' +
    '@media (max-width:912px){.asor-va{right:12px;bottom:84px}.asor-va__launcher{padding:6px;}.asor-va__launcher-label{display:none}.asor-va__panel{position:fixed;right:8px;left:8px;bottom:80px;width:auto;max-width:none;height:min(560px,calc(100vh - 100px))}}' +
    '@media (min-width:913px) and (max-width:1499px),(min-width:913px) and (max-height:859px){.asor-va__launcher{padding:6px}.asor-va__launcher .asor-va__launcher-label{display:none}.asor-va__launcher:hover .asor-va__launcher-label{display:inline;padding-right:10px}}' +
    '.asor-va.is-attesa:not(.is-open){opacity:0;pointer-events:none;transform:translateY(12px)}.asor-va{transition:opacity .25s ease,transform .25s ease}' +
    '@media print{.asor-va{display:none!important}}';

  /* ---------- Interfaccia ---------- */
  function el(tag, cls, html) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (html != null) e.innerHTML = html;
    return e;
  }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  function init() {
    var st = el('style'); st.textContent = css; document.head.appendChild(st);

    var root = el('div', 'asor-va');
    root.innerHTML =
      '<button type="button" class="asor-va__launcher" aria-expanded="false" aria-controls="asor-va-panel">' +
        '<span class="asor-va__avatar" aria-hidden="true"></span><span class="asor-va__launcher-label">Hai una domanda?</span>' +
        '<span class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Apri l’assistente virtuale ASOR</span>' +
      '</button>' +
      '<div class="asor-va__panel" id="asor-va-panel" role="dialog" aria-label="Assistente virtuale ASOR">' +
        '<div class="asor-va__head"><span class="asor-va__avatar" aria-hidden="true"></span>' +
          '<div><strong>Assistente ASOR</strong><span>Risposte rapide su studio, servizi e articoli</span></div>' +
          '<button type="button" class="asor-va__close" aria-label="Chiudi">&times;</button></div>' +
        '<div class="asor-va__body" aria-live="polite"></div>' +
        '<form class="asor-va__form" autocomplete="off"><label class="sr-only" for="asor-va-q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Scrivi la tua domanda</label>' +
          '<input id="asor-va-q" type="text" placeholder="Scrivi una domanda…" maxlength="160" />' +
          '<button type="submit">Invia</button></form>' +
        '<div class="asor-va__note">Assistente automatico: non sostituisce il parere dell’avvocato.</div>' +
      '</div>';
    document.body.appendChild(root);

    var body = root.querySelector('.asor-va__body');
    var input = root.querySelector('input');
    var launcher = root.querySelector('.asor-va__launcher');
    var started = false;

    function scroll() { body.scrollTop = body.scrollHeight; }
    function linksHtml(l) {
      if (!l || !l.length) return '';
      return '<div class="asor-va__links">' + l.map(function (x) {
        var h = url(x.h), ext = /^https?:/.test(h);
        return '<a href="' + esc(h) + '"' + (ext ? ' target="_blank" rel="noopener"' : '') + ' data-asor-cta="assistente">' + esc(x.t) + '</a>';
      }).join('') + '</div>';
    }
    function bot(html) { var m = el('div', 'asor-va__msg', html); body.appendChild(m); scroll(); return m; }
    function me(text) { body.appendChild(el('div', 'asor-va__msg asor-va__msg--me', esc(text))); scroll(); }
    function chips(list, cls) {
      var w = el('div', 'asor-va__chips');
      list.forEach(function (it) {
        var b = el('button', 'asor-va__chip' + (cls ? ' ' + cls : ''), esc(it.label));
        b.type = 'button';
        b.addEventListener('click', it.go);
        w.appendChild(b);
      });
      body.appendChild(w); scroll();
    }
    function rispondi(f) {
      bot('<b>' + esc(f.q) + '</b><br>' + esc(f.a) + linksHtml(f.l));
      altro();
    }
    function altro() {
      chips([{ label: '← Torna ai temi', go: temi }, { label: 'Parla con lo studio', go: function () { me('Parla con lo studio'); bot('Puoi chiamarci o chiedere di essere ricontattato:' + linksHtml(CONTATTI)); altro(); } }]);
    }
    function tema(c, nome) {
      me(nome);
      bot('Ecco le domande su <b>' + esc(nome) + '</b>:');
      chips(FAQ.filter(function (f) { return f.c === c; }).map(function (f) {
        return { label: f.q, go: function () { me(f.q); rispondi(f); } };
      }), 'asor-va__chip--q');
    }
    function temi() {
      bot('Scegli un argomento oppure scrivi la tua domanda qui sotto.');
      chips(TEMI.map(function (t) { return { label: t[1], go: function () { tema(t[0], t[1]); } }; }));
    }
    function start() {
      if (started) return;
      started = true;
      bot('Buongiorno! Sono l’assistente virtuale di <b>ASOR – Avvocati Solidali Riuniti</b>. Ti aiuto a trovare informazioni, pagine e articoli del sito.');
      temi();
    }
    function apri() { root.classList.add('is-open'); launcher.setAttribute('aria-expanded', 'true'); start(); setTimeout(function () { input.focus({ preventScroll: true }); }, 60); }
    function chiudi() { root.classList.remove('is-open'); launcher.setAttribute('aria-expanded', 'false'); launcher.focus(); }

    launcher.addEventListener('click', apri);
    root.querySelector('.asor-va__close').addEventListener('click', chiudi);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('is-open')) chiudi(); });
    root.querySelector('form').addEventListener('submit', function (e) {
      e.preventDefault();
      var t = input.value.trim();
      if (!t) return;
      input.value = '';
      me(t);
      var r = cerca(t);
      if (!r.length) {
        bot('Non ho trovato una risposta precisa. Prova con parole come “incidente”, “licenziamento”, “debiti” o “orari”, oppure parla direttamente con lo studio:' + linksHtml(CONTATTI));
        altro();
        return;
      }
      rispondi(r[0].f);
      if (r.length > 1) {
        bot('Potrebbe interessarti anche:');
        chips(r.slice(1).map(function (x) { return { label: x.f.q, go: function () { me(x.f.q); rispondi(x.f); } }; }), 'asor-va__chip--q');
      }
    });
    /* In home, su schermi stretti, il pulsante compare dopo aver iniziato a scorrere
       (in apertura coprirebbe la quarta scheda delle aree legali). */
    function attesa() {
      var home = document.body.classList.contains('asor-home');
      var w = window.innerWidth || 0;
      root.classList.toggle('is-attesa', home && w > 912 && w < 1200 && (window.pageYOffset || 0) < 120);
    }
    attesa();
    window.addEventListener('scroll', attesa, { passive: true });
    window.addEventListener('resize', attesa);
    window.asorAssistenteApri = apri;
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
