# Phase 14 — Comments

## Objective

Enable citizens to read and post useful comments on reports, with edit/delete for their own comments and soft-delete support on the backend.

## Delivered

| Item | Location |
|------|----------|
| `report_comments` table | Soft deletes, official flag, parent_id scaffold |
| `GET /api/v1/reports/{uuid}/comments` | List top-level comments |
| `POST /api/v1/reports/{uuid}/comments` | Create comment |
| `PATCH /api/v1/comments/{uuid}` | Edit own comment |
| `DELETE /api/v1/comments/{uuid}` | Soft-delete own comment |
| `ReportCommentService` | Visibility checks, validation, ownership |
| Report detail payload | Includes comments |
| Flutter comment composer | Post, edit, delete on detail screen |
| Tests | 7 Pest + 1 Flutter parsing test (60 API / 28 Flutter passing) |

## API examples

```bash
POST /api/v1/reports/{uuid}/comments
Authorization: Bearer <token>
{ "body": "Still there this morning." }

PATCH /api/v1/comments/{uuid}
{ "body": "Updated note." }

DELETE /api/v1/comments/{uuid}
```

## Configuration

```env
CITYGEN_COMMENT_MAX_LENGTH=1000
```

## Explicitly not in Phase 14

- Comment replies/threading UI (schema ready via `parent_id`)
- Moderation queue for comments (Phase 31)
- Comment notifications (Phase 25)
- Server-side community verification (delivered in Phase 15)

## Next

**PHASE 16 — HAZARD AGING + EXPIRY**
