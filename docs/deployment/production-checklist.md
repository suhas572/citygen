# Production deployment checklist

Use before promoting staging to production or cutting a release.

## Environment

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_KEY` set (unique per environment)
- [ ] `APP_URL` matches public API hostname (HTTPS)
- [ ] `LOG_LEVEL` is `warning` or `error` (not `debug`)
- [ ] Secrets stored in secret manager / host env — not in git

## Data & queues

- [ ] MySQL reachable; migrations applied (`php artisan migrate --force`)
- [ ] Redis reachable for cache + queue (`QUEUE_CONNECTION=redis`)
- [ ] `citygen:readiness-check` passes
- [ ] Queue workers running
- [ ] Scheduler leader running (`citygen:heartbeat`, `citygen:reports:age`)

## Media & maps

- [ ] `CITYGEN_MEDIA_DISK=s3` with valid AWS/S3 credentials
- [ ] Bucket policy restricts public read to signed URLs only
- [ ] Google Maps / navigation API keys restricted by bundle ID / IP

## Security

- [ ] `CITYGEN_SECURITY_HSTS_ENABLED=true` behind TLS terminator
- [ ] Rate limits reviewed (`citygen.security.rate_limits`)
- [ ] Admin panel on hardened host; super-admin credentials rotated
- [ ] Sanctum / session domains configured for production hosts

## Mobile & admin

- [ ] Flutter release build with production API base URL
- [ ] Play / App Store signing certificates valid
- [ ] Admin Filament URL not exposed without auth

## Observability

- [ ] Error tracking (e.g. Sentry) configured
- [ ] Log aggregation shipping from API hosts
- [ ] Uptime monitor on `GET /api/v1/health`
- [ ] Backup restore drill completed within 30 days

## Release gate

```bash
./scripts/run-all-tests.sh
cd backend/api && php artisan citygen:readiness-check
```
