# Information Architecture

## Citizen app IA

Primary navigation is intentionally minimal.

```
┌─────────────────────────────────────────┐
│              CITYGEN (MAP HOME)         │
│  Search · Filters · Locate · + Report   │
│         Contextual bottom sheets        │
├─────────────┬─────────────┬─────────────┤
│     MAP     │  ACTIVITY   │   PROFILE   │
└─────────────┴─────────────┴─────────────┘
```

| Primary | Contains |
|---------|----------|
| **Map** | See hazards, report, search destination, route preview, navigation |
| **Activity** | Notifications, my reports, verification requests, comments, achievements, resolution updates |
| **Profile** | Identity, trust label, level/XP, Your Impact, badges, leaderboard entry, settings |
| **+ Report** | Prominent action (not buried in a mega tab bar) |

Secondary features (challenges, coins, polls, SOS, adopt-a-street, help) live **inside** Profile, Activity, Settings, or contextual entry points — never as permanent map chrome.

---

## Map information layers (conceptual)

1. Base map + user location
2. Report/hazard markers (clustered)
3. Optional events layer
4. Search / destination pin
5. Route geometry (preview or active)
6. Transient alerts (hazard ahead, safer route)

---

## Content hierarchy on map interactions

```
Marker tap
  → Preview sheet (enough to leave)
      → Full report (on demand)
          → Comments / verify / media gallery
```

Do not force full report for every tap.

---

## Activity IA

```
Activity
├── All (default feed)
├── My Reports
├── Verification requests
├── Updates (status / resolution / official)
└── Achievements (badges, challenges) — secondary
```

---

## Profile IA

```
Profile
├── Avatar · Name · Trust label
├── Level · XP progress
├── Your Impact
├── Badges
├── Leaderboard (link / snippet)
├── Optional challenge card
├── Contribution history
└── Settings
    ├── Notifications preferences
    ├── Privacy
    ├── Account / auth
    ├── Help / FAQ / About / Legal
    └── Feature-gated: SOS, Adopt, Polls entry
```

---

## Admin IA (web)

Suggested primary nav (§83):

Dashboard · Reports · Map · Users · Government · Categories · Navigation · Community · Rewards · Challenges · Notifications · Moderation · Analytics · Content · Configuration · Roles & Permissions · Audit Logs · System

Citizen mobile and admin remain **clearly separated** applications.

---

## Government IA (admin-adjacent)

```
Government
├── Organizations
├── Municipalities
├── Departments
├── Jurisdictions (zones / wards)
├── Teams / Officers
├── Category → Department routing
└── Report queue / assignments (when workflow enabled)
```

Citizens do not see org charts — only simplified statuses.

---

## Domain map (product domains)

| Domain | Owns |
|--------|------|
| Identity | Users, auth, profiles, privacy |
| Reports | Categories, reports, media, comments, status history |
| Trust | Verification, confidence, reputation, anti-abuse |
| Navigation | Places, routes, hazard evaluation, safer selection, live warnings |
| Rewards | XP, levels, badges, leaderboards, coins, challenges |
| Government | Orgs, departments, assignments, official updates |
| Platform | Feature flags, config, notifications, content, audit, analytics |
