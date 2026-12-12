# Gestionale ASOR

Area riservata di asor.info: visite e conversioni del sito, campagne Google Ads (anche in automatico con l'API),
Claude per le parole chiave e per gli articoli, clienti e contatti, banner, report in PDF.
Lo stesso codice serve ASOR e CEDIM: cambiano solo `config.php`, `lib/sito-*.php` e il logo.

## Installazione su Aruba
1. Caricare via FTP la cartella `gestionale/` nella radice del sito, insieme ai file del sito modificati
   (vedi l'elenco del commit: script di misurazione, footer, modulo contatti, CSS).
2. Permessi di scrittura (755/775) su `gestionale/dati/`, `gestionale/upload/` e, per pubblicare gli articoli,
   su `articoli/` e `includes/` e su `sitemap.xml`.
3. Aprire `https://asor.info/gestionale/` e creare l'utente amministratore (la pagina si chiude da sola).
4. Impostazioni: telefoni, WhatsApp, cellulare dell'avvocato, chiave di Claude, budget.
5. Collegamento Ads: dati del client OAuth di Google Cloud → "Collega con Google". Poi scegliere le campagne del sito.

## Automazioni
- Lettura da Google Ads ogni 20 ore circa e analisi settimanale delle parole: partono da sole con le visite al sito.
- Facoltativo: cron esterno notturno su `cron.php?k=<password delle conversioni>`.
- Le parole approvate vanno in Google Ads da sole se l'API è collegata, altrimenti si copiano a mano.

## Articoli
Claude propone e scrive le bozze; lo Studio rilegge, spunta la conferma e approva; "Pubblica sul sito" scrive i file.
**Attenzione quando si ricarica il sito via FTP**: i file degli articoli, `includes/asor-articoli-gestionale.json` e le righe aggiunte a
`sitemap.xml` vivono solo sul server. Dopo un ricaricamento completo premere "Ripubblica tutti" in Articoli → Pubblicati.

## Database
Predefinito: SQLite in `gestionale/dati/` (protetta, esclusa da GitHub). Per MySQL creare `gestionale/lib/config.local.php`:

```php
<?php return ['db' => ['tipo' => 'mysql', 'host' => '...', 'nome' => '...', 'utente' => '...', 'password' => '...']];
```

## Privacy
- Visite misurate senza cookie e senza IP: codice anonimo che cambia ogni giorno.
- Il gclid di Google Ads si salva solo se il visitatore ha accettato i cookie.
- A Claude vanno solo parole, clic, costi e conteggi; mai nomi, telefoni o email.
- A Google Ads solo gclid, nome della conversione, data e valore.
- Aggiungere all'informativa privacy una riga sulla misurazione statistica anonima e sul pulsante WhatsApp.

## Requisiti
PHP 8.0+ con PDO (SQLite o MySQL) e cURL.
