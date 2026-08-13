#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
COMPOSE_FILE="$ROOT/infrastructure/docker/docker-compose.production.yml"
ENV_FILE="$ROOT/backend/api/.env.production"
COMPOSE=(docker compose --env-file "$ENV_FILE" -f "$COMPOSE_FILE")
BACKUP_DIR="$ROOT/infrastructure/backups"
STAMP="$(date +%Y%m%d-%H%M%S)"
OUT="$BACKUP_DIR/mysql-${STAMP}.sql.gz"

mkdir -p "$BACKUP_DIR"

DB_NAME="$(grep '^DB_DATABASE=' "$ENV_FILE" | cut -d= -f2-)"
MYSQL_ROOT_PASSWORD="$(grep '^MYSQL_ROOT_PASSWORD=' "$ENV_FILE" | cut -d= -f2-)"

echo "==> Backing up MySQL database $DB_NAME to $OUT"
"${COMPOSE[@]}" exec -T mysql \
  mysqldump -uroot -p"${MYSQL_ROOT_PASSWORD}" --single-transaction "$DB_NAME" \
  | gzip > "$OUT"

echo "Backup complete: $OUT"
echo "BACKUP_PATH=$OUT"
