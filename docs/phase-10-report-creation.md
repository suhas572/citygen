# Phase 10 — Report Creation

## Objective

Enable citizens to submit hazard reports to the backend with location, category, severity, and validation against category rules.

## Delivered

| Item | Location |
|------|----------|
| `reports` table | Location, category, severity, status, lifecycle timestamps |
| `report_status_histories` | Append-only status transitions |
| `POST /api/v1/reports` | Authenticated report creation |
| `POST /api/v1/reports/duplicate-check` | Nearby duplicate soft warning |
| `GET /api/v1/reports/mine` | Paginated list of user's reports |
| `ReportService` | Category/severity/media validation, expiry scheduling |
| Flutter repository | `ReportRepository` + wired report flow |
| Duplicate UX | API-backed check before submit; mock fallback offline |
| Tests | 6 Pest + 1 Flutter parsing test (40 API / 24 Flutter passing) |

## API examples

```bash
POST /api/v1/reports
Authorization: Bearer <token>
{
  "category_slug": "pothole",
  "severity": "high",
  "latitude": 12.9716,
  "longitude": 77.5946,
  "location_accuracy": 12.5,
  "description": "Large pothole near the curb.",
  "media_attached": true
}
```

## Explicitly not in Phase 10

- Media upload pipeline (Phase 11) — `media_attached` flag only
- Map nearby/viewport discovery API (Phase 12)
- XP ledger updates (Phase 26)
- Full duplicate merge workflow (Phase 18)

## Next

**PHASE 12 — MAP REPORT DISCOVERY**
