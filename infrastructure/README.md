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

GitHub Actions workflow: `.github/workflows/api.yml`
