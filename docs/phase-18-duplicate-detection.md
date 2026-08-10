# Phase 18 — Duplicate Detection

## Objective

Detect nearby duplicate reports, let citizens link duplicates to a primary report, and keep linked duplicates off the map.

## Delivered

| Item | Location |
|------|----------|
| `report_duplicates` table | Primary ↔ duplicate links |
| `DuplicateReportDetector` | Candidate search + link validation |
| `POST /api/v1/reports/{uuid}/duplicate-link` | Link duplicate to primary |
| Create payload | Optional `linked_primary_uuid` on report create |
| Discovery filter | Excludes linked duplicates |
| Flutter | Report-anyway passes `linked_primary_uuid` |
| Tests | 4 Pest (76 API passing) |

## Configuration

```env
CITYGEN_DUPLICATE_RADIUS_METERS=100
CITYGEN_DUPLICATE_LOOKBACK_HOURS=48
```

## Explicitly not in Phase 18

- Admin merge workflow (Phase 31)
- AI-assisted duplicate detection (Phase 40)
- Automatic duplicate rejection (soft warning only)

## Next

**PHASE 19 — DESTINATION SEARCH**
