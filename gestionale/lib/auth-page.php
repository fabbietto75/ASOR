<?php
declare(strict_types=1);
/** Schermata semplice per accesso e prima installazione. */
function g_auth_page(string $titolo, string $corpo): void
{
    $cfg = g_config(); ?><!DOCTYPE html>
<html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><title><?= e($titolo) ?> · Gestionale <?= e($cfg['nome_sito']) ?></title>
<link rel="icon" href="<?= e($cfg['logo']) ?>"><link href="https://fonts.googleapis.com/css?family=Playfair+Display:600|Poppins:400,600,700&amp;display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/gestionale.css?v=4"><style>:root{--blu:<?= e($cfg['colore_blu']) ?>;--oro:<?= e($cfg['colore_oro']) ?>}</style></head>
<body><div class="g-login"><div class="g-login__box">
<img src="<?= e($cfg['logo']) ?>" alt="<?= e($cfg['nome_sito']) ?>" width="72" height="72">
<h1><?= e($cfg['marchio']) ?></h1><p class="sub">Gestionale riservato</p>
<?= $corpo ?>
<p class="g-hint" style="text-align:center;margin-top:14px"><a href="<?= e($cfg['privacy_url'] ?? '/') ?>" target="_blank" rel="noopener">Informativa privacy</a></p>
</div></div></body></html><?php
}
