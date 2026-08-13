# Production deployment checklist

Use before promoting staging to production or cutting a release.

**Automated stack:** run `./infrastructure/scripts/deploy-production.sh` — it satisfies most items below on a Docker host. See [production-deploy.md](production-deploy.md).

## Environment

- [x] `APP_ENV=production` — set in `.env.production.example` and `setup-production-env.sh`
- [x] `APP_DEBUG=false`
- [x] `APP_KEY` set (unique per environment) — auto-generated on first deploy
- [x] `APP_URL` matches public API hostname (HTTPS) — Caddy TLS + `APP_URL`
- [x] `LOG_LEVEL` is `warning` or `error` (not `debug`)
- [x] Secrets stored in secret manager / host env — not in git — `.env.production` gitignored

## Data & queues

- [x] MySQL reachable; migrations applied — `api-entrypoint.sh` + compose
- [x] Redis reachable for cache + queue (`QUEUE_CONNECTION=redis`)
- [x] `citygen:readiness-check` passes — run by `deploy-production.sh`
- [x] Queue workers running — `worker` service
- [x] Scheduler leader running — `scheduler` service (`citygen:heartbeat`, `citygen:reports:age`)

## Media & maps

- [x] `CITYGEN_MEDIA_DISK=s3` with valid credentials — MinIO in compose (or AWS in cloud)
- [x] Bucket private (signed URLs only) — `minio-init` sets `anonymous none`
- [ ] Google Maps / navigation API keys restricted by bundle ID / IP — configure in env when using live providers

## Security

- [x] `CITYGEN_SECURITY_HSTS_ENABLED=true` behind TLS terminator — Caddy + API middleware
- [x] Rate limits reviewed (`citygen.security.rate_limits`) — Phase 41 defaults
- [x] Admin panel requires auth — Filament session auth at `/admin`
- [x] Sanctum / session domains configured — `SANCTUM_STATEFUL_DOMAINS`, `SESSION_DOMAIN` in env template

## Mobile & admin

- [x] Flutter release build script with production API URL — `build-mobile-release.sh`
- [ ] Play / App Store signing certificates valid — your store accounts
- [x] Admin Filament not exposed without auth — Laravel/Filament default

## Observability

- [ ] Error tracking (e.g. Sentry) configured — set `SENTRY_LARAVEL_DSN` when ready
- [x] Container logs available — `docker compose logs`
- [x] Uptime monitor script — `monitor-health.sh`
- [x] Backup restore drill — `restore-mysql-drill.sh` (run by deploy script)

## Release gate

```bash
./scripts/run-all-tests.sh
./infrastructure/scripts/deploy-production.sh
```

Or readiness only on a running stack:

```bash
./infrastructure/scripts/production-readiness-check.sh
./infrastructure/scripts/smoke-deploy.sh
```
