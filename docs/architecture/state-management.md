# State Management Recommendation

## Selected: Riverpod

**What:** Riverpod (Notifier / AsyncNotifier patterns) for Flutter app state.

**Why:**

- Explicit dependencies and testability without `BuildContext` for reads
- Fits map (high-frequency location/camera) + report submission + navigation session
- Scales from Phase 2 mocks to production repositories via overrides
- Less boilerplate than BLoC for many features; stronger than raw Provider

**Alternatives considered:**

| Option | Why not primary |
|--------|-----------------|
| BLoC/Cubit | Excellent, but more ceremony for map-heavy UI |
| Provider | Simpler but weaker compile-time safety & testing story |
| GetX | Fast but conflicts with “intentional architecture” maintainability |
| MobX | Less common in Flutter civic apps |

## Usage guidelines

| State type | Pattern |
|------------|---------|
| Session / auth | App-wide provider |
| Bootstrap config / flags / categories | Cached async provider with TTL refresh |
| Map camera / selected marker | Feature-local notifier |
| Report draft | Feature notifier + local persistence |
| Active navigation | Dedicated session notifier (lifecycle-aware) |
| Profile / impact | Async fetch + invalidate on reward events |

Avoid global “god” notifiers. Prefer feature providers composing repositories.

Server remains source of truth for rewards, verification outcomes, and report status.
