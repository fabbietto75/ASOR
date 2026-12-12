<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/stats.php';
g_require(['admin']);
[$da, $a] = g_periodo();
if (!isset($_GET['da'])) {
    $da = date('Y-m-01', strtotime('first day of last month'));
    $a = date('Y-m-t', strtotime('last day of last month'));
}
$note = trim((string) ($_GET['note'] ?? g_get('report_note')));

if (!isset($_GET['stampa'])) {
    g_head('Report da inviare', 'report');
    ?>
    <div class="g-grid" style="grid-template-columns:1fr 1.3fr">
      <section class="g-card">
        <h2>Prepara il report</h2>
        <p class="g-sub">Un documento A4 con logo, numeri, grafici e consigli: si salva in PDF e si invia all'avvocato.</p>
        <form method="get" class="g-form" target="_blank">
          <input type="hidden" name="stampa" value="1">
          <div class="g-form g-form--2">
            <label class="g-f">Dal<input type="date" name="da" value="<?= e($da) ?>"></label>
            <label class="g-f">Al<input type="date" name="a" value="<?= e($a) ?>"></label>
          </div>
          <label class="g-f">Commento e prossimi passi <span class="g-hint">compare in fondo al report</span>
            <textarea name="note" rows="6" placeholder="Es. A dicembre spingiamo cittadinanza e incidenti; escluse 12 parole che sprecavano budget."><?= e($note) ?></textarea></label>
          <button class="g-btn g-btn--oro">Apri il report</button>
        </form>
      </section>
      <section class="g-card">
        <h2>Come inviarlo</h2>
        <ol class="g-steps" style="margin-top:12px">
          <li>Scegli il periodo (di solito il mese scorso) e scrivi due righe di commento.</li>
          <li>Premi <b>Apri il report</b>: si apre in una nuova scheda, già impaginato.</li>
          <li>Premi <b>Salva in PDF</b> in alto: scegli "Salva come PDF" come stampante.</li>
          <li>Allega il PDF a un'email o a WhatsApp per l'avvocato.</li>
        </ol>
        <p class="g-note">Il report contiene solo numeri e grafici: nessun nome, telefono o email dei clienti.</p>
      </section>
    </div>
    <?php
    g_foot();
    exit;
}

if ($note !== '') {
    g_set('report_note', $note);
}
$v = st_visite($da, $a);
$c = st_clienti($da, $a);
$sp = st_spesa($da, $a);
$giorni = st_giorni($da, $a);
$aree = st_per('area', $da, $a, 12);
$cliA = st_clienti($da, $a, 'area');
$fonti = st_per('fonte', $da, $a, 10);
$cliP = st_clienti($da, $a, 'provenienza');
$an = db()->prepare('SELECT * FROM analisi WHERE a >= ? ORDER BY id DESC LIMIT 1');
$an->execute([$da]);
$an = $an->fetch();
$and = $an ? (json_decode($an['json'], true) ?: []) : [];
$budget = (float) g_get('budget_ads', '0');
$s1 = $s2 = [];
foreach ($giorni as $g => [$vv, $aa]) { $l = date('d', strtotime($g)); $s1[$l] = $vv; $s2[$l] = $aa; }
$mesi = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];
$titoloPer = (date('Y-m-01', strtotime($da)) === $da && date('Y-m-t', strtotime($da)) === $a) ? ucfirst($mesi[(int) date('n', strtotime($da))]) . ' ' . date('Y', strtotime($da)) : 'Dal ' . g_data_it($da) . ' al ' . g_data_it($a);
?><!DOCTYPE html>
<html lang="it"><head><meta charset="utf-8"><meta name="robots" content="noindex">
<title>Report <?= e(g_config()['nome_sito']) ?> – <?= e($titoloPer) ?></title>
<link rel="stylesheet" href="assets/gestionale.css?v=4"><style>:root{--blu:<?= e(g_config()['colore_blu']) ?>;--oro:<?= e(g_config()['colore_oro']) ?>}</style>
<style>
  @page{size:A4;margin:14mm 14mm 16mm}
  body{background:#e9e4da}
  .r-bar{position:sticky;top:0;background:#1c2b3a;color:#fff;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;z-index:5}
  .r-page{width:210mm;min-height:297mm;margin:20px auto;background:#fff;padding:16mm 15mm;box-shadow:0 4px 30px rgba(0,0,0,.15)}
  .r-head{display:flex;align-items:center;gap:16px;border-bottom:3px solid #c29032;padding-bottom:14px;margin-bottom:18px}
  .r-head h1{font-size:26px;letter-spacing:.04em}
  .r-head p{margin:2px 0 0;color:#6b7480;font-size:13px}
  .r-head .r-per{margin-left:auto;text-align:right}
  .r-head .r-per b{display:block;font-family:"Playfair Display",Georgia,serif;font-size:20px;color:#1c2b3a}
  .r-page h2{font-size:17px;margin:22px 0 10px;padding-bottom:5px;border-bottom:1px solid #e6e0d4}
  .r-page .g-kpis{grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:6px}
  .r-page .g-kpi{box-shadow:none;padding:11px 12px}
  .r-page .g-kpi b{font-size:22px}
  .r-page .g-table{font-size:12.5px}.r-page .g-table td,.r-page .g-table th{padding:6px 8px}
  .r-page .g-funnel b{font-size:19px}
  .r-two{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:18px}
  .r-foot{margin-top:24px;padding-top:10px;border-top:1px solid #e6e0d4;font-size:11px;color:#8a929b;display:flex;justify-content:space-between}
  .r-break{break-before:page}
  @media print{body{background:#fff}.r-bar{display:none}.r-page{margin:0;width:auto;min-height:0;padding:0;box-shadow:none}}
</style></head>
<body>
<div class="r-bar"><span>Anteprima del report · <?= e($titoloPer) ?></span><button class="g-btn g-btn--oro" onclick="window.print()">Salva in PDF</button></div>
<div class="r-page">
  <div class="r-head">
    <img src="<?= e(g_config()['logo']) ?>" width="62" height="62" alt="">
    <div><h1><?= e(g_config()['marchio']) ?></h1><p><?= e(g_config()['sottotitolo']) ?> · Report attività online</p></div>
    <div class="r-per"><span class="g-hint">Periodo</span><b><?= e($titoloPer) ?></b></div>
  </div>

  <div class="g-kpis">
    <?= g_kpi(num($v['v'] ?? 0), 'Visitatori del sito') ?>
    <?= g_kpi(num($v['az'] ?? 0), 'Azioni di contatto', 'Chiama ' . num($v['tel'] ?? 0) . ' · WhatsApp ' . num($v['wa'] ?? 0) . ' · Moduli ' . num($v['form'] ?? 0)) ?>
    <?= g_kpi(num($c['tot']), 'Contatti registrati', 'Appuntamenti ' . num($c['app'])) ?>
    <?= g_kpi(num($c['cli']), 'Nuovi clienti', $c['val'] > 0 ? 'Valore pratiche ' . euro($c['val'], 0) : '') ?>
  </div>
  <?php if ($sp['costo'] > 0): ?>
  <div class="g-kpis">
    <?= g_kpi(euro($sp['costo'], 0), 'Spesa Google Ads', $budget > 0 ? 'Budget ' . euro($budget, 0) . ' al mese' : '') ?>
    <?= g_kpi(num($sp['clic']), 'Clic sugli annunci', $sp['clic'] ? 'Costo medio ' . euro($sp['costo'] / $sp['clic']) : '') ?>
    <?= g_kpi($c['tot'] ? euro($sp['costo'] / $c['tot'], 0) : '–', 'Costo per contatto') ?>
    <?= g_kpi($c['cli'] ? euro($sp['costo'] / $c['cli'], 0) : '–', 'Costo per cliente') ?>
  </div>
  <?php endif; ?>

  <h2>Andamento giorno per giorno</h2>
  <?= g_chart_bars($s1, '#1c2b3a', 150, $s2, '#c29032') ?>
  <div class="g-legend"><span><i style="background:#1c2b3a"></i>Visitatori</span><span><i style="background:#c29032"></i>Azioni di contatto</span></div>

  <h2>Dalla visita al cliente</h2>
  <div class="g-funnel">
    <div><b><?= num($v['v'] ?? 0) ?></b><span>Visitatori</span></div>
    <div><b><?= num($v['az'] ?? 0) ?></b><span>Azioni</span><em><?= st_pct($v['az'] ?? 0, $v['v'] ?? 0) ?></em></div>
    <div><b><?= num($c['tot']) ?></b><span>Contatti</span><em><?= st_pct($c['tot'], $v['v'] ?? 0) ?></em></div>
    <div><b><?= num($c['app']) ?></b><span>Appuntamenti</span><em><?= st_pct($c['app'], $c['tot']) ?> dei contatti</em></div>
    <div><b><?= num($c['cli']) ?></b><span>Clienti</span><em><?= st_pct($c['cli'], $c['tot']) ?> dei contatti</em></div>
  </div>

  <div class="r-two">
    <div>
      <h2>Per area legale</h2>
      <table class="g-table"><thead><tr><th>Area</th><th class="n">Visitatori</th><th class="n">Contatti</th><th class="n">Clienti</th></tr></thead><tbody>
      <?php foreach ($aree as $r): $cl = $cliA[$r['k']] ?? ['tot' => 0, 'cli' => 0]; ?><tr><td><b><?= e($r['k']) ?></b></td><td class="n"><?= num((float) $r['v']) ?></td><td class="n"><?= $cl['tot'] ?></td><td class="n"><?= $cl['cli'] ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </div>
    <div>
      <h2>Da dove arrivano</h2>
      <table class="g-table"><thead><tr><th>Fonte</th><th class="n">Visitatori</th><th class="n">Azioni</th><th class="n">Conv.</th></tr></thead><tbody>
      <?php foreach ($fonti as $r): ?><tr><td><b><?= e($r['k']) ?></b></td><td class="n"><?= num((float) $r['v']) ?></td><td class="n"><?= num((float) $r['az']) ?></td><td class="n"><?= st_pct((float) $r['az'], (float) $r['v']) ?></td></tr><?php endforeach; ?>
      </tbody></table>
    </div>
  </div>

  <?php if ($and): ?>
  <h2>Parole chiave: cosa dice l'analisi<?= $an['motore'] === 'claude' ? ' di Claude' : '' ?></h2>
  <?php if (!empty($and['sintesi'])): ?><p class="g-note"><?= nl2br(e($and['sintesi'])) ?></p><?php endif; ?>
  <div class="r-two" style="margin-top:10px">
    <div><b style="color:var(--verde)">✅ Funzionano</b><ul style="margin:6px 0;padding-left:18px;font-size:12.5px"><?php foreach (array_slice($and['funzionano'] ?? [], 0, 6) as $x): ?><li><?= e($x['parola']) ?></li><?php endforeach; ?></ul></div>
    <div><b style="color:var(--rosso)">❌ Escluse perché sprecavano budget</b><ul style="margin:6px 0;padding-left:18px;font-size:12.5px"><?php foreach (array_slice($and['scartare'] ?? [], 0, 6) as $x): ?><li><?= e($x['parola']) ?></li><?php endforeach; ?></ul></div>
  </div>
  <?php endif; ?>

  <?php if ($note !== ''): ?>
  <h2>Commento e prossimi passi</h2>
  <p style="font-size:13.5px;white-space:pre-wrap;margin:0"><?= e($note) ?></p>
  <?php endif; ?>

  <div class="r-foot"><span>Fabio – Cavalieri Design · report generato dal gestionale <?= e(g_config()['nome_sito']) ?> il <?= date('d/m/Y') ?></span><span>Dati misurati senza cookie; nessun dato personale dei clienti</span></div>
</div>
</body></html>
