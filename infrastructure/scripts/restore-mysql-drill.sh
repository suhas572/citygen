#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
COMPOSE_FILE="$ROOT/infrastructure/docker/docker-compose.production.yml"
ENV_FILE="$ROOT/backend/api/.env.production"
COMPOSE=(docker compose --env-file "$ENV_FILE" -f "$COMPOSE_FILE")
PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"

echo "==> Create backup"
BACKUP_FILE="$("$ROOT/infrastructure/scripts/backup-mysql.sh" | grep '^BACKUP_PATH=' | cut -d= -f2-)"

DB_NAME="$(grep '^DB_DATABASE=' "$ENV_FILE" | cut -d= -f2-)"
MYSQL_ROOT_PASSWORD="$(grep '^MYSQL_ROOT_PASSWORD=' "$ENV_FILE" | cut -d= -f2-)"
DRILL_DB="citygen_restore_drill"

echo "==> Restore drill into $DRILL_DB"
gunzip -c "$BACKUP_FILE" | "${COMPOSE[@]}" exec -T mysql \
  mysql -uroot -p"${MYSQL_ROOT_PASSWORD}" -e "CREATE DATABASE IF NOT EXISTS ${DRILL_DB};"

gunzip -c "$BACKUP_FILE" | "${COMPOSE[@]}" exec -T mysql \
  mysql -uroot -p"${MYSQL_ROOT_PASSWORD}" "$DRILL_DB"

"${COMPOSE[@]}" exec -T mysql \
  mysql -uroot -p"${MYSQL_ROOT_PASSWORD}" -e "DROP DATABASE ${DRILL_DB};"

echo "==> Verify API still healthy after backup"
curl -fsk "https://${PUBLIC_HOST}/api/v1/health" | grep -q '"status"'

echo "Backup restore drill completed successfully."
