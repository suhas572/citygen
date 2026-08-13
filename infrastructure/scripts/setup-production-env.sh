#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
API_DIR="$ROOT/backend/api"
ENV_FILE="$API_DIR/.env.production"
TEMPLATE="$API_DIR/.env.production.example"

if [ -f "$ENV_FILE" ]; then
  echo "Using existing $ENV_FILE"
  exit 0
fi

if [ ! -f "$TEMPLATE" ]; then
  echo "Missing template: $TEMPLATE" >&2
  exit 1
fi

rand_hex() {
  openssl rand -hex 16
}

DB_PASSWORD="$(rand_hex)"
MYSQL_ROOT_PASSWORD="$(rand_hex)"
MINIO_PASSWORD="$(rand_hex)"
ADMIN_PASSWORD="$(rand_hex)"
APP_KEY="base64:$(openssl rand -base64 32)"
PUBLIC_HOST="${CITYGEN_PUBLIC_HOST:-localhost}"

cp "$TEMPLATE" "$ENV_FILE"

replace() {
  local key="$1"
  local value="$2"
  if grep -q "^${key}=" "$ENV_FILE"; then
    sed -i.bak "s|^${key}=.*|${key}=${value}|" "$ENV_FILE"
  else
    echo "${key}=${value}" >> "$ENV_FILE"
  fi
}

replace APP_KEY "$APP_KEY"
replace APP_URL "https://${PUBLIC_HOST}"
replace DB_PASSWORD "$DB_PASSWORD"
replace MYSQL_ROOT_PASSWORD "$MYSQL_ROOT_PASSWORD"
replace MINIO_ROOT_PASSWORD "$MINIO_PASSWORD"
replace MINIO_ROOT_USER "minio"
replace AWS_ACCESS_KEY_ID "minio"
replace AWS_SECRET_ACCESS_KEY "$MINIO_PASSWORD"
replace AWS_ENDPOINT "http://minio:9000"
replace AWS_USE_PATH_STYLE_ENDPOINT "true"
replace CITYGEN_SUPER_ADMIN_EMAIL "admin@citygen.local"
replace CITYGEN_SUPER_ADMIN_PASSWORD "$ADMIN_PASSWORD"
replace SANCTUM_STATEFUL_DOMAINS "$PUBLIC_HOST"
# Leave SESSION_DOMAIN empty — "localhost" breaks cookies in some browsers
replace SESSION_DOMAIN ""
replace SESSION_SECURE_COOKIE "true"

rm -f "$ENV_FILE.bak"

echo "Created $ENV_FILE"
echo "Super admin: admin@citygen.local / $ADMIN_PASSWORD"
echo "Public API URL: https://${PUBLIC_HOST}"
