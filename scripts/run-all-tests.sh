#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

echo "==> Laravel API tests"
cd "$ROOT/backend/api"
php artisan test

echo "==> Laravel Pint"
vendor/bin/pint --test

echo "==> Flutter analyze"
cd "$ROOT/apps/mobile"
flutter analyze --fatal-infos

echo "==> Flutter tests"
flutter test

echo "All regression checks passed."
