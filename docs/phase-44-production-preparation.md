# Phase 44 — Production Preparation

## Objective

Ship production-ready deployment assets: readiness checks, env template, Docker image, runbooks, and checklists so staging and production can be promoted safely.

## Delivered

| Item | Location |
|------|----------|
| `ProductionReadinessService` | Env, DB, cache, queue, media disk checks |
| `citygen:readiness-check` | Artisan command (`--json` optional) |
| `.env.production.example` | Production/staging env template |
| `api.Dockerfile` | Optimized API container build |
| `docker-compose.production.yml` | Full stack: API, worker, scheduler, TLS, data stores |
| `deploy-production.sh` | One-command production deploy |
| `smoke-deploy.sh` | Post-deploy HTTP smoke tests |
| `backup-mysql.sh` / `restore-mysql-drill.sh` | Backup + restore drill |
| `build-mobile-release.sh` | Flutter release APK with prod API URL |
| `production-checklist.md` | Pre-go-live checklist |
| `staging-runbook.md` | Staging deploy + smoke steps |
| Tests | 3 Pest deploy/readiness (196 API total) · 38 Flutter |

## Production deploy

```bash
./infrastructure/scripts/deploy-production.sh
```

See [production-deploy.md](deployment/production-deploy.md).

## Readiness check

```bash
cd backend/api && php artisan citygen:readiness-check
# or
./infrastructure/scripts/production-readiness-check.sh
```

Checks: `APP_KEY`, `APP_DEBUG` (production), `LOG_LEVEL`, database, cache, queue (Redis in prod), media disk (S3 in prod).

## Release gate

```bash
./scripts/run-all-tests.sh
./infrastructure/scripts/deploy-production.sh
```

Complete [production-checklist.md](deployment/production-checklist.md) before cloud go-live.

## Roadmap complete

All 45 phases (0–44) are complete. CityGen is ready for staging deployment and production promotion per runbooks.
