# Push Notification Architecture

## Selected approach

**Provider abstraction** over FCM (Android) and APNs (iOS), typically via Firebase Cloud Messaging as the unified fan-out, with Laravel notifications + queued sends.

```
Domain event (verification request, resolution, hazard, badge…)
  → Notification intent (template + preferences check)
  → Persist in-app notification
  → Queue push job
  → PushGateway (FCM/APNs)
```

## Channels

| Channel | Use |
|---------|-----|
| In-app Activity feed | Always durable |
| Push | Per preference + importance |
| Email | Account/security & optional digests |
| SMS | OTP primarily (not marketing spam) |

## Preference granularity

Users control: nearby hazards · report updates · verification requests · comments · resolution · navigation hazards · badge · challenge · government update · system announcement

Anti-spam: batching, cooldowns, quiet hours (configurable), navigation alert dedupe.

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Abstraction | `PushGateway` interface | Swap vendors | Hardcode FCM calls in domain |
| Transport | FCM (+ APNs via FCM or direct) | Standard Flutter path | OneSignal — faster ops, extra vendor |
| Templates | DB templates admin-editable | No app release for copy | Hardcoded strings — inflexible |

## Privacy & safety

- No precise continuous tracking pushes beyond stated purpose
- Navigation hazard pushes respect cooldowns
- Announcements require admin permission + audit
