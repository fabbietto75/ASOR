<?php
/* Pagina dismessa (dicembre 2026): il sito presenta solo lo studio ASOR – Avvocati Solidali Riuniti.
   Redirect permanente alla pagina "Chi siamo", così i vecchi link e Google trovano la pagina giusta. */
header('Location: /chi-siamo.html', true, 301);
exit;
