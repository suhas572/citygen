# Phase 34 — Departments + Officers + Jurisdictions

## Objective

Extend the government hierarchy with departments, jurisdictions, officer assignments, and category→department routing maps.

## Delivered

| Item | Location |
|------|----------|
| `departments` table | Under org/municipality |
| `jurisdictions` table | Wards/zones with optional center+radius |
| `department_jurisdiction` pivot | Department coverage areas |
| `gov_officers` table | User↔department assignments |
| `category_department_maps` table | Report category routing rules |
| `GovernmentStructureService` | CRUD + routing resolution |
| Admin API | Departments, jurisdictions, officers, category maps |
| Filament | Departments list under Government |
| `GovernmentStructureSeeder` | Roads/Sanitation/Water + pothole→roads |
| Tests | 5 Pest (152 API) · 31 Flutter |

## Routing example

```bash
GET /api/v1/admin/government/category-routing?category_slug=pothole&municipality_uuid=<uuid>
→ { "department": { "slug": "roads", ... } }
```

## Explicitly not in Phase 34

- Report assignment workflow (Phase 35)
- Officer mobile queue UI
- Polygon jurisdictions (center+radius only)

## Next

**PHASE 35 — GOVERNMENT REPORT WORKFLOW**
