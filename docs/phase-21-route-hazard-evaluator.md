# Phase 21 — Route Hazard Evaluator

## Objective

Evaluate active civic hazards along route geometry and return real hazard counts for route candidates.

## Delivered

| Item | Location |
|------|----------|
| `RouteHazardEvaluator` | Corridor distance check against route polylines |
| Route calculate integration | `hazard_count` computed server-side per candidate |
| `POST /api/v1/navigation/routes/evaluate` | Standalone polyline evaluation |
| Filters | Active, public, confident, non-duplicate, non-expired reports |
| Tests | 4 Pest (89 API passing) |

## Configuration

```env
CITYGEN_NAVIGATION_CORRIDOR_WIDTH_METERS=80
```

## Next

**PHASE 22 — ALTERNATIVE ROUTES + SAFER ROUTE SELECTOR**
