# Phase 19 — Destination Search

## Objective

Wire “Where are you going?” to a backend place-search abstraction with geocoding, recent destinations, and mock provider fallback for development.

## Delivered

| Item | Location |
|------|----------|
| `PlaceSearchProvider` contract | Swappable navigation provider |
| `MockPlaceSearchProvider` | Bengaluru catalog for dev/tests |
| `POST /api/v1/navigation/places/search` | Query + proximity sort |
| `GET /api/v1/navigation/places/suggested` | Default suggestions |
| `POST /api/v1/navigation/geocode` | Forward + reverse geocode |
| Flutter `NavigationRepository` | API with mock fallback |
| Recent destinations | Secure storage + controller |
| Destination search UI | API-driven search + recents |
| Tests | 6 Pest (82 API) · 29 Flutter |

## API examples

```bash
POST /api/v1/navigation/places/search
Authorization: Bearer <token>
{ "query": "hospital", "latitude": 12.9716, "longitude": 77.5946 }

GET /api/v1/navigation/places/suggested

POST /api/v1/navigation/geocode
{ "address": "Central Station" }
```

## Configuration

```env
CITYGEN_NAVIGATION_PROVIDER=mock
CITYGEN_NAVIGATION_PLACES_LIMIT=10
```

## Explicitly not in Phase 19

- Route calculation (Phase 20)
- Google Maps / Mapbox adapter (swap provider later)
- Turn-by-turn navigation (Phase 23)

## Next

**PHASE 20 — ROUTING FOUNDATION**
