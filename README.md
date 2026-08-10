# CityGen

**Map-first civic intelligence and safer navigation.**

CityGen helps people **SEE** what is happening around them, **REPORT** hazards and civic issues in seconds, and **GO SAFER** by avoiding reported hazards on their route.

Citizen experience is simple. The system underneath is powerful and admin-configurable.

---

## Product mantra

```
SEE → REPORT → GO SAFER
```

Everything else supports those three actions.

---

## Repository structure

```
citygen/
├── apps/
│   └── mobile/          # Flutter citizen app (Android + iOS)
├── backend/
│   └── api/             # Laravel REST API (authoritative backend)
├── admin/               # Separate responsive admin web application
├── design/              # Design tokens, components, markers, prototypes
├── docs/                # Product, architecture, API, security, testing, deployment
└── infrastructure/      # Docker, CI, scripts
```

This is a **greenfield** rebuild. Legacy CityGen projects, databases, screens, and technical decisions are intentionally not reused.

---

## Technology stack

| Layer | Choice |
|-------|--------|
| Mobile | Flutter (Android + iOS) |
| API | Laravel + MySQL |
| Cache / queues | Redis (when justified) + Laravel queues |
| Admin | Laravel-compatible separate web app (Filament planned) |
| Object storage | Abstraction (local/S3-compatible) |
| Push | Abstraction (FCM / APNs via provider) |

---

## Development phases

Work is incremental. See [docs/product/roadmap.md](docs/product/roadmap.md).

**Current phase:** Phase 0 — Product Foundation (complete documentation; no app code yet).

**Next:** Phase 1 — Design System (requires approval).

---

## Documentation index

### Product
- [Vision](docs/product/vision.md)
- [MVP Feature Matrix](docs/product/mvp-feature-matrix.md)
- [Post-MVP Matrix](docs/product/post-mvp-matrix.md)
- [Information Architecture](docs/product/information-architecture.md)
- [Screen Inventory](docs/product/screen-inventory.md)
- [Citizen User Flows](docs/product/citizen-user-flows.md)
- [Admin User Flows](docs/product/admin-user-flows.md)
- [Government User Flows](docs/product/government-user-flows.md)
- [Roadmap](docs/product/roadmap.md)

### Architecture
- [System Overview](docs/architecture/system-overview.md)
- [Flutter Architecture](docs/architecture/flutter-architecture.md)
- [Laravel Architecture](docs/architecture/laravel-architecture.md)
- [Admin Architecture](docs/architecture/admin-architecture.md)
- [RBAC Architecture](docs/architecture/rbac-architecture.md)
- [Media Architecture](docs/architecture/media-architecture.md)
- [Push Notification Architecture](docs/architecture/push-notification-architecture.md)
- [Queue & Scheduler](docs/architecture/queue-scheduler-architecture.md)
- [Feature Flags](docs/architecture/feature-flag-strategy.md)
- [Backend Configuration](docs/architecture/backend-configuration-strategy.md)
- [State Management](docs/architecture/state-management.md)

### Database / API / Navigation
- [MySQL Domain Model](docs/database/domain-model.md)
- [API Resource Map](docs/api/resource-map.md)
- [Map & Navigation Architecture](docs/navigation/map-navigation-architecture.md)
- [Navigation Provider Comparison](docs/navigation/provider-comparison.md)

### Cross-cutting
- [Security Model](docs/security/security-model.md)
- [Testing Strategy](docs/testing/testing-strategy.md)
- [Deployment Architecture](docs/deployment/deployment-architecture.md)

---

## Getting started

Phase 0 establishes product and technical foundations only.

Application scaffolding begins in later phases after design (Phase 1) and prototype (Phase 2) approval.

---

## License

Proprietary — all rights reserved unless otherwise stated.
