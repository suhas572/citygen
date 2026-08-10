# Complete Screen Inventory

Screens for citizen Flutter app, admin web, and government (admin-hosted). Prototype (Phase 2) prioritizes journeys A–C plus Activity/Profile.

States noted where critical: loading, empty, error, offline, permission.

---

## A. Auth & onboarding

| ID | Screen | Purpose |
|----|--------|---------|
| A01 | Splash / bootstrap | Brand, config fetch, session restore |
| A02 | Welcome | SEE / REPORT / GO SAFER in seconds |
| A03 | Sign in | Email/password, social entry points |
| A04 | Sign up | Create account |
| A05 | Phone OTP request | Phone entry |
| A06 | Phone OTP verify | Code entry, resend limits |
| A07 | Forgot password | Reset flow |
| A08 | Permission primer | Location why + request (before map) |
| A09 | Terms / Privacy gate | Links; accept if required |

---

## B. Map (home)

| ID | Screen / state | Purpose |
|----|----------------|---------|
| B01 | Map — normal | Full-screen map + chrome |
| B02 | Map — loading tiles / reports | Non-blocking indicators |
| B03 | Map — GPS locating | Locating feedback |
| B04 | Map — location disabled | Enable location CTA |
| B05 | Map — permission denied | Settings deep-link |
| B06 | Map — offline | Cached + clear offline banner |
| B07 | Map — no reports nearby | Friendly empty |
| B08 | Map — dense markers | Clustering UX |
| B09 | Map layers / filters sheet | Category/status filters |
| B10 | Report preview sheet | Quick hazard understanding |
| B11 | Search mode | Destination search overlay |

---

## C. Reporting

| ID | Screen | Purpose |
|----|--------|---------|
| C01 | Report entry / pin adjust | Confirm location |
| C02 | Choose category | From backend config |
| C03 | Evidence + details | Media, optional description, severity |
| C04 | Duplicate suggestion | View existing / Confirm / Report anyway |
| C05 | Submitting | Progress / upload |
| C06 | Success | ✓ Reported · +XP · dismiss to map |
| C07 | Draft / retry | Interrupted upload recovery |

---

## D. Report detail & community

| ID | Screen | Purpose |
|----|--------|---------|
| D01 | Full report | Media, meta, status, trust, actions |
| D02 | Media gallery / player | Photo/video/audio |
| D03 | Verification confirm | Still there? YES / NO (+ rare extras) |
| D04 | Verification thanks | +XP toast pattern |
| D05 | Comments list | Optional thread |
| D06 | Comment compose | Short civic note |
| D07 | Official update view | Government public note |

---

## E. Destination & routing

| ID | Screen | Purpose |
|----|--------|---------|
| E01 | Destination search | Places, recents, later Home/Work |
| E02 | Search results | Select destination |
| E03 | Route preview — clean | Duration, distance, START |
| E04 | Route preview — hazards | Hazard summary on route |
| E05 | Safer route offer | Avoids N · +M min · Use / Keep |
| E06 | Route alternatives sheet | Compare candidates simply |

---

## F. Active navigation

| ID | Screen | Purpose |
|----|--------|---------|
| F01 | Navigation active | Map, route, next instruction, ETA |
| F02 | Hazard ahead alert | Non-spam warning |
| F03 | Safer reroute offer | During nav; user chooses |
| F04 | Navigation end / arrive | Exit cleanly |
| F05 | Navigation controls | Mute, exit, overview (minimal) |

---

## G. Activity

| ID | Screen | Purpose |
|----|--------|---------|
| G01 | Activity feed | Consolidated updates |
| G02 | My reports list | Filterable |
| G03 | Notification detail | Deep link target |
| G04 | Empty activity | Encouraging empty |

---

## H. Profile & rewards

| ID | Screen | Purpose |
|----|--------|---------|
| H01 | Profile home | Impact, level, trust |
| H02 | Badges list | Earned / locked (simple) |
| H03 | Badge unlocked modal | Dismissible; not during nav |
| H04 | Leaderboard | Week / Month / All · highlight you |
| H05 | Contribution history | Reports / verifications |
| H06 | Challenge card detail | Optional post-MVP / flagged |
| H07 | Civic coins ledger | Optional post-MVP / flagged |

---

## I. Settings & system

| ID | Screen | Purpose |
|----|--------|---------|
| I01 | Settings | Grouped preferences |
| I02 | Notification preferences | Granular |
| I03 | Privacy | Location / data boundaries |
| I04 | Help / FAQ | CMS-driven |
| I05 | About / Legal | Terms, privacy links |
| I06 | Account management | Email, delete request |
| I07 | Error / maintenance | Global blocking states |
| I08 | Force update | When API incompatible |

---

## J. Later modules (inventory reserved)

| ID | Screen area | Module |
|----|-------------|--------|
| J01 | SOS entry (distinct visual) | Emergency SOS |
| J02 | Adopt-a-Street hub | Adopt |
| J03 | Polls list / vote | Civic polls |

---

## K. Admin web (high level)

| ID | Area | Screens (examples) |
|----|------|--------------------|
| K01 | Auth | Admin login, 2FA later |
| K02 | Dashboard | KPIs, queues |
| K03 | Reports | List, detail, map, actions |
| K04 | Users | Search, profile, sanctions |
| K05 | Categories | CRUD, reorder, rules |
| K06 | Navigation config | Thresholds |
| K07 | Rewards | XP, levels, badges |
| K08 | Government | Orgs, depts, officers, routing |
| K09 | Moderation | Media/comments queues |
| K10 | Notifications | Templates, announcements |
| K11 | Content | Onboarding, FAQ, help |
| K12 | Roles & permissions | RBAC |
| K13 | Audit logs | Searchable trail |
| K14 | System | Flags, settings, health |
| K15 | Analytics | Trends (expand later) |

---

## Prototype priority (Phase 2)

Must feel production-polished with mocks:

B01, B10, C01–C06, D01, D03, E01–E05, F01–F03, G01, H01–H04
