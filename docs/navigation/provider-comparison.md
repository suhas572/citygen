# Navigation Provider Comparison

## Decision needed (open for approval)

Phase 0 selects an **abstraction** and a **recommended default**. Final production binding can be confirmed before Phase 19–20.

---

## Comparison

| Provider | Flutter support | Routing quality | Turn-by-turn | Licensing / cost | Notes |
|----------|-----------------|-----------------|--------------|------------------|-------|
| **Google Maps Platform** | Excellent (`google_maps_flutter`, Directions, Places) | Strong | Strong | Usage-based; ToS constraints | Fastest path to quality nav UX; key restrictions required |
| **Mapbox** | Strong | Strong | Navigation SDK available | Usage-based | Good customization; nav SDK licensing review |
| **OpenStreetMap + OSRM / Valhalla / GraphHopper** | Good (flutter_map / maplibre) | Good; varies by region | DIY or 3rd-party | Infra or hosted cost | Best cost control; more engineering for polish |
| **Apple MapKit** | iOS-native; Flutter bridges limited | Strong on Apple | Strong on Apple | Apple terms | Not cross-platform alone |
| **Here** | SDKs exist | Strong | Strong | Enterprise pricing | Heavier enterprise fit |

---

## Recommendation (Phase 0)

**Selected default direction:**

1. Implement `NavigationProvider` interface in Flutter (and server-side evaluation helpers as needed).
2. **Prototype (Phase 2):** mock provider with realistic polylines + timings (no paid dependency).
3. **Production lean:** **Google Maps Platform** for map tiles + Places + Directions as first concrete adapter — unless cost/ToS review prefers Mapbox or MapLibre+OSRM for target cities.

**Why Google as default adapter:** mature Flutter plugins, familiar Places UX for “Where are you going?”, strong routing/alternatives, faster MVP navigation quality.

**Why not lock domain logic to Google:** Safer route selection and hazard evaluation remain CityGen-owned; provider only supplies places/geometry/instructions.

**Alternatives path:** If Google cost/ToS becomes blocking for multi-city scale, swap adapter to Mapbox or MapLibre+Valhalla without rewriting report/hazard domains.

---

## Key protection

- Prefer restricted API keys (bundle ID / SHA / HTTP referrer)
- Consider backend proxy for sensitive Places/Directions calls when keys cannot be safely embedded
- Never commit unrestricted secrets

---

## Open decision

Confirm production adapter before Phase 19 (Destination Search) / Phase 20 (Routing Foundation):

- [ ] Google Maps Platform
- [ ] Mapbox
- [ ] MapLibre + OSRM/Valhalla
- [ ] Hybrid (e.g., MapLibre tiles + Google Places)
