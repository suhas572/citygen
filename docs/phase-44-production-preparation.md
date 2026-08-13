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
| `production-readiness-check.sh` | Wrapper script for deploy gate |
| `production-checklist.md` | Pre-go-live checklist |
| `staging-runbook.md` | Staging deploy + smoke steps |
| Tests | 2 Pest readiness tests (195 API total) · 38 Flutter |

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
cd backend/api && php artisan citygen:readiness-check
```

Complete [production-checklist.md](deployment/production-checklist.md) before production.

## Roadmap complete

All 45 phases (0–44) are complete. CityGen is ready for staging deployment and production preparation per runbooks.
