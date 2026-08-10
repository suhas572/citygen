# Phase 17 — Confidence Engine

## Objective

Compute and persist a normalized 0–100 confidence score for each report from evidence, verifications, status, and age; use it to filter low-trust hazards from map discovery.

## Delivered

| Item | Location |
|------|----------|
| `ReportConfidenceService` | Score from base, media, verifications, status, age decay |
| Config weights | `config/citygen.php` → `confidence.*` |
| Recalculation hooks | Report create, verification submit, aging transitions |
| Discovery filter | Nearby reports require `confidence >= discovery_min` |
| Tests | 4 Pest (72 API passing) |

## Scoring factors

- Base score for new reports
- Media evidence bonus
- `still_there` verifications (capped)
- `not_there` penalty
- `community_verified` status bonus
- Age decay toward category lifetime
- Zero for `expired` / `resolved`

## Configuration

```env
CITYGEN_CONFIDENCE_BASE=25
CITYGEN_CONFIDENCE_DISCOVERY_MIN=20
CITYGEN_CONFIDENCE_MEDIA_BONUS=15
CITYGEN_CONFIDENCE_VERIFICATION_BONUS=10
```

## Explicitly not in Phase 17

- Reporter reputation weighting (Phase 27)
- Official/government confidence boost (Phase 35)
- Citizen-visible confidence floats (intentionally hidden)
- Async confidence jobs (optional later)

## Next

**PHASE 18 — DUPLICATE DETECTION**
