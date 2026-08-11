# Phase 23 — Active Navigation

## Objective

Start server-tracked navigation sessions, stream GPS updates during active navigation, and show live instruction, distance, and ETA on the navigation screen.

## Delivered

| Item | Location |
|------|----------|
| `navigation_sessions` table | Server-side session tracking |
| `POST /api/v1/navigation/sessions` | Start navigation |
| `PATCH /api/v1/navigation/sessions/{uuid}` | End completed/cancelled |
| `GET /api/v1/navigation/sessions/active` | Fetch active session |
| `ActiveNavigationController` | GPS stream + progress updates |
| `NavigationProgressCalculator` | Remaining distance + ETA |
| Active navigation UI | Route polyline + live instruction card |
| Tests | 4 Pest (95 API) · 31 Flutter |

## API example

```bash
POST /api/v1/navigation/sessions
{
  "destination_name": "City Hospital",
  "destination_latitude": 12.975,
  "destination_longitude": 77.6063,
  "route_id": "fastest",
  "route_label": "Fastest",
  "duration_minutes": 20,
  "distance_km": 8.4
}
```

## Explicitly not in Phase 23

- Live hazard rerouting (Phase 24)
- Turn-by-turn voice guidance
- Background navigation notifications

## Next

**PHASE 24 — LIVE HAZARD WARNINGS + REROUTING**
