# CityGen API

Laravel authoritative backend for CityGen.

## Stack

- Laravel 13
- MySQL (production/local Docker)
- Redis queues/cache
- Sanctum bearer-token auth (register, login, OTP, social, `/me`)
- Pest tests

## Quick start (local)

```bash
# Start dependencies
docker compose -f ../../infrastructure/docker/docker-compose.yml up -d

cd backend/api
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve --port=8080
```

Health check: `GET http://localhost:8080/api/v1/health`

## Architecture conventions

| Area | Convention |
|------|------------|
| API | `/api/v1/*` versioned REST |
| Public IDs | `uuid` column + `HasPublicUuid` trait |
| Base model | `App\Models\BaseModel` (timestamps + soft deletes) |
| Errors | `ApiResponse` envelope with `request_id` |
| Media | `ObjectStorageGateway` → `media` or `s3` disk |
| Queues | Redis (`HeartbeatJob` sample) |
| Scheduler | `citygen:heartbeat` every 5 minutes |

## Test

```bash
php artisan test
vendor/bin/pint --test
```

## Phase status

**Phase 4 — Backend Foundation** (no auth or domain modules yet).
