# Phase 38 — Adopt-a-Street

## Objective

Let citizens steward neighborhood blocks through feature-flagged area adoption, periodic on-site check-ins, and admin-defined stewardship zones.

## Delivered

| Item | Location |
|------|----------|
| `adopt_areas` + `adopt_area_memberships` tables | Migrations |
| `AdoptAreaService` | Adopt, check-in, abandon, admin CRUD |
| `GET /api/v1/adopt-areas` | Available areas with capacity |
| `GET /api/v1/adopt-areas/mine` | Citizen stewardship list |
| `POST /api/v1/adopt-areas/{area}/adopt` | Adopt area |
| `POST /api/v1/adopt-area-memberships/{membership}/check-in` | Geo-validated check-in |
| `POST /api/v1/adopt-area-memberships/{membership}/abandon` | Leave stewardship |
| Admin adopt area APIs | `GET/POST/PATCH /api/v1/admin/adopt-areas` |
| Flutter hub screen | Profile entry when feature enabled |
| Tests | 6 Pest (171 API) · 35 Flutter |

## API example

```bash
GET /api/v1/adopt-areas
GET /api/v1/adopt-areas/mine
POST /api/v1/adopt-areas/{uuid}/adopt
POST /api/v1/adopt-area-memberships/{uuid}/check-in
  { "latitude": 37.7879, "longitude": -122.4074 }
```

## Explicitly not in Phase 38

- Map overlay of stewardship zones
- Civic coin rewards for check-ins
- Filament admin UI (API-only)
- Automated issue routing to stewards

## Next

**PHASE 39 — Civic Polls**
