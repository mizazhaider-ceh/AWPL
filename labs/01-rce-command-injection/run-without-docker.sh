#!/usr/bin/env bash
#
# AWPL Lab 01 — run WITHOUT Docker (host / WSL / VM fallback).
#
# Uses PHP's built-in web server. Good enough for the GET, POST, reverse-shell
# and blind-RCE exercises. Note: the injected commands run as YOUR user here,
# not as www-data, and flags are planted in a local folder this script prints.
#
# Requirements: php (>=7.4), and for the full experience: ping, nc, curl, dig.
#   Debian/Ubuntu/WSL:  sudo apt install php-cli iputils-ping netcat-traditional dnsutils curl
#
# SAFETY: binds to 127.0.0.1 only. Never run this on a shared or public host.

set -euo pipefail
cd "$(dirname "$0")"

APP_DIR="$PWD/app"
FLAG_DIR="$PWD/.lab-data/flags"
OPT_DIR="$PWD/.lab-data/opt-noc"
PORT="${PORT:-8080}"

mkdir -p "$FLAG_DIR" "$OPT_DIR"
cp -f flags/flag1_rce.txt   "$FLAG_DIR/flag1_rce.txt"
cp -f flags/flag3_post.txt  "$FLAG_DIR/flag3_post.txt"
cp -f flags/flag5_blind.txt "$FLAG_DIR/flag5_blind.txt"
cp -f flags/flag4_revshell.txt "$OPT_DIR/flag4_revshell.txt"

cat <<EOF

  AWPL Lab 01 — NimbusNet NOC Console  (no-Docker mode)
  ------------------------------------------------------
  URL              : http://127.0.0.1:${PORT}/
  Flags (flag 1/3/5): ${FLAG_DIR}
  Flag 4           : ${OPT_DIR}/flag4_revshell.txt
  Collaborator     : start separately ->  python3 collaborator/server.py

  ! Intentionally vulnerable. Localhost only. Ctrl-C to stop.
  ! In this mode injected commands run as '$(id -un)', not www-data.
  ! When the walkthrough says /var/www/flags, use the path above instead.

EOF

exec php -S 127.0.0.1:"${PORT}" -t "$APP_DIR"
