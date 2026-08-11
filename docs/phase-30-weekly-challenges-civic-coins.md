# Phase 30 — Weekly Challenges + Civic Coins

## Objective

Run weekly civic challenges with progress tracking, award civic coins on completion, and surface challenges plus coin balance on the profile screen.

## Delivered

| Item | Location |
|------|----------|
| `challenges` table | Weekly challenge definitions |
| `user_challenge_progress` table | Per-user progress and completion |
| `civic_coin_accounts` + `civic_coin_ledger` | Coin balance with append-only ledger |
| `ChallengeService` | Active challenges, progress, completion rewards |
| `CivicCoinService` | Balance and idempotent credits |
| `GET /api/v1/challenges/active` | Active challenges with progress |
| `GET /api/v1/coins/balance` | Civic coin balance |
| Civic hooks | Report create and verification update challenge progress |
| Challenge notifications | In-app notification on completion |
| Flutter profile | Weekly challenge cards + coin chip |
| Tests | 5 Pest (130 API) · 31 Flutter |

## Default weekly challenges

| Slug | Goal | Reward |
|------|------|-------:|
| `weekly-reporter` | 3 reports | 15 coins |
| `weekly-verifier` | 5 verifications | 20 coins |

## Explicitly not in Phase 30

- Coin redemption / marketplace
- Admin challenge editor
- Scheduled challenge rollover jobs

## Next

**PHASE 31 — MODERATION SYSTEM**
