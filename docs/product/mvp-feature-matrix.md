# MVP Feature Matrix

Priority order follows master specification §103. Features below are the **citizen core + foundational admin** required before major post-core modules.

Legend: **P** = must ship for MVP excellence · **F** = foundation/architecture only · **A** = admin-configurable

---

## 1. Map & discovery

| Feature | Priority | Notes |
|---------|----------|-------|
| Full-screen map as home | P | Default authenticated experience |
| Current location | P | Locating / denied / disabled states |
| Nearby / viewport report markers | P | Never load entire city |
| Marker clustering | P | Dense areas |
| Category / severity / status visual coding | P | Icons + non-color cues |
| Map layers / filters | P | Minimal chrome |
| Report preview bottom sheet | P | Tap marker → quick preview |
| Search destination entry | P | “Where are you going?” |
| Offline / slow-network map UX | P | Clear states, no endless spinner |
| Multi-city region awareness | F | Schema + config ready; one city OK for MVP |

---

## 2. Reporting

| Feature | Priority | Notes |
|---------|----------|-------|
| Prominent + Report action | P | ~10–20s simple report |
| Backend-configurable categories | P / A | No Flutter hardcode of category list |
| Adjustable map pin | P | GPS default |
| Photo evidence | P | Compression, progress, retry |
| Video evidence | P | Pipeline in MVP scope |
| Audio evidence | P | Pipeline in MVP scope |
| Optional short description | P | Not forced if photo explains |
| Severity when category requires | P / A | From category config |
| Auto capture location metadata | P | Lat/lng, accuracy, address when possible |
| Success: Reported + XP toast | P | Return to map |
| Duplicate soft warning | P | Distance + category + time |
| Report drafts / retry | P | Bad network |

---

## 3. Report details & community

| Feature | Priority | Notes |
|---------|----------|-------|
| Full report page | P | Media, status, verification, comments |
| Community verification (Still there? YES/NO) | P | Anti-farming server-side |
| Comments + soft delete + moderation hooks | P | Optional; not a social feed |
| Report aging / expiry | P / A | Category lifetimes |
| Revalidation prompts | P | Nearby users |
| Confidence engine (internal) | P | Citizen sees simple labels |
| Citizen status labels | P | Reported → Community Verified → … → Resolved |

---

## 4. Navigation & safer routing

| Feature | Priority | Notes |
|---------|----------|-------|
| Place search + recent destinations | P | |
| Route calculation + alternatives | P | Via NavigationProvider |
| Route hazard evaluation | P | Active hazards only |
| Safer route selector | P / A | Thresholds admin-configurable |
| Safer route offer UX | P | Avoids N · +M min |
| Active navigation UI | P | Minimal driving chrome |
| Live hazard warnings | P | Cooldown / dedupe |
| Live safer reroute offer | P | User choice; never force |

---

## 5. Profile, activity, notifications

| Feature | Priority | Notes |
|---------|----------|-------|
| Profile: level, XP, reputation label | P | Simple |
| Your Impact | P | Reports, verifications, resolved, helped |
| Badges (small set) | P / A | Celebration dismissible |
| Leaderboard (week / month / all) | P / A | Optional module via flag |
| Activity hub | P | Notifications, my reports, updates |
| Push + in-app notifications | P | Granular preferences |
| Auth: email/password | P | Phase 5 |
| Auth: phone OTP | P | Phase 5 |
| Auth: Google / Apple | P | Phase 5 (Apple where applicable) |

---

## 6. Admin foundation (MVP)

| Feature | Priority | Notes |
|---------|----------|-------|
| Super Admin auth | P | Separate from citizen |
| RBAC + audit log | P | Backend-enforced |
| Category CRUD / config | P / A | Severity, media, aging, nav impact |
| Report moderation tools | P | View, resolve, duplicate, assign later |
| User search / suspend / ban | P | Permission-bounded |
| Feature flags | P / A | Module enablement |
| Navigation policy config | P / A | Distances, thresholds, cooldowns |
| XP / levels / badges config | P / A | Values not hardcoded in app |
| Hazard rule config | P / A | Lifetime, verification interval |

---

## Explicitly out of MVP (see post-MVP)

Civic Coins depth, Weekly Challenges depth, full government org workflow, public transparency dashboards, SOS, Adopt-a-Street, Civic Polls, AI enhancements, advanced analytics.

Architecture may **prepare** tables/flags for these without delaying core quality.
