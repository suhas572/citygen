# Queue & Scheduler Architecture

## Queues (Laravel)

Use Redis-backed queues (database driver acceptable early).

| Job type | Examples |
|----------|----------|
| Media | Thumbnail, transcode probe, moderation preprocess |
| Notifications | Push, email fan-out |
| Trust | Confidence recalculation |
| Rewards | Badge evaluation, challenge progress, leaderboard recompute |
| Intelligence | Heavy duplicate analysis (later AI) |
| Analytics | Event sink / aggregation |

**Rule:** HTTP request path stays fast; expensive work is async. Users see optimistic success where safe (e.g., report created; media processing follows).

## Scheduler

| Schedule | Task |
|----------|------|
| Frequent | Report aging ticks, revalidation eligibility |
| Hourly/daily | Expiry, cleanup stale OTPs/tokens, notification batching |
| Period boundaries | Leaderboard snapshots, challenge lifecycle |
| Daily | Analytics aggregates, storage orphan GC |

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Queue | Laravel queues + Redis | Native, Horizon-ready | RabbitMQ — extra ops early |
| Monitoring | Failed jobs table + Horizon later | Visibility | Ignoring failures — rejected |
| Idempotency | Job keys / unique constraints | Safe retries | Blind retries — duplicate XP risk |

## Anti-farm & rewards

XP and badge jobs must be idempotent and re-check eligibility server-side (distance, cooldown, reputation) before granting.
