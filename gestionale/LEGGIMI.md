# Gestionale ASOR

Area riservata di asor.info: visite e conversioni del sito, campagne Google Ads, Claude per le parole chiave,
clienti e contatti, banner, report in PDF, collegamento con Google Ads.

## Installazione su Aruba
1. Caricare via FTP la cartella `gestionale/` nella radice del sito, insieme ai file del sito modificati:
   `includes/footer.php`, `includes/head.php`, `includes/asor-misura.js`, `send-contact.php`,
   `templates/ja_lawfirm/css/asor-home-2026-12.css`.
2. Dare permesso di scrittura (755 o 775) alle cartelle `gestionale/dati/` e `gestionale/upload/`.
3. Aprire `https://asor.info/gestionale/` e creare l'utente amministratore (la pagina di installazione si chiude da sola).
4. In Impostazioni: telefoni, numero WhatsApp, cellulare dell'avvocato, chiave di Claude, budget.
5. In "Collegamento Ads": suffisso URL finale e caricamento pianificato delle conversioni.

## Database
Predefinito: SQLite in `gestionale/dati/` (protetta da .htaccess, esclusa da GitHub).
Per MySQL di Aruba creare `gestionale/lib/config.local.php`:

```php
<?php return ['db' => ['tipo' => 'mysql', 'host' => '...', 'nome' => '...', 'utente' => '...', 'password' => '...']];
```

## Privacy
- Visite misurate senza cookie e senza IP: codice anonimo che cambia ogni giorno.
- Il gclid di Google Ads si salva solo se il visitatore ha accettato i cookie.
- A Claude vanno solo parole, clic, costi e conteggi. A Google Ads solo gclid, nome conversione, data e valore.
- Aggiungere all'informativa privacy del sito una riga sulla misurazione statistica anonima e sul pulsante WhatsApp.

## Requisiti
PHP 8.0+ con PDO (SQLite o MySQL), cURL (per Claude), GD non necessario.
