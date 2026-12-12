<?php
declare(strict_types=1);
/* Dati del sito ASOR. Mappa iniziale delle parole chiave ASOR (dal foglio "Mappa parole chiave ASOR e CEDIM").
   Formato: area => [ [priorità, tipo, uso, pagina, [parole...]], ... ] */

function sito_parole_mappa(): array
{
    $aff = 'avvocato-incidenti-stradali-roma/';
    return [
        'Generale' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-roma/', ['avvocato roma', 'studio legale roma', 'avvocato vicino a me', 'consulenza legale roma', 'avvocato civilista roma']],
            ['B', 'Scelta avvocato', 'SEO', '/avvocato-domenico-martinelli/', ['avvocato martinelli roma', 'domenico martinelli avvocato', 'asor avvocati', 'avvocati solidali riuniti']],
            ['C', 'Informativa', 'SEO', '/domande-frequenti-f-a-q.html', ['quanto costa un avvocato', 'primo colloquio avvocato', 'parcella avvocato quanto costa', 'gratuito patrocinio roma requisiti']],
        ],
        'Malasanità' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-malasanita-roma/', ['avvocato malasanità roma', 'avvocato responsabilità medica roma', 'avvocato errore medico roma', 'studio legale malasanità roma']],
            ['A', 'Urgente', 'Entrambi', '/avvocato-malasanita-roma/', ['risarcimento malasanità', 'causa per malasanità', 'denunciare un medico per errore']],
        ],
        'Incidenti stradali' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/' . $aff, ['avvocato incidente stradale roma', 'avvocato sinistri stradali roma', 'avvocato infortunistica stradale roma']],
            ['A', 'Urgente', 'Entrambi', '/articoli/infortunistica-stradale/cosa-fare-dopo-un-incidente-stradale-a-roma.html', ['cosa fare dopo un incidente stradale', 'assicurazione non paga sinistro', 'risarcimento incidente stradale tempi', 'incidente con feriti cosa fare', 'pedone investito risarcimento', 'incidente in moto risarcimento']],
            ['A', 'Novità di legge', 'SEO', 'Nuova pagina: Tabella Unica Nazionale', ['tabella unica nazionale risarcimento', 'calcolo risarcimento danno biologico', 'risarcimento macrolesioni', 'quanto vale un punto di invalidità']],
            ['B', 'Informativa', 'SEO', '/articoli/normativa/47-buche-stradali-quando-la-colpa-e-del-gestore.html', ['risarcimento buche stradali roma', 'caduta per buca chi paga', 'colpo di frusta risarcimento']],
            ['B', 'Scelta avvocato', 'Entrambi', '/' . $aff, ['omicidio stradale avvocato parte civile', 'incidente mortale risarcimento familiari']],
        ],
        'Lavoro' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-del-lavoro-roma/', ['avvocato del lavoro roma', 'avvocato lavoratori roma', 'avvocato giuslavorista roma']],
            ['A', 'Urgente', 'Entrambi', '/articoli/lavoro/cosa-fare-dopo-un-licenziamento-a-roma.html', ['impugnare licenziamento', 'licenziamento illegittimo cosa fare', 'licenziamento per giusta causa avvocato']],
            ['A', 'Urgente', 'Entrambi', '/articoli/lavoro/stipendio-non-pagato-cosa-fare-a-roma.html', ['stipendio non pagato cosa fare', 'tfr non pagato cosa fare', 'datore di lavoro non paga']],
            ['A', 'Novità di legge', 'Entrambi', 'Nuova pagina: dimissioni per fatti concludenti', ['dimissioni per fatti concludenti', 'assenza ingiustificata dimissioni naspi', 'dimissioni per fatti concludenti naspi']],
            ['B', 'Informativa', 'SEO', '/articoli/lavoro/73-mobbing-sul-lavoro-cos-e-come-difendersi-e-farsi-risarcire.html', ['mobbing sul lavoro cosa fare', 'demansionamento risarcimento', 'straordinari non pagati', 'dimissioni per giusta causa']],
        ],
        'Famiglia' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-diritto-famiglia-roma/', ['avvocato separazione roma', 'avvocato divorzio roma', 'avvocato matrimonialista roma', 'avvocato diritto di famiglia roma']],
            ['A', 'Informativa', 'Entrambi', '/articoli/diritto-di-famiglia/separazione-e-divorzio-a-roma-documenti-e-primi-passi.html', ['separazione consensuale costi', 'divorzio congiunto tempi', 'assegno di mantenimento figli', 'affidamento figli separazione', 'divorzio breve come funziona']],
            ['C', 'Informativa', 'SEO', '/articoli/diritto-di-famiglia/80-nomina-dell-amministratore-di-sostegno-criteri-oggettivi-per-operare-la-scelta.html', ['amministratore di sostegno come richiederlo']],
        ],
        'Sovraindebitamento' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-sovraindebitamento-roma/', ['avvocato sovraindebitamento roma', 'legge salva suicidi avvocato', 'avvocato debiti roma']],
            ['A', 'Urgente', 'Entrambi', '/articoli/sovraindebitamento/come-funziona-il-sovraindebitamento-per-un-privato-a-roma.html', ['come cancellare i debiti', 'pignoramento stipendio cosa fare', 'debiti con agenzia delle entrate cosa fare', 'troppi debiti cosa fare']],
            ['A', 'Novità di legge', 'SEO', 'Nuova pagina: esdebitazione dell\'incapiente', ['esdebitazione incapiente', 'esdebitazione requisiti', 'concordato minore', 'ristrutturazione debiti consumatore', 'liquidazione controllata']],
        ],
        'Cittadinanza' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-cittadinanza-roma/', ['avvocato cittadinanza italiana roma', 'avvocato cittadinanza roma', 'ricorso cittadinanza italiana']],
            ['A', 'Novità di legge', 'Entrambi', '/avvocato-cittadinanza-roma/', ['cittadinanza iure sanguinis 2026', 'cittadinanza italiana per discendenza', 'decreto cittadinanza 2025 ricorso', 'cittadinanza iure sanguinis corte di giustizia ue', 'ciudadanía italiana abogado roma']],
            ['B', 'Informativa', 'SEO', '/avvocato-cittadinanza-roma/', ['cittadinanza per matrimonio tempi', 'cittadinanza per residenza requisiti', 'ritardo pratica cittadinanza ricorso']],
        ],
        'Immigrazione' => [
            ['A', 'Scelta avvocato', 'Entrambi', '/avvocato-immigrazione-roma/', ['avvocato immigrazione roma', 'avvocato permesso di soggiorno roma', 'avvocato stranieri roma']],
            ['A', 'Urgente', 'Entrambi', '/avvocato-immigrazione-roma/', ['permesso di soggiorno negato ricorso', 'rinnovo permesso di soggiorno ritardo', 'ricongiungimento familiare', 'espulsione ricorso avvocato', 'protezione speciale']],
            ['B', 'Novità di legge', 'SEO', 'Nuova pagina: decreto flussi', ['decreto flussi 2027', 'click day 2027', 'nulla osta lavoro stranieri']],
        ],
        'Recupero crediti' => [
            ['B', 'Scelta avvocato', 'Entrambi', '/avvocato-recupero-crediti-roma/', ['avvocato recupero crediti roma', 'decreto ingiuntivo costi', 'recupero crediti come fare']],
        ],
        'Diritto civile' => [
            ['B', 'Scelta avvocato', 'Entrambi', '/avvocato-diritto-civile-roma/', ['avvocato sfratto roma', 'sfratto per morosità tempi', 'avvocato condominio roma', 'avvocato contratti roma', 'risarcimento danni avvocato roma']],
            ['C', 'Scelta avvocato', 'SEO', '/avvocato-diritto-civile-roma/', ['avvocato successioni roma', 'impugnare testamento']],
        ],
    ];
}

/** Parole da escludere in Google Ads (corrispondenza a frase). */
function sito_parole_escluse(): array
{
    return [
        'Lavoro e studio' => ['offerte di lavoro', 'concorso', 'praticante', 'praticantato', 'stipendio avvocato', 'diventare avvocato', 'esame avvocato', 'tesi', 'università', 'corso', 'master', 'scuola forense'],
        'Fai da te' => ['fac simile', 'modulo', 'modello', 'pdf', 'word', 'esempio', 'senza avvocato', 'fai da te'],
        'Altre città' => ['milano', 'napoli', 'torino', 'firenze', 'bologna', 'bari', 'palermo'],
        'Altri servizi' => ['notaio', 'commercialista', 'caf', 'patronato', 'sindacato', 'questura orari', 'ufficio immigrazione orari'],
        'Cronaca' => ['news', 'notizie', 'video'],
    ];
}


function sito_aree(): array
{
    return ['Incidenti stradali', 'Malasanità', 'Lavoro', 'Famiglia', 'Cittadinanza', 'Immigrazione', 'Recupero crediti', 'Sovraindebitamento', 'Diritto civile', 'Altro'];
}

/** Come riconoscere l'area dall'indirizzo di una pagina o da una parola cercata. */
function sito_area_regex(): array
{
    return [
        'Malasanità' => 'malasanit|medic|diagnos|chirurg|trasfusion|sanitar|ospedal|parto|infezion|errore-medico|errori medici',
        'Incidenti stradali' => 'incident|stradal|sinistr|infortunistic|tamponament|omicidio-colposo|risarcimento-danni-auto|investit',
        'Lavoro' => 'lavoro|licenzi|mobbing|tfr|contributi|dipendent|stipendio',
        'Famiglia' => 'famiglia|divorz|separazion|affid|mantenimento|eredit|successione|matrimonial',
        'Cittadinanza' => 'cittadinanz|ciudadan',
        'Immigrazione' => 'immigra|permesso|soggiorno|ricongiungiment|visto|stranier|espulsion',
        'Recupero crediti' => 'recupero-crediti|recupero crediti|decreto-ingiuntivo|decreto ingiuntivo|crediti',
        'Sovraindebitamento' => 'sovraindebit|debiti|esdebitazion|pignorament',
        'Diritto civile' => 'civile|contratt|condominio|sfratt|locazion|testament',
    ];
}
