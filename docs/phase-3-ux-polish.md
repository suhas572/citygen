# Phase 3 — UX Review & Polish

## Objective

Simplify the Phase 2 prototype for first-time comprehension, lower tap counts, and stronger accessibility — without adding backend scope.

## Changes

| Area | Polish |
|------|--------|
| First-time UX | Welcome sheet: SEE · REPORT · GO SAFER |
| SEE / preview | Spec-aligned preview: category headline, Yes/No verify, View details |
| Map chrome | Search-only top bar; locate moved to floating control; dev filters removed |
| Map states | Actionable banners (Enable, Retry); refresh on empty |
| REPORT | Category grid; default severity hidden; auto-return to map after success |
| Navigation | Report FAB only on Map tab |
| Accessibility | Marker semantics, live regions for XP/success, reduced-motion durations |

## Run / test

```bash
cd apps/mobile && flutter analyze && flutter test
```

## Not in Phase 3

Backend, real map SDK, auth — deferred to later phases.

## Next

**PHASE 4 — BACKEND FOUNDATION**
