# Staging runbook

Deploy API and verify citizen flows before production promotion.

## 1. Prepare

```bash
git checkout main
git pull
./scripts/run-all-tests.sh
```

## 2. Staging deploy (API)

1. Set environment from `backend/api/.env.production.example` (staging values).
2. Run migrations: `php artisan migrate --force`
3. Cache config (production): `php artisan config:cache && php artisan route:cache`
4. Run readiness: `php artisan citygen:readiness-check`
5. Start workers: `php artisan queue:work redis --sleep=3`
6. Confirm scheduler cron invokes `php artisan schedule:run`

## 3. Smoke verification

| Check | Endpoint / action |
|-------|-------------------|
| Health | `GET /api/v1/health` → `status: ok`, checks pass |
| Config | `GET /api/v1/config` |
| Auth | Register/login test account |
| Map | `GET /api/v1/reports/nearby` |
| Report | `POST /api/v1/reports` (test category) |
| Transparency | `GET /api/v1/transparency/summary` |

## 4. Mobile staging build

1. Point `apps/mobile` API base URL to staging host.
2. `flutter test` && `flutter build apk` (or iOS archive).
3. Exercise SEE → REPORT → GO SAFER on device against staging.

## 5. Rollback

- Revert deployment to previous image/release tag.
- Roll back migration only if forward migration is incompatible (prefer forward-fix).
- Invalidate Sanctum tokens if auth compromise suspected: `users.tokens` purge for affected users.

## 6. Promote to production

Complete [production-checklist.md](production-checklist.md) before go-live.
