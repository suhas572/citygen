# CityGen Admin

The CityGen admin surface is a **Filament panel** served from the Laravel API at `/admin`.

## Architecture

- **Citizen API:** Sanctum bearer tokens on `/api/v1/*`
- **Admin panel:** Session auth on the `admin` guard at `/admin`
- **Users:** Single `users` table; admin capabilities come from Spatie roles/permissions (`guard_name = admin`)
- **Audit:** Sensitive admin mutations write to `audit_logs`

Phase 8 implements the foundation only. Category CRUD, report moderation, and full configuration screens arrive in later phases.

## Local access

```bash
cd backend/api
cp .env.example .env   # if needed
php artisan migrate --seed
php artisan serve
```

Open `http://localhost:8000/admin` and sign in with the seeded Super Admin:

- Email: value of `CITYGEN_SUPER_ADMIN_EMAIL` (default `admin@citygen.local`)
- Password: value of `CITYGEN_SUPER_ADMIN_PASSWORD` (default `change-me`)

## Seeded roles

| Role | Intent |
|------|--------|
| super-admin | Full platform control |
| admin | Broad operations |
| moderator | Content queues |
| government-admin | Government configuration |
| department-admin | Department queues |
| officer | Assigned report handling |
| support | User assistance |
| analytics-viewer | Read-only analytics |

Permissions use `domain.action` keys (e.g. `users.ban`, `audit.view`). See `app/Support/Rbac/AdminPermission.php`.

## Security notes

- `canAccessPanel()` requires `admin.access` permission and an active account status
- Super Admin bypasses permission checks via `Gate::before`
- Role self-elevation is blocked unless you are Super Admin
- User suspend/ban revokes Sanctum tokens immediately
