# RBAC Architecture

## Principle

**Backend-enforced Role-Based Access Control.** UI hiding is convenience only.

## Seed roles

| Role | Intent |
|------|--------|
| Super Admin | Full platform control |
| Admin | Broad ops without break-glass secrets |
| Moderator | Content/media/comments queues |
| Government Admin | Org structure & gov configuration |
| Department Admin | Department queues & assignments |
| Officer | Assigned report handling |
| Support | User assistance within limits |
| Analytics Viewer | Read-only analytics |
| Custom roles | Composed from permissions |

Citizens are not “admin roles”; they have citizen abilities via policies (own report edit windows, etc.).

## Permission model

- `permissions` as `domain.action` keys (e.g. `reports.resolve`, `categories.manage`, `users.ban`, `flags.manage`, `audit.view`)
- Roles many-to-many permissions
- Policies/Gates check permissions on every mutating admin/API admin route
- Optional spatíe/laravel-permission style package — **selected lean:** `spatie/laravel-permission` for speed and maintainability

**Why Spatie:** Proven, well-tested, Filament-friendly.  
**Alternative:** Hand-rolled pivots — more code, same idea.

## Guards

| Client | Guard / auth |
|--------|----------------|
| Mobile citizen | Sanctum token |
| Admin web | Session (Filament) |
| Gov officers | Admin session with scoped permissions (or future gov portal) |

## Privilege rules

- No self-elevation without Super Admin
- Officer cannot access unassigned departments’ private notes
- Analytics Viewer cannot mutate
- Token/session revocation on ban
- All role/permission changes audited

## Testing

Unauthorized access · cross-user resource access · role boundary · privilege escalation attempts · ID enumeration on admin IDs
