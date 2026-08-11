# Phase 29 — Leaderboard + Your Impact

## Objective

Expose XP-based leaderboards for week, month, and all-time periods, and surface the citizen's weekly rank on the profile impact summary.

## Delivered

| Item | Location |
|------|----------|
| `LeaderboardService` | XP aggregation and ranking by period |
| `GET /api/v1/leaderboards` | `?period=week\|month\|all` |
| Weekly rank on impact | `leaderboard_rank` in `GET /me/impact` |
| Flutter leaderboard screen | Tabbed week / month / all-time with API wiring |
| Profile link | Shows `#N this week` when ranked |
| Tests | 5 Pest (125 API) · 31 Flutter |

## API example

```bash
GET /api/v1/leaderboards?period=week
```

Response:

```json
{
  "data": {
    "period": "week",
    "entries": [
      {
        "rank": 1,
        "display_name": "Alice",
        "xp": 40,
        "is_current_user": false
      }
    ],
    "current_user_rank": 3
  }
}
```

## Explicitly not in Phase 29

- Scheduled leaderboard snapshot jobs
- Civic coins (Phase 30)
- Admin leaderboard period configuration UI

## Next

**PHASE 30 — WEEKLY CHALLENGES + CIVIC COINS**
