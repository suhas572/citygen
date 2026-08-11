# Phase 27 — Reputation

## Objective

Compute and persist citizen reputation scores with public trust labels, recalculate after civic actions, and apply reporter reputation as a confidence bonus on reports.

## Delivered

| Item | Location |
|------|----------|
| `user_reputations` table | Score, tier, trust label per user |
| `ReputationService` | Score calculation, tier resolution, recalculation |
| `ReputationTier` enum | New citizen → Highly trusted |
| Configurable weights | Reports, verifications, resolved, community verified |
| Civic action hooks | Recalculate on report create and verification |
| Confidence integration | Reporter reputation bonus on `ReportConfidenceService` |
| `GET /api/v1/me/impact` | Real `trust_label` + `reputation` object |
| Flutter | `CitizenReputation` parsed on profile impact |
| Tests | 4 Pest (115 API) · 31 Flutter |

## Trust tiers

| Score | Label |
|------:|-------|
| 0–24 | New citizen |
| 25–49 | Reliable |
| 50–74 | Trusted |
| 75–100 | Highly trusted |

## Score weights (defaults)

| Signal | Points |
|--------|-------:|
| Report created | 3 |
| Verification submitted | 2 |
| Helpful verification | 1 |
| Community verified report | 5 |
| Resolved report | 8 |

## Explicitly not in Phase 27

- Badges (Phase 28)
- Leaderboards (Phase 29)
- Admin reputation tuning UI
- Anti-abuse velocity penalties

## Next

**PHASE 28 — BADGES**
