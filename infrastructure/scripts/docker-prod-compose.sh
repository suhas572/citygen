#!/usr/bin/env bash
# Run production docker compose with backend/api/.env.production loaded.
# Example: ./infrastructure/scripts/docker-prod-compose.sh build api
# Example: ./infrastructure/scripts/docker-prod-compose.sh up -d api
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
ENV_FILE="$ROOT/backend/api/.env.production"
COMPOSE_FILE="$ROOT/infrastructure/docker/docker-compose.production.yml"

if [ ! -f "$ENV_FILE" ]; then
  echo "Missing $ENV_FILE — run ./infrastructure/scripts/setup-production-env.sh first." >&2
  exit 1
fi

export CITYGEN_PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"

exec docker compose --env-file "$ENV_FILE" -f "$COMPOSE_FILE" "$@"
