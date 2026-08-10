# Map Marker & Hazard Visual System

## Goals

Communicate category, severity, and status **without** cluttering the map. No verbose labels on every marker. Use clustering in dense areas.

---

## Marker anatomy

```
┌────────────┐
│  icon glyph │  ← category (shape + icon)
│  severity   │  ← ring or badge pip (critical/high/med/low)
└────────────┘
   optional status pip (verified / resolved)
```

| Property | Visual |
|----------|--------|
| Category | Recognizable glyph on colored disc |
| Severity | Outer ring weight/color + pip |
| Status | Small status pip or desaturation when resolved |
| Cluster | Count bubble in primary/secondary, not individual icons |

Size: ~40dp default · selected scales up slightly · cluster ≥ 44dp

---

## Category glyphs (initial set)

Icons are client-rendered from backend `icon` keys — **not** hardcoded category names in UI logic. Glyph map for known keys:

| Icon key | Metaphor |
|----------|----------|
| road_hazard / pothole | Broken road |
| accident | Collision |
| flood / water | Water ripple |
| garbage | Bin |
| streetlight | Lamp |
| fire | Flame |
| tree / obstruction | Tree |
| event | Pin/star |
| construction | Cone |
| sewage / leak | Droplet |
| public_safety | Shield |
| other | Dot/generic |

Unknown keys → generic `other` glyph.

---

## Severity

| Level | Token | Extra cue |
|-------|-------|-----------|
| Critical | criticalHazard | Double ring |
| High | highHazard | Thick ring |
| Medium | mediumHazard | Medium ring |
| Low | lowHazard | Thin ring |

Never severity-by-color-only.

---

## Status

| Status | Treatment |
|--------|-----------|
| Active / unverified | Full opacity |
| Community confirmed | Verified pip (teal check) |
| Needs verification | Soft pulse (respect reduced motion) |
| Resolved / expired | Muted / 50% opacity — ideally filtered off navigation layers |

---

## Clustering

- Merge when markers collide at zoom
- Cluster color: secondary slate / primary on emphasis
- Tap cluster → zoom or spiderfy (implementation in map phase)
- Dense state empty-copy elsewhere: “Zoom in to see reports”

---

## Route overlays

| Route | Color token | Stroke |
|-------|-------------|--------|
| Fastest / selected default | navigationRoute | 5–6dp |
| Safer alternative | saferRoute | 5–6dp + subtle casing |
| Inactive alternative | muted border | thinner |

---

## Accessibility

- Markers have semantic labels: “Pothole, severe, confirmed”
- Cluster: “12 reports”
- Contrast against light and dark map basemaps; add light halo behind markers when needed
