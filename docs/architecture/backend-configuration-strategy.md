# Backend Configuration Strategy

## Principle

If an admin may reasonably change it later, **prefer backend configuration** over Flutter hardcoding.

Ask on every business feature: “What may the admin need to change later?”

## Configuration layers

| Layer | Examples | Stored in |
|-------|----------|-----------|
| Category rules | Icons, severities, media rules, lifetime, verification interval, nav impact, notify radius, dept mapping | `report_categories` + `category_rules` |
| Navigation policy | Corridor width, min confidence, weights, max detour/delay, alert distance/cooldown | `navigation_settings` / `app_settings` |
| Rewards | XP values, levels, badges, anti-farm limits | rewards tables |
| Feature flags | Module enablement | `feature_flags` |
| Content | FAQ, help, onboarding, legal URLs | `content_pages` |
| Notifications | Templates, announcement rules | templates tables |
| Platform | Rate limits, upload caps, OTP timings | `app_settings` + env for secrets |

## Mobile rules

- Fetch config at bootstrap and periodically
- Cache safely; survive offline with last-known good
- Render categories/rules dynamically
- Do not ship a release for XP text changes, new badge, verification timing, or category rename when schema supports it

## Secrets vs config

| In environment / secret manager | In DB (admin) |
|---------------------------------|---------------|
| API keys, DB passwords, storage credentials | XP amounts, category labels, thresholds |
| Signing keys | Feature flags |

Never commit production secrets.

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Typed settings | Migrations + settings service | Validation & defaults | Giant untyped JSON blob — brittle |
| Public subset | Explicit allowlist in ConfigDeliveryService | Don’t leak internal weights if undesired | Dump all settings to client |
