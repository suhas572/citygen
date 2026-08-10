# System Architecture Overview

## Selected topology

```
┌──────────────────┐     ┌──────────────────┐
│  Flutter Mobile  │     │   Admin Web App  │
│  (citizen)       │     │   (Filament)     │
└────────┬─────────┘     └────────┬─────────┘
         │ HTTPS /api/v1          │ HTTPS (session + /api admin)
         ▼                        ▼
┌─────────────────────────────────────────────┐
│              Laravel API (authoritative)    │
│  Auth · Policies · Domain Services · Jobs   │
└───────┬───────────────┬─────────────┬───────┘
        │               │             │
        ▼               ▼             ▼
     MySQL           Redis        Object Storage
  (system of        (cache,       (media files)
   record)           queues)
        │
        ▼
  Scheduler + Queue Workers + Push providers
```

## What / Why

| Decision | Selected | Why | Alternatives considered |
|----------|----------|-----|-------------------------|
| Backend | Laravel + MySQL | Proven civic/CRUD + RBAC + queues; team-friendly | NestJS, Django — viable but Laravel fits admin+API cohesion |
| Mobile | Flutter | Single codebase Android/iOS; strong map ecosystem | Native dual, React Native — higher cost / split |
| Admin | Separate Filament (Laravel) app or module with clear boundary | Fast RBAC admin; maintainable | Separate SPA (React) — more build cost early |
| Cache/queue | Redis when justified | Standard Laravel horizon/queue path | Database queues only — OK early, Redis for scale |
| API style | Versioned REST `/api/v1` | Simple mobile clients; clear resources | GraphQL — overkill for phased MVP |

## Boundaries

- **Laravel/MySQL** is authoritative for business rules and data.
- Flutter validates for UX only; never trusted for authorization.
- Admin and citizen clients share domain services but remain separate apps/surfaces.
- Navigation providers are abstracted; CityGen owns hazard/safety logic.

## Multi-city readiness

Geographic entities (country → state → city → municipality → zone → ward) exist in the domain model from early phases. MVP may operate one city while schema and config remain region-capable.
