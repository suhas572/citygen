# Flutter Architecture Proposal

## Selected approach

**Feature-oriented Flutter architecture** with clear layers — not over-engineered Clean Architecture theater.

```
apps/mobile/
  lib/
    app/                 # bootstrap, router, DI, theme
    core/                # network, storage, errors, widgets, design tokens
    features/
      auth/
      map/
      report/
      navigation/
      activity/
      profile/
      rewards/
      settings/
    shared/              # cross-feature models/widgets sparingly
```

Each feature typically:

```
features/<name>/
  data/          # DTOs, API sources, repositories, mock repos
  domain/        # entities, repository contracts, use-cases (thin)
  presentation/  # screens, widgets, controllers/notifiers
```

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Structure | Feature-first | Scales with phases; matches product domains | Layer-first only — becomes tangled |
| State | Riverpod | Testable, flexible, good for map+async | BLoC — more boilerplate; Provider — weaker tooling |
| Navigation | GoRouter | Deep links for notifications/activity | auto_route — fine, more codegen |
| Networking | Dio + interceptors | Auth, request IDs, errors | http only — less middleware |
| Maps | Provider-agnostic map facade | Swap tiles/SDK without rewriting features | Hard-bind one SDK early — lock-in |
| Design | Semantic tokens → components | Intentional UI, not default Material soup | Ad-hoc ThemeData — inconsistent |
| Prototype | Mock repositories behind same interfaces | Phase 2 journeys without backend | Fake UI only — harder to swap to API |

## Principles

1. Business rules that admins change live on backend; app renders config.
2. No giant screens — compose feature widgets + shared design components.
3. Map feature owns map states; report/navigation sheet into map via clear contracts.
4. Offline: drafts + retry queues at repository edge.
5. Accessibility: semantics, large targets, contrast, non-color hazard cues.

## Testing (Flutter)

Unit (services/selectors) · Widget (components/flows) · Repository (mock/API) · Golden optional later · Critical navigation evaluator tests (can live pure Dart shared with logic mirrors).
