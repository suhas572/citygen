# Phase 31 — Moderation System

## Objective

Give moderators tools to review flagged media and comments, let citizens flag inappropriate content, and support admin duplicate-report merging with audit trails.

## Delivered

| Item | Location |
|------|----------|
| Comment moderation fields | `moderation_state`, `moderated_by_id`, `moderated_at`, `moderation_notes` |
| `content_flags` table | Citizen flags on comments, media, and reports |
| `ModerationService` | Queue, approve/reject, flag handling |
| `POST /api/v1/flags` | Citizen content flagging |
| Admin moderation API | Queue summary, media/comment decisions, duplicate merge |
| `EnsureAdminPermission` middleware | Sanctum + RBAC for admin API routes |
| Filament queues | Media Queue + Comment Queue under Moderation nav group |
| Admin duplicate merge | `POST /api/v1/admin/reports/merge-duplicates` with audit |
| Comment visibility filter | Rejected/flagged comments hidden from report detail |
| Tests | 7 Pest (137 API) · 31 Flutter |

## API examples

```bash
# Citizen flag
POST /api/v1/flags
Authorization: Bearer <token>
{
  "target_type": "report_comment",
  "target_uuid": "<comment-uuid>",
  "reason": "spam",
  "details": "Optional context"
}

# Moderator queue summary
GET /api/v1/admin/moderation/summary
Authorization: Bearer <moderator-token>

# Approve flagged media
POST /api/v1/admin/moderation/media/{uuid}
{ "decision": "approve", "notes": "Looks fine" }

# Admin merge duplicates
POST /api/v1/admin/reports/merge-duplicates
{
  "primary_report_uuid": "<uuid>",
  "duplicate_report_uuid": "<uuid>"
}
```

## Explicitly not in Phase 31

- Automated moderation / ML classifiers
- User warning/suspension flows from moderation actions
- Appeals workflow
- Report-level moderation (status changes)

## Next

**PHASE 32 — COMPLETE SUPER ADMIN CONFIGURATION**
