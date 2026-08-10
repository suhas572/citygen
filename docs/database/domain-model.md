# MySQL Domain Model

Authoritative store: **MySQL**. UUIDs for public IDs; bigint PKs internally. Soft delete / archive where historical references exist. Spatial points for reports; evaluate spatial indexes for nearby queries.

---

## Core identity & platform

| Entity | Purpose |
|--------|---------|
| `users` | Citizen accounts; public uuid; profile fields; status |
| `user_profiles` | Display name, avatar, bio-light, home city ref |
| `auth_providers` | email, phone, google, apple linkages |
| `personal_access_tokens` | Sanctum tokens (revocation) |
| `otp_challenges` | Phone OTP with expiry & attempt limits |
| `roles` / `permissions` / pivots | RBAC |
| `admin_users` or unified users + admin guard | Prefer single `users` with role capabilities; separate admin session guard |
| `audit_logs` | Actor, action, entity, before/after, context |
| `feature_flags` | Key, scope (global/region), enabled |
| `app_settings` | Typed key/value business config |
| `content_pages` | Help, FAQ, onboarding, legal links |
| `media_files` | Generic stored object metadata (optional shared) |

---

## Geography (multi-city ready)

| Entity | Purpose |
|--------|---------|
| `countries` / `states` / `cities` | Hierarchy |
| `municipalities` | Local gov unit |
| `zones` / `wards` | Sub-areas |
| `jurisdictions` | Polymorphic or typed area polygons/refs for routing & polls later |

---

## Reporting

| Entity | Purpose |
|--------|---------|
| `report_categories` | Configurable; icon, sort, enabled, archived_at |
| `report_subcategories` | Optional under category |
| `category_severity_options` | Allowed severities + default |
| `category_rules` | Media rules, lifetime, verification interval, nav impact, notify radius, dept map |
| `reports` | Core hazard/civic report |
| `report_media` | Photo/video/audio metadata + processing/moderation state |
| `report_status_histories` | Append-only status transitions |
| `report_comments` | Comments/replies; soft delete; official flag |
| `report_verifications` | Still there / resolved / incorrect / duplicate / cannot verify |
| `report_duplicates` | Links candidate/merged duplicates |
| `report_views` or counters | For “people helped” style metrics (privacy-aware aggregation) |

### `reports` field groups (conceptual)

- Identity: id, uuid, reporter_id, source
- Classification: category_id, subcategory_id, title, description, severity
- Location: lat, lng, point, accuracy, address components, city/area FKs
- Lifecycle: status, visibility, confidence, navigation_impact
- Timing: verification_due_at, expires_at, resolved_at, timestamps, soft deletes
- Resolution: resolution notes/proof refs
- Metadata: JSON only for non-relational extras

**Indexes:** uuid unique · status+created · category · spatial/bbox · reporter · expires_at · city_id+status

---

## Trust & rewards

| Entity | Purpose |
|--------|---------|
| `user_reputations` | Score + public tier label |
| `xp_ledger` | Append-only XP transactions |
| `levels` | Admin-defined thresholds/names |
| `badges` / `user_badges` | Definitions + awards |
| `leaderboard_snapshots` | Period aggregates |
| `challenges` / `user_challenge_progress` | Weekly challenges |
| `civic_coin_accounts` / `civic_coin_ledger` | Secondary coins |

---

## Navigation (server-assisted)

| Entity | Purpose |
|--------|---------|
| `navigation_settings` | Thresholds & policies (or app_settings keys) |
| `saved_places` | Home/Work/recents (user private) |
| `route_sessions` (optional) | Ephemeral/analytics — **not** public movement history by default |

Exact verifier coordinates and raw navigation traces are **not** publicly exposed.

---

## Government

| Entity | Purpose |
|--------|---------|
| `gov_organizations` | Top org |
| `departments` | Under org/municipality |
| `gov_teams` / `officers` | People assignments |
| `category_department_maps` | Routing rules |
| `report_assignments` | Current + history fields or separate history table |
| `report_assignment_histories` | Accountability |
| `official_updates` | Public updates on reports |

---

## Notifications & analytics

| Entity | Purpose |
|--------|---------|
| `notification_templates` | Configurable copy |
| `notifications` | In-app |
| `device_push_tokens` | FCM/APNs |
| `notification_preferences` | Granular user prefs |
| `analytics_events` | Privacy-aware event stream (or external sink) |

---

## Later reserved

SOS configs · adopt-a-street areas · polls/votes — tables introduced when modules activate; feature-flagged.

---

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Spatial | MySQL POINT + spatial index (or bbox+haversine v1) | Single DB ops simplicity | PostGIS — stronger GIS, extra infra |
| History | Append-only status/assignment tables | Accountability | Overwrite columns only — rejected |
| Config | Normalized category_rules + settings | Admin flexibility | Hardcode — rejected |
| Media binaries | Object storage, not MySQL BLOBs | Scale & cost | DB blobs — rejected |
