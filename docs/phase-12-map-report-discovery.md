# Phase 12 — Map Report Discovery

## Objective

Replace mock map report markers with API-driven nearby/viewport discovery, including filters and basic marker clustering.

## Delivered

| Item | Location |
|------|----------|
| `GET /api/v1/reports/nearby` | Radius/viewport query with category + severity filters |
| `ReportService::discoverNearby` | Public, active, non-expired reports with distance sorting |
| `MapReportResource` | Lean map marker payload with `distance_meters` |
| Flutter `MapReportsRepository` | Fetches nearby reports from API |
| `MapReportsController` | Loads on location change; mock fallback offline |
| `MapFilterBar` | Category + severity filter chips |
| `MapReportClusterer` | Groups markers within ~75m |
| Map home | Loading/empty/offline states wired to discovery |
| Tests | 4 Pest + 2 Flutter parsing/cluster tests (49 API / 26 Flutter passing) |

## API examples

```bash
GET /api/v1/reports/nearby?latitude=12.9716&longitude=77.5946&radius_meters=2000
Authorization: Bearer <token>

GET /api/v1/reports/nearby?latitude=12.9716&longitude=77.5946&category_slugs[]=pothole&severities[]=high
```

## Configuration

```env
CITYGEN_DISCOVERY_DEFAULT_RADIUS_METERS=2000
CITYGEN_DISCOVERY_MAX_RADIUS_METERS=10000
CITYGEN_DISCOVERY_MAX_RESULTS=100
```

## Explicitly not in Phase 12

- Full report detail API/page (Phase 13)
- Server-side marker clustering tiles
- Map camera viewport debounce / bbox refresh on pan
- Report preview media thumbnails from API

## Next

**PHASE 13 — REPORT DETAILS**
