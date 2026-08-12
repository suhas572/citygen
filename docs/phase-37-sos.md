# Phase 37 — SOS

## Objective

Deliver a feature-flagged emergency SOS channel that shares citizen location with city operators — distinct from ordinary hazard reporting and never replacing official emergency services.

## Delivered

| Item | Location |
|------|----------|
| `sos_configs` + `sos_events` tables | Migrations |
| `SosService` | Create, list, acknowledge, close; operator notifications + audit |
| `GET /api/v1/sos/config` | Public config (disabled when flag off) |
| `POST /api/v1/sos` | Citizen creates alert with location |
| `GET /api/v1/sos/mine` | Citizen history |
| `GET /api/v1/admin/sos/active` | Operator active queue |
| Admin acknowledge / close | Government-manage permission |
| Flutter SOS screen | Profile entry when feature enabled |
| Tests | 6 Pest (165 API) · 32 Flutter |

## API example

```bash
GET /api/v1/sos/config

POST /api/v1/sos
{
  "sos_type": "medical",
  "latitude": 12.9716,
  "longitude": 77.5946,
  "description": "Need help"
}

GET /api/v1/admin/sos/active
POST /api/v1/admin/sos/{uuid}/acknowledge
POST /api/v1/admin/sos/{uuid}/close
```

## Explicitly not in Phase 37

- Filament SOS operator UI (API-only for operators)
- Real-time voice/video
- Automatic dispatch to external 911 systems
- Map chrome SOS button (Profile contextual entry per IA)

## Next

**PHASE 38 — Adopt-a-Street**
