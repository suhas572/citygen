# Laravel Architecture Proposal

## Selected approach

Modular **domain-oriented Laravel** application under `backend/api`, exposed primarily as versioned REST API, with admin as a clearly separated Filament-based web UI (same codebase or sibling package — see Admin Architecture).

```
backend/api/
  app/
    Domain/ or Modules/   # preferred long-term grouping
      Auth/
      Users/
      Reports/
      Categories/
      Media/
      Verification/
      Confidence/
      Navigation/
      Rewards/
      Government/
      Notifications/
      Platform/           # flags, settings, audit, content
    Http/
      Controllers/Api/V1/
      Resources/
      Requests/
      Middleware/
    Jobs/
    Policies/
    Services/             # ReportConfidenceService, RouteHazardEvaluator, etc.
  database/migrations/
  routes/api.php
  tests/
```

Thin controllers → Form Requests → Policies → Domain services / actions → Eloquent models.

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Style | Action/Service classes + Policies | Avoid fat controllers; testable | Repository-everywhere — often noise in Laravel |
| API | REST `/api/v1` + API Resources | Mobile-friendly consistency | GraphQL |
| Auth API | Laravel Sanctum (token) | Mobile SPA-style tokens; revocation | Passport — heavier; JWT custom — more risk |
| Admin auth | Session + Filament auth | Separate guard from citizen tokens | Shared token UI — weaker separation |
| Jobs | ShouldQueue for media, push, confidence, badges | Don’t block HTTP | Sync only — poor UX at scale |
| Scheduler | Laravel schedule | Aging, expiry, leaderboards, cleanup | External cron scripts only |
| IDs | Internal bigint PK + public UUID | Secure referencing; efficient joins | UUID PK only — index cost |

## Core services (named early)

| Service | Responsibility |
|---------|----------------|
| `ReportConfidenceService` | Normalized confidence from age, reputation, verifications, evidence, official |
| `DuplicateReportDetector` | Nearby + category + time (AI later) |
| `RouteHazardEvaluator` | Hazards near/intersecting route geometry |
| `SaferRouteSelector` | Choose safer vs fastest under admin thresholds |
| `ReportAgingService` | Lifetime / revalidation / expiry |
| `RewardService` | XP grants with anti-farm checks |
| `BadgeEvaluator` | Async badge rules |
| `FeatureFlagService` | Global/regional flags |
| `ConfigDeliveryService` | Mobile bootstrap config payload |

## Conventions

- Soft deletes / archive where history matters
- Status and assignment **history tables** (append-only)
- No CSV relationship columns; limited JSON for true metadata only
- Spatial: MySQL geometry / spatial indexes for nearby (evaluate `POINT` + `SRID`; fallback haversine+bbox for early MVP if needed)
