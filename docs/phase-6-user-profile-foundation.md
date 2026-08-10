# Phase 6 — User Profile Foundation

## Objective

Establish citizen profile storage and APIs, then connect the Flutter Profile tab to real backend data with basic editing.

## Delivered

| Item | Location |
|------|----------|
| `user_profiles` table | display name, avatar URL, bio, home city |
| `GET /api/v1/me` | Account + nested profile payload |
| `PATCH /api/v1/me` | Update name and profile fields |
| `GET /api/v1/me/impact` | Impact/level scaffold (zeros until rewards modules) |
| Profile service | `ProfileService` auto-creates profiles |
| Flutter profile repo | Fetches `/me` + `/me/impact` |
| Edit profile screen | Display name, account name, bio, home city |
| Profile tab | API-driven identity + impact; badges/leaderboard still mock |

## Explicitly not in Phase 6

- Avatar upload pipeline (Phase 11 media)
- Real XP, badges, leaderboard backend (Phases 26–29)
- Settings / notification preferences (Phase 25)
- City hierarchy FK (geography tables later)

## Next

**PHASE 7 — MAP + LOCATION FOUNDATION**
