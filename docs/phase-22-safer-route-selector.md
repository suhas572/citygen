# Phase 22 — Alternative Routes + Safer Route Selector

## Objective

Select a meaningful safer route from multiple candidates using hazard counts and admin time thresholds, and expose the recommendation in the routes API.

## Delivered

| Item | Location |
|------|----------|
| `SaferRouteSelector` | Picks safer route within max extra minutes |
| Routes API | Returns `recommended_route_id` + `is_safer` flags |
| Flutter | Parses `recommended_route_id` in route calculation result |
| Tests | 2 unit + updated route API tests (91 API · 30 Flutter) |

## Configuration

```env
CITYGEN_NAVIGATION_MAX_SAFER_EXTRA_MINUTES=10
```

## Next

**PHASE 23 — ACTIVE NAVIGATION**
