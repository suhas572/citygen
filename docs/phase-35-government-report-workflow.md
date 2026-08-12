# Phase 35 — Government Report Workflow

## Objective

Enable government staff to route reports to departments, assign officers, track status through a simple citizen-visible ladder, and publish official updates.

## Delivered

| Item | Location |
|------|----------|
| Report statuses | `sent_to_department`, `in_progress` |
| `report_assignments` | Current department/officer assignment |
| `report_assignment_histories` | Accountability trail |
| `official_updates` | Public government notes on reports |
| `GovernmentReportWorkflowService` | Send, assign, progress, resolve, reassign |
| Admin API | `/admin/government/reports/{uuid}/...` |
| Citizen report detail | Assignment summary + public official updates |
| Government notifications | Reporter notified on status changes |
| Tests | 4 Pest (156 API) · 31 Flutter |

## Citizen status ladder

Reported → Community verified → Sent to department → In progress → Resolved

## API examples

```bash
POST /api/v1/admin/government/reports/{uuid}/send-to-department
{ "municipality_uuid": "<uuid>" }

POST /api/v1/admin/government/reports/{uuid}/in-progress

POST /api/v1/admin/government/reports/{uuid}/resolve
{ "notes": "Pothole filled." }

POST /api/v1/admin/government/reports/{uuid}/official-updates
{ "body": "Crew scheduled for tomorrow." }
```

## Explicitly not in Phase 35

- Department queue UI in Flutter
- Internal notes (non-public)
- Resolution proof uploads
- Auto-routing on community verification

## Next

**PHASE 36 — PUBLIC TRANSPARENCY**
