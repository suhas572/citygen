# Phase 13 — Report Details

## Objective

Deliver a full report detail experience backed by the API, including citizen-friendly status labels, reporter info, and authenticated photo evidence.

## Delivered

| Item | Location |
|------|----------|
| `GET /api/v1/reports/{uuid}` | Authenticated report detail with category, reporter, media |
| `ReportResource` | `citizen_status_label`, reporter display name, ready media URLs |
| Public media streaming | Citizens can view ready media on public reports |
| Flutter `ReportDetail` model | Parses detail payload + media |
| `ReportDetailController` | API fetch with mock fallback offline |
| `AuthNetworkImage` | Bearer-authenticated evidence images |
| Report detail screen | Loading/error states, status badge, photo evidence |
| Preview sheet | Shows API photo thumbnail when available |
| Tests | 4 Pest + 1 Flutter parsing test (53 API / 27 Flutter passing) |

## API example

```bash
GET /api/v1/reports/{uuid}
Authorization: Bearer <token>
```

## Explicitly not in Phase 13

- Comments API (Phase 14)
- Server-side community verification (Phase 15)
- Confidence engine labels beyond status mapping (Phase 17)
- Video/audio evidence playback UI

## Next

**PHASE 15 — COMMUNITY VERIFICATION**
