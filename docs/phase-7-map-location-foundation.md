# Phase 7 — Map + Location Foundation

## Objective

Replace the prototype map canvas with a real map/location foundation: device GPS, permission flows, map engine abstraction, and location-aware map states.

## Delivered

| Item | Location |
|------|----------|
| Location service | `core/location/` (Geolocator-backed) |
| Location controller | `features/map/application/location_controller.dart` |
| Map engine abstraction | `CityGenMapView` — Google Maps when API key set, mock fallback otherwise |
| Permission primer | `location_primer_sheet.dart` |
| Map states wired | Locating, disabled, denied, recenter |
| Platform permissions | Android manifest + iOS Info.plist |
| Coordinate mapper | Normalized mock report coords → lat/lng near user |

## Configuration

```bash
# Optional — enables Google Maps instead of mock canvas
flutter run --dart-define=GOOGLE_MAPS_API_KEY=your_key
```

Android: set `GOOGLE_MAPS_API_KEY` in `gradle.properties` or env for release builds.

## Explicitly not in Phase 7

- Backend nearby/viewport report APIs (Phase 12)
- Marker clustering, filters (Phase 12)
- Navigation routing (Phases 19–20)
- Destination search (Phase 19)

## Next

**PHASE 9 — BACKEND-CONFIGURABLE REPORT CATEGORIES**
