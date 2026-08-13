#!/usr/bin/env sh
set -e

if [ "${CITYGEN_SKIP_BOOTSTRAP:-}" != "1" ]; then
  echo "==> Waiting for database"
  until php artisan db:show 2>/dev/null; do
    sleep 2
  done

  echo "==> Running migrations"
  php artisan migrate --force

  echo "==> Seeding baseline data"
  php artisan db:seed --force
fi

if [ "${APP_ENV:-local}" = "production" ]; then
  echo "==> Caching config for production"
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
fi

exec "$@"
