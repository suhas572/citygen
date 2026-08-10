# Map & Navigation Architecture

## Responsibilities split

| Layer | Owns |
|-------|------|
| Flutter Map UI | Full-screen map, markers, clusters, sheets, nav chrome, local GPS |
| `NavigationProvider` (abstraction) | Place search, geocode, reverse geocode, routes, alternatives, reroute, geometry |
| Laravel | Active hazards, confidence/status filters, thresholds, `RouteHazardEvaluator`, `SaferRouteSelector`, audit of policies |
| Object storage | Report media thumbnails used in sheets |

CityGen **business safety logic** must not be tightly coupled to one map SDK or routing vendor.

---

## Map states (UX)

Normal · Loading · GPS locating · Location disabled · Permission denied · Offline · No reports nearby · Dense markers · Search mode · Route preview · Active navigation

Each state has dedicated UI (see screen inventory).

---

## Marker system

Markers encode **category + severity + status** with simple icons; clustering when dense; no verbose labels on every pin.

Preview first; full page on demand.

Data loading: **viewport/nearby queries only** — never entire city dump.

---

## NavigationProvider interface (conceptual)

```
searchPlaces(query, proximity) -> Places
geocode(address) / reverseGeocode(latLng)
calculateRoutes(origin, destination, options) -> List<RouteCandidate>
reroute(current, destination, options) -> List<RouteCandidate>
```

RouteCandidate includes: duration, distance, geometry (encoded polyline), provider leg/instructions optional.

---

## RouteHazardEvaluator

For each candidate route:

1. Consider active (non-resolved, non-expired) reports with navigation impact
2. Measure distance from route geometry / corridor width (admin-configured)
3. Weight by severity, confidence, category impact
4. Output hazard hits + severity summary (internal scores OK)

Ignore resolved/expired/low-confidence below threshold.

---

## SaferRouteSelector

Inputs: candidates + evaluations + admin thresholds (max extra minutes/distance, min hazard improvement).

Output: recommended safer vs fastest, or “no meaningful safer option”.

Citizen UX shows only: avoids N · +M min · Use / Keep.

---

## Active navigation & live warnings

- Minimal UI: map, route, next instruction, distance, ETA, essentials
- Monitor hazards ahead; alert with distance; **dedupe + cooldown**
- On new meaningful hazard: optional safer reroute offer — never force

---

## Privacy

- Report locations public (incident)
- Verifier exact coordinates not public
- Navigation history not public by default
- Saved Home/Work private to user

---

## Testing (critical)

No hazards · one · many · safer alternative · no advantage · unreasonable delay · low confidence · resolved · expired · hazard during nav · reroute · keep fastest · choose safer · preview route starts navigation
