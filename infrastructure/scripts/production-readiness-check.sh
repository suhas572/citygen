#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
API_DIR="$ROOT/backend/api"

cd "$API_DIR"

echo "==> Production readiness"
php artisan citygen:readiness-check

echo "==> Migrations pending check"
php artisan migrate:status

echo "Production readiness checks completed."
