# Phase 39 — Civic Polls

## Objective

Deliver feature-flagged civic polls so citizens can vote on neighborhood questions, with one vote per user and results visible after voting or when a poll closes.

## Delivered

| Item | Location |
|------|----------|
| `polls`, `poll_options`, `poll_votes` tables | Migrations |
| `PollService` | List, vote, admin CRUD, close |
| `GET /api/v1/polls/active` | Open polls for citizens |
| `GET /api/v1/polls/{poll}` | Poll detail with user vote state |
| `POST /api/v1/polls/{poll}/vote` | Cast vote (one per user) |
| Admin poll APIs | Create, update, add options, close |
| Flutter polls screen | Profile entry when `polls` flag enabled |
| Tests | 6 Pest (177 API) · 37 Flutter |

## API example

```bash
GET /api/v1/polls/active
POST /api/v1/polls/{uuid}/vote
  { "option_uuid": "<option-uuid>" }

POST /api/v1/admin/polls
  {
    "title": "Park hours survey",
    "status": "active",
    "options": ["8 PM", "10 PM"]
  }
```

## Explicitly not in Phase 39

- Jurisdiction polygon gating (municipality_id stored but not enforced)
- Ranked-choice or multi-select voting
- Filament poll builder UI
- Push notifications for new polls

## Next

**PHASE 40 — AI Enhancements**
