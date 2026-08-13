#!/usr/bin/env bash
set -euo pipefail

PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"
URL="https://${PUBLIC_HOST}/api/v1/health"
INTERVAL="${MONITOR_INTERVAL_SECONDS:-60}"

echo "Monitoring $URL every ${INTERVAL}s"

while true; do
  if curl -fsk "$URL" >/dev/null 2>&1; then
    echo "$(date -Iseconds) OK"
  else
    echo "$(date -Iseconds) FAIL" >&2
  fi
  sleep "$INTERVAL"
done
