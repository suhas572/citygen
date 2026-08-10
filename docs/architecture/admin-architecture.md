# Admin Architecture

## Selected approach

**Separate responsive admin web application** built with **Filament (Laravel)** against the same Laravel domain/backend.

Citizen mobile never embeds admin UI. Admin never relies on “hide the button” for security.

```
admin/                     # Filament app root OR documented path inside backend
  (Filament panels)
    Super Admin panel
    Government panel (optional subset)
    Moderator panel (optional)
backend/api                # Shared domain services, models, policies
```

**Repository note:** Prefer `admin/` as the Filament application entry (or thin app) that reuses `backend/api` via Composer path/monorepo autoload. Exact packaging finalized in Phase 8; boundary remains: **admin surface ≠ citizen API client**.

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Admin stack | Filament 3/4 on Laravel | Fast CRUD, policies, tables, forms; matches Laravel | Nova (paid); custom React admin — slower early |
| Separation | Distinct app/panel + guard | Clear security & UX separation | Admin routes inside mobile API only — messy |
| Auth | Session-based admin users | CSRF + session hardening | Long-lived personal tokens in browser — weaker |

## Capabilities (Super Admin)

Users · roles · reports · media · categories · verification/aging rules · navigation policies · XP/levels/badges/reputation/leaderboards/coins/challenges · notifications · announcements · government orgs · feature flags · content · moderation · analytics · audit · system settings · integrations.

## UX navigation

Dashboard · Reports · Map · Users · Government · Categories · Navigation · Community · Rewards · Challenges · Notifications · Moderation · Analytics · Content · Configuration · Roles & Permissions · Audit Logs · System

Server-side pagination and strong filtering are mandatory for reports/users.

## Safe mutation rules

- Soft delete / archive / deactivate for referential data
- Audit every sensitive action
- Confirm high-impact config changes
- Category archive must preserve historical report FKs
