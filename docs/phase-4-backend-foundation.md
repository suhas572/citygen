# Phase 4 — Backend Foundation

## Objective

Initialize the Laravel/MySQL API skeleton with versioning, environment architecture, queues, scheduler, storage abstraction, testing, and database conventions.

## Delivered

| Item | Location |
|------|----------|
| Laravel API app | `backend/api/` |
| Versioned routes | `GET /api/v1/health` |
| Request ID middleware | `AssignRequestId` |
| API error envelope | `App\Support\Api\ApiResponse` |
| Object storage abstraction | `ObjectStorageGateway` |
| Sample domain table | `app_settings` migration + model |
| UUID convention | `HasPublicUuid` trait |
| Queue sample | `HeartbeatJob` |
| Scheduler sample | `citygen:heartbeat` |
| Docker services | `infrastructure/docker/docker-compose.yml` |
| CI | `.github/workflows/api.yml` |

## Explicitly not in Phase 4

- Authentication (Phase 5)
- Report/category modules
- Admin/Filament

## Next

**PHASE 5 — AUTHENTICATION**
