# Production deploy

One-command production stack for staging/production-like hosting (Docker).

## Troubleshooting

### Error -102 / connection refused on `https://localhost`

This means nothing is listening on port 443. Common causes:

1. **Docker Desktop is not running** — start it (`open -a Docker` on macOS), then redeploy.
2. **Stack not deployed** — run `./infrastructure/scripts/deploy-production.sh`.
3. **API still starting** — wait ~2 minutes after deploy; check `docker compose ... ps`.

Verify:

```bash
curl -fsk https://localhost/api/v1/health
```

## Quick start

```bash
./infrastructure/scripts/deploy-production.sh
```

This will:

1. Generate `backend/api/.env.production` (secrets, keys, admin password)
2. Build and start MySQL, Redis, MinIO (S3), API, queue worker, scheduler, Caddy (TLS)
3. Run migrations and baseline seeders
4. Run `citygen:readiness-check`
5. Run HTTP smoke tests (health, config, categories, transparency, auth, nearby)
6. Run MySQL backup + restore drill

## URLs

| Service | URL |
|---------|-----|
| API | `https://localhost` |
| Health | `https://localhost/api/v1/health` |
| Admin | `https://localhost/admin` |

Override host: `CITYGEN_PUBLIC_HOST=api.example.com ./infrastructure/scripts/deploy-production.sh`

## Mobile release build

```bash
./infrastructure/scripts/build-mobile-release.sh
```

## Operations

| Task | Command |
|------|---------|
| Readiness | `docker compose -f infrastructure/docker/docker-compose.production.yml exec api php artisan citygen:readiness-check` |
| Backup | `./infrastructure/scripts/backup-mysql.sh` |
| Monitor | `./infrastructure/scripts/monitor-health.sh` |
| Smoke | `./infrastructure/scripts/smoke-deploy.sh` |
| Stop | `docker compose -f infrastructure/docker/docker-compose.production.yml down` |

## Cloud production

For AWS/GCP managed MySQL, Redis, and S3:

1. Copy `.env.production.example` values to your secret manager
2. Point `DB_HOST`, `REDIS_HOST`, `AWS_*` at managed services (remove MinIO from compose)
3. Run API image behind your TLS load balancer
4. Complete [production-checklist.md](production-checklist.md)
