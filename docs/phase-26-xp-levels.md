# Phase 26 — XP + Levels

## Objective

Track citizen experience points in an append-only ledger, resolve levels from admin-defined thresholds, award XP for civic actions, and surface real progress on the profile impact endpoint.

## Delivered

| Item | Location |
|------|----------|
| `levels` table | Admin-defined level thresholds and names |
| `xp_ledger` table | Append-only XP transactions with idempotency |
| `LevelsSeeder` | Observer → Legend default ladder |
| `XpService` | Award, total, level summary, daily cap |
| `LevelService` | Resolve current level from total XP |
| XP hooks | Report create, verification, comment |
| `GET /api/v1/me/impact` | Real counts + level/XP from ledger |
| `meta.xp_awarded` | Returned on report, verification, comment APIs |
| Flutter | Dynamic +XP from API in report flow and verification |
| Tests | 5 Pest (111 API) · 31 Flutter |

## Default levels

| Level | Name | Min XP |
|------:|------|-------:|
| 1 | Observer | 0 |
| 2 | Helper | 100 |
| 3 | Contributor | 300 |
| 4 | Guardian | 700 |
| 5 | Champion | 1500 |
| 6 | Legend | 3000 |

## XP values (configurable)

| Action | Default XP |
|--------|------------|
| Report created | 10 |
| Verification submitted | 5 |
| Comment created | 2 |
| Daily cap | 200 |

## Explicitly not in Phase 26

- Reputation tiers (Phase 27)
- Badges (Phase 28)
- Leaderboard snapshots (Phase 29)
- Admin Filament UI for level editing

## Next

**PHASE 27 — REPUTATION**
