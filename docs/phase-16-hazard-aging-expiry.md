# Phase 16 — Hazard Aging + Expiry

## Objective

Automatically expire reports past category lifetime and flag reports due for community revalidation via a scheduled aging service.

## Delivered

| Item | Location |
|------|----------|
| `ReportAgingService` | Expire past `expires_at`; flag past `verification_due_at` |
| `citygen:reports:age` command | Manual + scheduled aging run |
| Scheduler | Every 15 minutes via `routes/console.php` |
| Verification extension | `still_there` votes reset `verification_due_at` from category interval |
| Status history | System transitions recorded with null actor |
| Tests | 4 Pest (68 API passing) |

## Behavior

1. **Expiry** — Active reports with `expires_at <= now` → `expired` (skips resolved/already expired).
2. **Revalidation** — `reported` or `community_verified` reports with `verification_due_at <= now` → `needs_verification`, with `verification_due_at` advanced by category interval.
3. **Still-there reset** — Successful `still_there` verification pushes the next revalidation window forward.

## Command

```bash
php artisan citygen:reports:age
```

## Explicitly not in Phase 16

- Confidence score recalculation (Phase 17)
- Push notifications for revalidation (Phase 25)
- Admin UI for aging overrides (Phase 32)

## Next

**PHASE 17 — CONFIDENCE ENGINE**
