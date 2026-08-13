# Deployment Architecture

## Selected approach

Environment-separated deploy with containers for API/workers; managed MySQL + Redis; object storage; CI for test/build; mobile via store pipelines.

```
Developers
  → GitHub (or equivalent)
  → CI: analyze + test
  → Staging
  → Production (manual approve)
```

```
[Load balancer / HTTPS]
    → Laravel API (php-fpm / Octane later if needed)
    → Queue workers
    → Scheduler (single leader)
[MySQL] [Redis] [S3-compatible storage]
[Flutter apps] → stores (Play / App Store)
[Admin] → same API VPC, admin host hardened
```

## Environments

| Env | Purpose |
|-----|---------|
| Local | Docker Compose optional: API, MySQL, Redis, MinIO |
| Staging | Production-like; test data; restricted |
| Production | HA as scale requires; backups; monitoring |

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Packaging | Docker for API/workers | Repeatable | Bare metal PHP only — drift risk |
| Mobile | Store releases + staged rollouts | Standard | Direct APK only — limited iOS |
| Secrets | Env / secret manager | No secrets in git | Checked-in .env — rejected |
| Observability | Structured logs, error tracking (e.g. Sentry), request IDs | Operability | Logs only — weak |

## Backups & safety

- Automated MySQL backups + tested restore
- Storage versioning/lifecycle policies
- Queue failure alerts
- Maintenance notices via admin content/flags

## Phase 44 deliverables

| Asset | Purpose |
|-------|---------|
| `citygen:readiness-check` | Pre-deploy env/infra validation |
| `.env.production.example` | Staging/production env template |
| `infrastructure/docker/api.Dockerfile` | API container image |
| `production-readiness-check.sh` | Deploy gate script |
| [staging-runbook.md](staging-runbook.md) | Staging deploy + smoke |
| [production-checklist.md](production-checklist.md) | Go-live checklist |

Infrastructure folder `infrastructure/` holds Compose, CI workflows, Docker images, and scripts.
