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

## Phase 44 deliverables (later)

Full CI/CD docs, runbooks, staging/prod checklists, app signing, monitoring dashboards, backup drills.

Infrastructure folder `infrastructure/` holds Compose, CI workflows, and scripts as they are introduced (not all in Phase 0).
