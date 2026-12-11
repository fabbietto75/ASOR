<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
g_session();
if (g_user()) { g_log('Uscita'); }
$_SESSION = [];
session_destroy();
header('Location: login.php');
