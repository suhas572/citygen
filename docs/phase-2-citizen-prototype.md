# Phase 2 — High-Fidelity Citizen Prototype

## Objective

Ship a polished Flutter prototype with **mock repositories** for:

- SEE (map, markers, preview, detail, verify)
- REPORT (category → evidence → duplicate hint → success + XP)
- GO SAFER (search → routes → safer offer → navigation + hazard warning)
- Activity + Profile (impact, XP, badges, leaderboard)

No production backend dependency.

## Key paths

| Area | Location |
|------|----------|
| App shell / router | `apps/mobile/lib/app/` |
| Mock world | `apps/mobile/lib/shared/mock/` |
| Map | `apps/mobile/lib/features/map/` |
| Report | `apps/mobile/lib/features/report/` |
| Navigation | `apps/mobile/lib/features/navigation/` |
| Activity / Profile | `apps/mobile/lib/features/activity/`, `profile/` |

## Run

```bash
cd apps/mobile
flutter run
```

## Notes

- Map is a stylized **mock canvas** (real map SDK in later phases).
- Categories come from mock “backend config” (`MockCity.categories`), not hardcoded UI catalogs.
- Design gallery remains at Profile → palette icon / `/design-gallery`.
