#!/bin/bash
# Verifica che asor.info carichi il CSS hero aggiornato.
set -euo pipefail
URL="${1:-https://asor.info/}"
CSS_URL="${2:-https://asor.info/templates/ja_lawfirm/css/asor-desktop-crossbrowser-fix.css}"

echo "=== Homepage CSS (ultimi link asor) ==="
curl -sL --max-time 25 "$URL" | grep -oE 'href="[^"]*asor[^"]*\.css[^"]*"' | tail -8

echo ""
echo "=== Crossbrowser: BUILD LIVE presente? ==="
if curl -sL --max-time 25 "$CSS_URL" | grep -q "BUILD LIVE: 20260608-hero-books"; then
  echo "OK — file CSS sul server aggiornato."
else
  echo "NO — sul server manca ancora il CSS nuovo. Carica:"
  echo "  templates/ja_lawfirm/css/asor-desktop-crossbrowser-fix.css"
  echo "Poi svuota cache Cloudflare e ricarica."
fi

echo ""
echo "=== Regole hero libri presenti? ==="
curl -sL --max-time 25 "$CSS_URL" | grep -c "asor-hero-books-extend" || true
