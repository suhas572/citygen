# Phase 33 — Government Organization System

## Objective

Introduce configurable government organizations and municipalities so multi-city civic workflows can be set up without hardcoding a single-country model.

## Delivered

| Item | Location |
|------|----------|
| `gov_organizations` table | Top-level government orgs |
| `municipalities` table | Municipal units under an organization |
| `GovOrganizationService` | Create, update, archive with audit |
| Admin API | CRUD organizations + add municipalities |
| RBAC | `government.view` + `government.manage` permissions |
| Filament Government group | Organizations resource with archive action |
| `GovernmentOrganizationsSeeder` | Sample Bengaluru municipal org |
| Tests | 5 Pest (147 API) · 31 Flutter |

## API examples

```bash
POST /api/v1/admin/government/organizations
Authorization: Bearer <government-admin-token>
{
  "name": "Pune Municipal Corporation",
  "org_type": "municipal"
}

POST /api/v1/admin/government/organizations/{uuid}/municipalities
{
  "name": "Pune City",
  "city_name": "Pune",
  "state_name": "Maharashtra"
}
```

## Explicitly not in Phase 33

- Departments, officers, teams (Phase 34)
- Category→department routing maps (Phase 34)
- Report assignment workflow (Phase 35)
- Citizen-visible government statuses

## Next

**PHASE 34 — DEPARTMENTS + OFFICERS + JURISDICTIONS**
