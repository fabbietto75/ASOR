<?php
declare(strict_types=1);
/* Prima installazione: crea l'utente amministratore. Funziona solo finché non esiste nessun utente. */
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/auth-page.php';
header('X-Robots-Tag: noindex, nofollow');
g_session();
if ((int) db()->query('SELECT COUNT(*) FROM utenti')->fetchColumn() > 0) {
    g_redirect('login.php');
}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    g_check_csrf();
    $nome = trim((string) ($_POST['nome'] ?? ''));
    $ut = trim((string) ($_POST['utente'] ?? ''));
    $pw = (string) ($_POST['password'] ?? '');
    if ($nome === '' || !preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $ut)) {
        $err = 'Inserisci nome e un nome utente di almeno 3 caratteri (lettere, numeri, punto).';
    } elseif (strlen($pw) < 10) {
        $err = 'La password deve avere almeno 10 caratteri.';
    } else {
        db()->prepare('INSERT INTO utenti (nome, utente, hash, ruolo, attivo, creato) VALUES (?,?,?,?,1,?)')
            ->execute([$nome, $ut, password_hash($pw, PASSWORD_DEFAULT), 'admin', g_now()]);
        g_secret();
        require __DIR__ . '/lib/parole-iniziali.php';
        g_parole_iniziali();
        g_flash('Gestionale pronto. Entra con l\'utente appena creato.');
        g_redirect('login.php');
    }
}
$h = '<p class="g-note" style="margin-bottom:16px">Primo avvio: crea l\'utente amministratore. Questa pagina si chiude da sola dopo il primo utente.</p>'
   . ($err ? '<div class="g-flash g-flash--err">' . e($err) . '</div>' : '')
   . '<form method="post" class="g-form">' . g_csrf_field()
   . '<label class="g-f">Nome e cognome<input type="text" name="nome" required></label>'
   . '<label class="g-f">Nome utente<input type="text" name="utente" required autocomplete="username"></label>'
   . '<label class="g-f">Password (almeno 10 caratteri)<input type="password" name="password" required autocomplete="new-password"></label>'
   . '<button class="g-btn g-btn--oro">Crea e continua</button></form>';
g_auth_page('Installazione', $h);
