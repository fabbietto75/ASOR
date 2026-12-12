<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/layout.php';
g_require(['admin']);
$pdo = db();
$dir = G_ROOT . '/upload';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    $az = $_POST['azione'] ?? '';
    if ($az === 'nuovo') {
        try {
            $f = $_FILES['immagine'] ?? null;
            if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) {
                throw new RuntimeException('Scegli un\'immagine JPG, PNG o WebP fino a 3 MB.');
            }
            $info = @getimagesize($f['tmp_name']);
            $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
            if (!$ext) {
                throw new RuntimeException('Formato non valido: usa JPG, PNG o WebP.');
            }
            $link = trim((string) ($_POST['link'] ?? ''));
            if ($link !== '' && !preg_match('#^(https?://|/)#', $link)) {
                throw new RuntimeException('Il link deve iniziare con https:// oppure / (pagina del sito).');
            }
            $nome = 'b' . date('Ymd') . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
            if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nome)) {
                throw new RuntimeException('Impossibile salvare l\'immagine.');
            }
            $pos = in_array($_POST['posizione'] ?? '', ['home', 'interne', 'tutte'], true) ? $_POST['posizione'] : 'tutte';
            $dt = fn($k) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST[$k] ?? '') ? $_POST[$k] : '';
            $pdo->prepare('INSERT INTO banner (titolo, immagine, link, posizione, attivo, dal, al, creato) VALUES (?,?,?,?,1,?,?,?)')
                ->execute([trim((string) ($_POST['titolo'] ?? '')), $nome, $link ?: '/contattaci.html', $pos, $dt('dal'), $dt('al'), g_now()]);
            g_log('Nuovo banner');
            g_flash('Banner pubblicato sul sito.');
        } catch (Throwable $e) {
            g_flash($e->getMessage(), 'err');
        }
    }
    if ($az === 'attiva') {
        $pdo->prepare('UPDATE banner SET attivo = 1 - attivo WHERE id=?')->execute([(int) $_POST['id']]);
    }
    if ($az === 'elimina') {
        $s = $pdo->prepare('SELECT immagine FROM banner WHERE id=?');
        $s->execute([(int) $_POST['id']]);
        if ($img = $s->fetchColumn()) {
            @unlink($dir . '/' . basename((string) $img));
        }
        $pdo->prepare('DELETE FROM banner WHERE id=?')->execute([(int) $_POST['id']]);
        g_flash('Banner eliminato.');
    }
    g_redirect('banner.php');
}

$banner = $pdo->query('SELECT * FROM banner ORDER BY id DESC')->fetchAll();
$posL = ['home' => 'Solo home', 'interne' => 'Pagine interne e articoli', 'tutte' => 'Tutto il sito'];
g_head('Banner', 'banner');
?>
<div class="g-grid" style="grid-template-columns:1fr 2fr">
  <section class="g-card">
    <h2>Nuovo banner</h2>
    <p class="g-sub">Appare sul sito sopra la fascia "Contattaci", senza toccare il codice.</p>
    <form method="post" enctype="multipart/form-data" class="g-form"><?= g_csrf_field() ?><input type="hidden" name="azione" value="nuovo">
      <label class="g-f">Titolo (descrive l'immagine)<input type="text" name="titolo" required placeholder="Es. Prima consulenza per incidenti stradali"></label>
      <label class="g-f">Immagine <span class="g-hint">consigliata 1940×400 px, JPG o WebP</span><input type="file" name="immagine" accept="image/jpeg,image/png,image/webp" required></label>
      <label class="g-f">Link al clic<input type="text" name="link" placeholder="/avvocato-incidenti-stradali-roma/"></label>
      <label class="g-f">Dove<select name="posizione"><?php foreach ($posL as $k => $l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?></select></label>
      <div class="g-form g-form--2"><label class="g-f">Dal<input type="date" name="dal"></label><label class="g-f">Al<input type="date" name="al"></label></div>
      <button class="g-btn g-btn--oro">Pubblica</button>
    </form>
    <p class="g-note" style="margin-top:16px">Consigliamo banner sui servizi e sulle iniziative dello Studio e dell'associazione. Pubblicità di altre aziende va valutata con l'avvocato (decoro professionale).</p>
  </section>
  <section class="g-card">
    <h2>Banner</h2>
    <p class="g-sub">Viste e clic sono contati dal gestionale.</p>
    <?php if (!$banner): ?><div class="g-empty">Nessun banner. Il primo che pubblichi comparirà subito sul sito.</div><?php else: ?>
    <div class="g-table-wrap"><table class="g-table">
      <thead><tr><th></th><th>Banner</th><th>Dove e quando</th><th class="n">Viste</th><th class="n">Clic</th><th class="n">CTR</th><th></th></tr></thead><tbody>
      <?php foreach ($banner as $b): ?>
        <tr><td><img class="g-banner-thumb" src="upload/<?= e(rawurlencode($b['immagine'])) ?>" alt=""></td>
          <td><b><?= e($b['titolo']) ?></b><br><small class="g-hint">→ <?= e($b['link']) ?></small></td>
          <td><?= e($posL[$b['posizione']] ?? $b['posizione']) ?><br><small class="g-hint"><?= $b['dal'] || $b['al'] ? ($b['dal'] ? 'dal ' . g_data_it($b['dal']) . ' ' : '') . ($b['al'] ? 'al ' . g_data_it($b['al']) : '') : 'sempre' ?></small></td>
          <td class="n"><?= num((float) $b['viste']) ?></td><td class="n"><?= num((float) $b['clic']) ?></td><td class="n"><?= $b['viste'] ? num(100 * $b['clic'] / $b['viste'], 1) . '%' : '–' ?></td>
          <td class="n"><form method="post" class="g-actions" style="justify-content:flex-end"><?= g_csrf_field() ?><input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
            <button class="g-btn g-btn--sm <?= $b['attivo'] ? 'g-btn--ghost' : '' ?>" name="azione" value="attiva"><?= $b['attivo'] ? 'Pausa' : 'Riattiva' ?></button>
            <button class="g-btn g-btn--sm g-btn--ghost" name="azione" value="elimina" data-conferma="Eliminare il banner?">Elimina</button></form></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
    <?php endif; ?>
  </section>
</div>
<?php g_foot();
