# Phase 9 — Backend-Configurable Report Categories

## Objective

Move the report category catalog from Flutter hardcoding to backend configuration, with admin CRUD and a public mobile API.

## Delivered

| Item | Location |
|------|----------|
| `report_categories` table | slug, icon, sort, severity rules, aging/nav config |
| `GET /api/v1/categories` | Enabled, non-archived categories for mobile |
| Category service | `CategoryService` with audit on mutations |
| Admin Filament resource | Report Categories CRUD, reorder, archive |
| Seed catalog | Matches Phase 2 prototype categories |
| Flutter repository | `CategoryRepository` + `CategoriesController` |
| Report flow wired | Category grid loads from API (mock fallback offline) |
| Tests | 4 Pest + 1 Flutter parsing test (34 API / 23 Flutter passing) |

## API shape

```json
{
  "data": [{
    "id": "pothole",
    "uuid": "...",
    "slug": "pothole",
    "name": "Pothole",
    "icon_key": "pothole",
    "sort_order": 1,
    "requires_media": true,
    "default_severity": "high",
    "allowed_severities": ["medium", "high", "critical"],
    "rules": {
      "lifetime_hours": 168,
      "verification_interval_hours": 24,
      "navigation_impact": "high"
    }
  }]
}
```

`id` uses stable `slug` for client/marker compatibility.

## Explicitly not in Phase 9

- Report creation API (Phase 10)
- Subcategories table
- Category→department routing maps (government phases)
- Full `/config` aggregate endpoint (can add later)

## Next

**PHASE 10 — REPORT CREATION**
