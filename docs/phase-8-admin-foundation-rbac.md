# Phase 8 — Admin Foundation + RBAC

## Objective

Establish the admin web foundation with backend-enforced RBAC, session-based Filament access, audit logging, and seed roles for platform operations.

## Delivered

| Item | Location |
|------|----------|
| Spatie permissions | `spatie/laravel-permission` + migrations |
| Admin guard | `config/auth.php` (`admin` session guard) |
| Seed roles & permissions | `RolesAndPermissionsSeeder` |
| Super Admin bootstrap | `SuperAdminSeeder` + env vars |
| Audit logs | `audit_logs` table + `AuditLogService` |
| Filament admin panel | `/admin` via `AdminPanelProvider` |
| Users resource | Search, view, edit status, suspend/ban, role assignment |
| Roles resource | View/edit permissions, create custom roles |
| Audit log resource | Read-only admin audit trail |
| RBAC helpers | `AdminPermission`, `AdminRole`, `assignAdminRole()` |
| Privilege rules | Self-elevation blocked; Super Admin gate bypass |
| Tests | 12 new Pest tests (30 total passing) |
| Admin docs | `admin/README.md` |

## Configuration

```env
CITYGEN_SUPER_ADMIN_EMAIL=admin@citygen.local
CITYGEN_SUPER_ADMIN_PASSWORD=change-me
```

```bash
cd backend/api
php artisan migrate --seed
php artisan serve
# Open http://localhost:8000/admin
```

## Explicitly not in Phase 8

- Report/category CRUD (Phases 9–10)
- Feature flags UI (later admin phases)
- Government org panels (Phase 33+)
- 2FA (Phase 41 security hardening)
- Separate `admin/` Laravel app package (panel lives in `backend/api` for now; `admin/` documents access)

## Next

**PHASE 9 — BACKEND-CONFIGURABLE REPORT CATEGORIES**
