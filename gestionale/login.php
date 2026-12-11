<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/auth-page.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
g_session();
if ((int) db()->query('SELECT COUNT(*) FROM utenti')->fetchColumn() === 0) {
    g_redirect('installa.php');
}
if (g_user()) {
    g_redirect('index.php');
}
$err = '';
$chi = g_client_key();
$pdo = db();
$pdo->prepare('DELETE FROM tentativi WHERE ts < ?')->execute([time() - 900]);
$s = $pdo->prepare('SELECT COUNT(*) FROM tentativi WHERE chi=?');
$s->execute([$chi]);
$bloccato = (int) $s->fetchColumn() >= 5;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    if ($bloccato) {
        $err = 'Troppi tentativi. Riprova tra 15 minuti.';
    } else {
        $s = $pdo->prepare('SELECT * FROM utenti WHERE utente=? AND attivo=1');
        $s->execute([trim((string) ($_POST['utente'] ?? ''))]);
        $u = $s->fetch();
        if ($u && password_verify((string) ($_POST['password'] ?? ''), $u['hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int) $u['id'];
            $pdo->prepare('DELETE FROM tentativi WHERE chi=?')->execute([$chi]);
            $pdo->prepare('UPDATE utenti SET ultimo_accesso=? WHERE id=?')->execute([g_now(), $u['id']]);
            g_log('Accesso');
            g_redirect('index.php');
        }
        $pdo->prepare('INSERT INTO tentativi (chi, ts) VALUES (?,?)')->execute([$chi, time()]);
        usleep(400000);
        $err = 'Utente o password non corretti.';
    }
}
$h = ($err ? '<div class="g-flash g-flash--err">' . e($err) . '</div>' : '')
   . '<form method="post" class="g-form">' . g_csrf_field()
   . '<label class="g-f">Utente<input type="text" name="utente" autocomplete="username" required autofocus></label>'
   . '<label class="g-f">Password<input type="password" name="password" autocomplete="current-password" required></label>'
   . '<button class="g-btn g-btn--oro">Entra</button></form>'
   . '<p class="g-hint" style="text-align:center;margin-top:18px">Accesso protetto. Ogni ingresso viene registrato.</p>';
g_auth_page('Accesso', $h);
