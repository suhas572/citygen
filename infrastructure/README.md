# Infrastructure

Local development and CI assets for CityGen.

## Docker (local dependencies)

```bash
docker compose -f infrastructure/docker/docker-compose.yml up -d
```

Services: MySQL · Redis · MinIO (S3-compatible)

## API bootstrap

```bash
./infrastructure/scripts/bootstrap-api.sh
cd backend/api && php artisan serve --port=8080
```

Health: `GET http://localhost:8080/api/v1/health`

## CI

| Workflow | Scope |
|----------|-------|
| `.github/workflows/api.yml` | API tests on `backend/api/**` changes |
| `.github/workflows/mobile.yml` | Flutter analyze + test |
| `.github/workflows/regression.yml` | Full suite on `main` |

## Production readiness

```bash
./infrastructure/scripts/production-readiness-check.sh
```

See [docs/deployment/production-checklist.md](../docs/deployment/production-checklist.md) and [staging-runbook.md](../docs/deployment/staging-runbook.md).

## Production deploy

```bash
./infrastructure/scripts/deploy-production.sh
```

See [docs/deployment/production-deploy.md](../docs/deployment/production-deploy.md).

## Docker image (API)

```bash
docker build -f infrastructure/docker/api.Dockerfile -t citygen-api .
```
