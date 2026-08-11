# Phase 24 — Live Hazard Warnings + Rerouting

## Objective

Detect hazards ahead of the driver along the active route polyline, surface live warnings during navigation, and offer a one-tap reroute to the safer alternative.

## Delivered

| Item | Location |
|------|----------|
| `NavigationHazardMonitor` | Hazards ahead of current position on polyline |
| `POST /api/v1/navigation/sessions/hazards-ahead` | Live hazard lookahead API |
| `hazard_lookahead_meters` config | Lookahead distance (default 1500 m) |
| `hazard_warning_cooldown_seconds` config | Client polling guidance (default 30 s) |
| `fetchHazardsAhead()` | Flutter repository method |
| Live hazard polling | `ActiveNavigationController` on GPS updates |
| Safer reroute | `rerouteToSafer()` recalculates from current position |
| Active navigation UI | Hazard banner + `SaferRouteCard` wired to reroute |
| Tests | 3 Pest (98 API) · 31 Flutter |

## API example

```bash
POST /api/v1/navigation/sessions/hazards-ahead
{
  "latitude": 12.9716,
  "longitude": 77.5946,
  "polyline": [
    {"latitude": 12.9716, "longitude": 77.5946},
    {"latitude": 12.9750, "longitude": 77.6063}
  ]
}
```

Response:

```json
{
  "data": {
    "hazards": [
      {
        "report_uuid": "...",
        "severity": "high",
        "distance_ahead_meters": 420,
        "category_slug": "pothole"
      }
    ],
    "count": 1
  }
}
```

## Explicitly not in Phase 24

- Push notifications for hazards (Phase 25)
- Background navigation service
- Turn-by-turn voice alerts

## Next

**PHASE 25 — NOTIFICATIONS**
