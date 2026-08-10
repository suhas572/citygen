# API Resource Map

Base: **`/api/v1/`**

Consistent: validation · API Resources · policies · pagination · rate limits · error envelope · request IDs.

Admin/government endpoints use separate prefixes and guards, e.g. `/api/v1/admin/...` and/or session-authenticated Filament actions calling same domain services.

---

## Error envelope (conceptual)

```json
{
  "message": "Human readable",
  "code": "machine_code",
  "errors": { "field": ["…"] },
  "request_id": "…"
}
```

---

## Citizen / mobile resources

| Method | Path | Purpose |
|--------|------|---------|
| POST | `/auth/register` | Email register |
| POST | `/auth/login` | Login |
| POST | `/auth/logout` | Revoke token |
| POST | `/auth/otp/request` | Phone OTP |
| POST | `/auth/otp/verify` | Verify OTP |
| POST | `/auth/social/{provider}` | Google/Apple |
| GET | `/me` | Current profile |
| PATCH | `/me` | Update profile |
| GET | `/me/impact` | Your Impact stats |
| GET | `/config` | App config, flags, categories summary, nav thresholds |
| GET | `/categories` | Enabled categories + rules for client |
| GET | `/reports/nearby` | Nearby/viewport reports |
| GET | `/reports/{uuid}` | Report detail |
| POST | `/reports` | Create report |
| POST | `/reports/{uuid}/media` | Attach media (or signed upload flow) |
| POST | `/reports/{uuid}/verifications` | Still there? |
| GET/POST | `/reports/{uuid}/comments` | List/create comments |
| PATCH/DELETE | `/comments/{uuid}` | Edit/soft-delete own |
| GET | `/reports/mine` | My reports |
| POST | `/navigation/places/search` | Place search (proxy/abstraction) |
| POST | `/navigation/geocode` | Geocode / reverse |
| POST | `/navigation/routes` | Route calc + server hazard evaluation package |
| POST | `/navigation/routes/evaluate` | Evaluate geometries vs hazards |
| GET | `/notifications` | List |
| POST | `/notifications/read` | Mark read |
| GET/PATCH | `/notification-preferences` | Granular prefs |
| GET | `/badges` | Badge catalog + earned |
| GET | `/leaderboards` | Period boards |
| GET | `/activity` | Activity feed |
| POST | `/devices/push-tokens` | Register device |
| GET | `/challenges/active` | Flagged module |
| GET | `/coins/balance` | Flagged module |

Government citizen-facing bits appear as fields on report resources (status, official updates), not org trees.

---

## Admin API (illustrative)

| Area | Examples |
|------|----------|
| Users | search, sanction, restore |
| Reports | moderate, resolve, merge, reassign |
| Categories | CRUD, reorder, archive |
| Settings / flags | CRUD |
| Rewards | XP, levels, badges |
| Government | orgs, depts, officers, maps |
| Audit | search |
| Announcements | create/send |
| Content | pages CRUD |

All admin mutations: permission check + audit.

---

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Versioning | `/api/v1` | Mobile release lag | Unversioned — painful breaking changes |
| Route evaluation | Server participates | Trustworthy hazard set + thresholds | Client-only — spoofable / inconsistent |
| Place/route provider | Backend or mobile SDK via NavigationProvider | Licensing & key protection choices documented in nav docs | Single vendor lock-in |
