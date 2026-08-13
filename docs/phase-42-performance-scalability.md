# Phase 42 — Performance + Scalability

## Objective

Improve map discovery, duplicate detection, and platform health paths with indexes, caching, query caps, and observability — without changing citizen UX.

## Delivered

| Item | Location |
|------|----------|
| Report discovery indexes | `visibility + status + confidence`, `category + created_at + status` |
| Category list caching | `CategoryService::listForClient()` with TTL + forget on mutations |
| Discovery query cap | Limits bbox SQL rows before PHP distance filter |
| Duplicate bbox prefilter | Radius bounding box before in-memory distance check |
| `RequestTiming` middleware | `X-Response-Time-Ms` header + slow-request logging |
| `PlatformHealthService` | Database + cache checks on `/health` |
| Config | `citygen.performance.*` |
| Tests | 3 Pest (190 API total) · 38 Flutter (unchanged) |

## Config

```env
CITYGEN_CATEGORIES_CACHE_MINUTES=5
CITYGEN_DISCOVERY_QUERY_CAP_MULTIPLIER=5
CITYGEN_SLOW_REQUEST_MS=1500
```

## Explicitly not in Phase 42

- Read replicas / sharding
- Redis cluster tuning guide
- CDN for media (deployment phase)
- Flutter map tile caching changes

## Next

**PHASE 43 — Complete Regression**
