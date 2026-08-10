# Feature Flag Strategy

## Principle

Major modules are flaggable. Flags are **backend-authoritative**; mobile fetches via `/config` and caches with safe TTL + forced refresh on version bump.

## Initial flags

Comments · Verification · Navigation · Safer Routing · XP · Badges · Leaderboard · Coins · Challenges · SOS · Polls · Adopt-a-Street · Government workflow · AI

## Scoping

| Scope | Use |
|-------|-----|
| Global | Kill switch |
| Region/city | Gradual rollout / local policy |
| Role (admin-only) | Preview features internally |

## Delivery

```
GET /config
  → feature_flags
  → categories (enabled)
  → navigation_policies (public subset)
  → reward display config (public subset)
  → content version
```

Client behavior: if flag off, hide entry points and reject related API with clear code.

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Storage | `feature_flags` table (+ cache) | Admin editable, auditable | Compile-time Flutter flags — needs release |
| Evaluation | Server on write paths too | Prevents client bypass | Client-only checks — insecure |

## Admin

Toggle flags with audit. Optional percentage rollout later — not required Phase 0.
