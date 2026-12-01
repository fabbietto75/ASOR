#!/bin/zsh
# Avvia anteprima locale ASOR (PHP built-in server)
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PHP="/Applications/MAMP/bin/php/php8.3.9/bin/php"
PORT=8765

if [[ ! -x "$PHP" ]]; then
  echo "PHP MAMP non trovato. Installa MAMP o aggiorna il percorso in scripts/start-localhost.sh"
  exit 1
fi

echo "ASOR locale: http://localhost:${PORT}/"
echo "Cartella: $ROOT"
echo "Premi Ctrl+C per fermare il server."
cd "$ROOT" || exit 1
exec "$PHP" -S "localhost:${PORT}" -t "$ROOT"
