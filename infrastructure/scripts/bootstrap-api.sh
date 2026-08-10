#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/../.." && pwd)"
API_DIR="$ROOT_DIR/backend/api"

cd "$API_DIR"

if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate
fi

php artisan migrate --force

echo "CityGen API ready. Run: php artisan serve --port=8080"
