# ASOR – Avvocati Solidali Riuniti (asor.info)

Sito dello studio legale ASOR – Avvocati Solidali Riuniti, Roma.
Rinnovo grafico e tecnico a cura di Fabio Cavalieri – Cavalieri Design (30 novembre 2026).

## Cosa è cambiato
- Nuovo stile professionale in un solo file: `templates/ja_lawfirm/css/asor-pro-2026.css`
  (caricato per ultimo da `includes/head.php`; togliendo quel `<link>` si torna alla grafica precedente).
- Home con pulsanti "Chiama" e "Richiedi di essere ricontattato".
- Menu desktop su una riga, sottomenu a riquadro, barra menu fissa scorrendo la pagina.
- Mobile e tablet: barra fissa "Chiama / Richiamami" (`includes/asor-pro-cta.php`).
- Pagine aree legali con riquadro contatti in alto (`includes/asor-seo-landing-render.php`).
- Corretti testi a rischio deontologico ("Risultato Ottimale", "chiamaci gratuitamente") su 68 pagine.
- Misurazione dei clic su telefono / WhatsApp / modulo in Google Analytics (evento `cta_click`).
- Testato su 14 larghezze di schermo (da 360 a 2560 px).

Lo storico dei commit contiene la versione **prima** e quella **dopo** il rinnovo.

## Anteprima in locale (Mac con MAMP)
```
cd cartella-del-sito
/Applications/MAMP/bin/php/php8.3.9/bin/php -S localhost:8765
```
Poi aprire http://localhost:8765

## Da sapere
- `includes/asor-contact-config.local.php` **non è su GitHub**: contiene le chiavi segrete.
  Sul server va creato copiando `asor-contact-config.local.php.example`.
- Esclusi da GitHub anche: `logs/` (possibili dati dei clienti) e `seo/` (documenti interni).
- WhatsApp: impostare il numero in `includes/asor-pro-cta.php` (`$asor_whatsapp_number`).
