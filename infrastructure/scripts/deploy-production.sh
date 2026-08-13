#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
COMPOSE_FILE="$ROOT/infrastructure/docker/docker-compose.production.yml"
ENV_FILE="$ROOT/backend/api/.env.production"
PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"

if ! docker info >/dev/null 2>&1; then
  echo "Docker is not running. Start Docker Desktop, then re-run this script." >&2
  echo "On macOS: open -a Docker" >&2
  exit 1
fi

export CITYGEN_PUBLIC_HOST="$PUBLIC_HOST"

echo "==> Prepare production environment file"
"$ROOT/infrastructure/scripts/setup-production-env.sh"

if [ ! -f "$ENV_FILE" ]; then
  echo "Missing $ENV_FILE" >&2
  exit 1
fi

COMPOSE=(docker compose --env-file "$ENV_FILE" -f "$COMPOSE_FILE")

echo "==> Build and start production stack"
"${COMPOSE[@]}" up -d --build

echo "==> Wait for API health"
deadline=$((SECONDS + 180))
until curl -fsk "https://${PUBLIC_HOST}/api/v1/health" >/dev/null 2>&1; do
  if [ "$SECONDS" -ge "$deadline" ]; then
    echo "API health check timed out" >&2
    "${COMPOSE[@]}" ps
    exit 1
  fi
  sleep 5
done

echo "==> Readiness check (in container)"
"${COMPOSE[@]}" exec -T api php artisan citygen:readiness-check

echo "==> Smoke tests"
"$ROOT/infrastructure/scripts/smoke-deploy.sh"

echo "==> Backup drill (create + restore verification)"
"$ROOT/infrastructure/scripts/restore-mysql-drill.sh"

echo ""
echo "Production stack is running."
echo "  API:      https://${PUBLIC_HOST}"
echo "  Admin:    https://${PUBLIC_HOST}/admin"
echo "  Health:   https://${PUBLIC_HOST}/api/v1/health"
echo ""
echo "Mobile release build:"
echo "  ./infrastructure/scripts/build-mobile-release.sh"
echo ""
echo "Physical iPhone (same Wi‑Fi): set CITYGEN_API_PORT_BIND=0.0.0.0 in .env.production,"
echo "  restart stack, then run app with:"
echo "  --dart-define=API_BASE_URL=http://<your-lan-ip>:8080/api/v1"
