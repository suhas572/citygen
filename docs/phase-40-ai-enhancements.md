# Phase 40 — AI Enhancements

## Objective

Add quiet, feature-flagged AI assist for category suggestion, duplicate risk scoring, and moderation hints — without putting AI chrome on the map home.

## Delivered

| Item | Location |
|------|----------|
| `AiAssistService` | Keyword category suggest, duplicate risk, moderation hints |
| `POST /api/v1/ai/category-suggestion` | Suggest category from description |
| `POST /api/v1/ai/duplicate-analysis` | Duplicate candidates + `ai_risk_score` |
| `POST /api/v1/admin/ai/moderation-hint` | Moderator assist (REPORTS_MODERATE) |
| Enhanced `POST /api/v1/reports/duplicate-check` | Adds `ai_duplicate_risk` when `ai` flag on |
| Flutter duplicate panel | Shows high AI similarity when present |
| Config | `citygen.ai.category_keywords`, moderation terms |
| Tests | 4 Pest (181 API) · 38 Flutter |

## API example

```bash
POST /api/v1/ai/category-suggestion
  { "description": "Large pothole in the road" }

POST /api/v1/reports/duplicate-check
  { "category_slug": "pothole", "latitude": 37.77, "longitude": -122.42,
    "description": "same hole near corner" }
  → includes ai_duplicate_risk when ai enabled
```

## Explicitly not in Phase 40

- External LLM / vision model integration
- Map or home-screen AI widgets
- Auto-submit or auto-moderate without human action
- Filament AI admin UI

## Next

**PHASE 41 — Security Hardening**
