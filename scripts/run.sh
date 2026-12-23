#!/usr/bin/env bash
# Start the LFI lab on the PHP built-in server (no Docker required).
#
# Usage: ./scripts/run.sh
#        LAB_PORT=9000 ./scripts/run.sh
set -euo pipefail

cd "$(dirname "$0")/.."
PORT="${LAB_PORT:-8082}"

echo
echo "  Aegis Lab 02 - Local File Inclusion (AtlasDocs)"
echo "  URL       : http://127.0.0.1:${PORT}"
echo "  Rotate    : php scripts/reset.php"
echo "  Stop      : Ctrl+C"
echo

exec php -d display_errors=0 -d log_errors=1 -d opcache.enable=0 -S "127.0.0.1:${PORT}" -t public
