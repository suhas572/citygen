# Phase 36 — Public Transparency

## Objective

Publish aggregate civic metrics without exposing citizen PII, giving the public and analytics viewers insight into report volume and resolution performance.

## Delivered

| Item | Location |
|------|----------|
| `TransparencyService` | Aggregates open/resolved counts, category & department breakdowns |
| `GET /api/v1/transparency/summary` | Public endpoint (optional municipality filter) |
| `GET /api/v1/admin/transparency/dashboard` | Analytics viewer dashboard with department stats |
| Resolution metrics | Average hours to resolve, resolved in last 30 days |
| Tests | 3 Pest (159 API) · 31 Flutter |

## API example

```bash
GET /api/v1/transparency/summary
GET /api/v1/transparency/summary?municipality_uuid=<uuid>

{
  "data": {
    "reports": { "total": 120, "open": 45, "resolved": 60, "expired": 5 },
    "by_category": [{ "slug": "pothole", "open": 8, "resolved": 22 }],
    "resolution": { "average_hours": 36.5, "resolved_last_30_days": 18 }
  }
}
```

## Explicitly not in Phase 36

- Flutter transparency screen
- Geographic heatmaps
- Published transparency rules engine
- Real-time streaming metrics

## Next

**PHASE 37 — SOS**
