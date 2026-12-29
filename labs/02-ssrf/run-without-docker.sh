#!/usr/bin/env bash
#
# AWPL Lab 02 — run WITHOUT Docker (host / WSL / VM fallback).
#
# Docker is strongly recommended for this lab (it gives real network isolation).
# This fallback reproduces the same hostnames and ports using separate loopback
# addresses (127.0.0.1 / .2 / .3 / .4) so every payload in the walkthrough works
# unchanged. Caveat: in this mode the "internal" services are technically also
# reachable directly from your host, so the "you can only get there via SSRF"
# realism is weaker. The exploitation steps are identical.
#
# Requires: php (>=7.4) with curl, python3, and sudo (to bind :80 and edit
# /etc/hosts). Run:  sudo ./run-without-docker.sh
#
# SAFETY: everything binds to 127.0.0.0/8 only. Never run on a shared host.

set -euo pipefail
cd "$(dirname "$0")"
if [[ $EUID -ne 0 ]]; then echo "Please run with sudo (needs :80 + /etc/hosts)." >&2; exit 1; fi

HOSTS=(
  "127.0.0.1 cdn.vaultline.local"
  "127.0.0.2 metadata.internal"
  "127.0.0.3 internal-admin"
  "127.0.0.4 collaborator"
)
for h in "${HOSTS[@]}"; do grep -qF "$h" /etc/hosts || echo "$h  # awpl-lab02" >> /etc/hosts; done

# file:// target (flag 6)
mkdir -p /opt/vaultline && cp flags/secret.key /opt/vaultline/secret.key

cleanup(){ kill $(jobs -p) 2>/dev/null || true; sed -i '/# awpl-lab02/d' /etc/hosts; }
trap cleanup EXIT INT TERM

# web front-end (= cdn.vaultline.local) on :80. Multi-worker so loopback self-requests don't block.
PHP_CLI_SERVER_WORKERS=8 php -S 127.0.0.1:80 -t app          >/tmp/awpl02-web.log  2>&1 &
PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.3:8080 internal-admin/index.php >/tmp/awpl02-ia.log 2>&1 &
python3 -c "import runpy,sys; sys.argv=['s']; exec(open('metadata/server.py').read().replace('0.0.0.0','127.0.0.2'))" >/tmp/awpl02-md.log 2>&1 &
python3 -c "exec(open('collaborator/server.py').read().replace('0.0.0.0','127.0.0.4'))" >/tmp/awpl02-co.log 2>&1 &

cat <<EOF

  AWPL Lab 02 — Vaultline Integrations Console  (no-Docker mode)
  --------------------------------------------------------------
  Front-end        : http://127.0.0.1/            (= cdn.vaultline.local)
  internal-admin   : internal-admin:8080          (reach it via SSRF)
  metadata (IMDS)  : metadata.internal            (reach it via SSRF)
  collaborator     : collaborator:9001  -> logs:  tail -f /tmp/awpl02-co.log

  ! Intentionally vulnerable. Loopback only. Ctrl-C to stop (restores /etc/hosts).

EOF
wait
