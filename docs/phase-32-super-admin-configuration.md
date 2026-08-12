# Phase 32 — Complete Super Admin Configuration

## Objective

Let super admins manage platform configuration and feature flags from the admin panel, and deliver a public `/config` payload for mobile clients.

## Delivered

| Item | Location |
|------|----------|
| `feature_flags` table | Global module toggles |
| `FeatureFlagService` | Cached flag map + enable/disable |
| `AppSettingsService` | Typed settings with cache |
| `ConfigDeliveryService` | Public config aggregation |
| `GET /api/v1/config` | Feature flags, navigation policy, rewards display, platform limits |
| Filament Configuration group | App Settings + Feature Flags resources |
| Seeders | Default flags + public settings |
| Audit on settings/flag changes | Via Filament edit actions |
| Tests | 5 Pest (142 API) · 31 Flutter |

## Default feature flags

Enabled: comments, verification, navigation, safer routing, XP, badges, leaderboard, coins, challenges.

Disabled (future modules): SOS, polls, adopt-a-street, government, AI.

## API example

```bash
GET /api/v1/config

{
  "data": {
    "version": "1",
    "feature_flags": { "comments": true, "navigation": true, ... },
    "navigation": { "corridor_width_meters": 80, ... },
    "rewards": { "xp_report_created": 10, ... },
    "platform": { "comment_max_length": 1000, ... }
  }
}
```

## Explicitly not in Phase 32

- Flutter config bootstrap wiring
- Region-scoped flags
- Percentage rollout
- Content pages CRUD

## Next

**PHASE 33 — GOVERNMENT ORGANIZATION SYSTEM**
