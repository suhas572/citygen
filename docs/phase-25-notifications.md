# Phase 25 — Notifications

## Objective

Deliver in-app notifications with granular user preferences, device push-token registration, and automatic notifications when community actions affect a citizen's reports.

## Delivered

| Item | Location |
|------|----------|
| `notifications` table | In-app notification storage |
| `notification_preferences` table | Per-user channel toggles |
| `device_push_tokens` table | FCM/APNs token registry |
| `NotificationService` | Create, list, mark-read with preference checks |
| `LogPushGateway` | Push provider abstraction (logs for now) |
| `NotificationDispatcher` | Comment + verification event hooks |
| `GET /api/v1/notifications` | List notifications |
| `POST /api/v1/notifications/read` | Mark read (by uuid or all) |
| `GET/PATCH /api/v1/notification-preferences` | Preference management |
| `POST /api/v1/devices/push-tokens` | Register device token |
| Flutter Activity feed | Wired to notifications API with mock fallback |
| Tests | 8 Pest (106 API) · 31 Flutter |

## API examples

```bash
GET /api/v1/notifications?unread=1

POST /api/v1/notifications/read
{ "uuids": ["..."] }

PATCH /api/v1/notification-preferences
{ "comments": false, "push_enabled": true }

POST /api/v1/devices/push-tokens
{ "token": "fcm-...", "platform": "android" }
```

## Event hooks

- **Comment on report** → notifies report owner (unless self-comment)
- **Verification submitted** → notifies report owner with confirmation count

## Explicitly not in Phase 25

- Real FCM/APNs delivery (queued jobs)
- Admin notification templates UI
- Notification preferences screen in Flutter settings

## Next

**PHASE 26 — XP + LEVELS**
