# Phase 20 — Routing Foundation

## Objective

Introduce a swappable route calculation provider and wire the route preview screen to fetch fastest/safer candidates from the API.

## Delivered

| Item | Location |
|------|----------|
| `RouteProvider` contract | Swappable routing backend |
| `MockRouteProvider` | Fastest + safer candidates with geo polylines |
| `POST /api/v1/navigation/routes` | Origin → destination route calc |
| `NavigationRouteService` | Provider orchestration |
| Flutter `calculateRoutes()` | API with mock fallback |
| Route preview screen | Async loading from API |
| `RouteCandidate.fromJson` | Geo polyline → map display coords |
| Tests | 3 Pest (85 API) · 30 Flutter |

## API example

```bash
POST /api/v1/navigation/routes
Authorization: Bearer <token>
{
  "origin_latitude": 12.9716,
  "origin_longitude": 77.5946,
  "destination_latitude": 12.9750,
  "destination_longitude": 77.6063,
  "destination_name": "City Hospital"
}
```

## Explicitly not in Phase 20

- Real hazard evaluation along routes (Phase 21)
- Safer route selection policy engine (Phase 22)
- Google Directions / Mapbox adapter (swap provider later)
- Active turn-by-turn navigation (Phase 23)

## Next

**PHASE 21 — ROUTE HAZARD EVALUATOR**
