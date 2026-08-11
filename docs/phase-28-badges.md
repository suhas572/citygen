# Phase 28 — Badges

## Objective

Define earnable civic badges, award them automatically when citizens hit milestones, notify users on unlock, and show earned/locked badges on the profile screen.

## Delivered

| Item | Location |
|------|----------|
| `badges` table | Badge definitions with criteria |
| `user_badges` table | Earned badge awards |
| `BadgesSeeder` | Six default badges from prototype |
| `BadgeService` | Catalog, progress, auto-award |
| `BadgeProgressCalculator` | Criteria evaluation |
| `GET /api/v1/badges` | Catalog with earned status + progress |
| Civic hooks | Award after report create and verification |
| Badge notifications | In-app notification on unlock |
| Flutter profile | Badges wired to API with mock fallback |
| Tests | 5 Pest (120 API) · 31 Flutter |

## Default badges

| Slug | Criteria |
|------|----------|
| `first-report` | 1 report |
| `watchful-eye` | 10 verifications |
| `road-guardian` | 10 reports |
| `community-helper` | 25 confirmations received |
| `local-hero` | 5 resolved reports |
| `city-champion` | Level 5 |

## Explicitly not in Phase 28

- Leaderboard snapshots (Phase 29)
- Admin badge editor in Filament
- Badge share cards / social

## Next

**PHASE 29 — LEADERBOARD + YOUR IMPACT**
