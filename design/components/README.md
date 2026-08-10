# Component System

Reusable citizen UI. Implement once in Flutter `core/design/components` — do not fork visuals per screen.

Cards are allowed **only** when they contain interaction (route choice, report preview actions). Prefer sheets and plain layout on the map.

---

## Inventory

| Component | Purpose |
|-----------|---------|
| PrimaryButton | Main CTA (Report submit, Start, Use safer) |
| SecondaryButton | Alternate / Keep fastest |
| CgIconButton | Map chrome, close, locate |
| SearchBar | “Where are you going?” |
| CgBottomSheet | Preview + contextual flows |
| CgCard | Interactive container only |
| ReportCard | List/activity report row |
| ReportMarker | Map pin visual |
| HazardBadge | Category chip |
| SeverityBadge | Low→Critical |
| VerificationBadge | Confirmed / Unverified / Recently confirmed |
| UserAvatar | Profile / reporter |
| TrustBadge | New → Highly Trusted |
| XPProgress | Level bar (Profile only — never permanent on map) |
| EmptyState | No reports / empty activity |
| ErrorState | Recoverable errors |
| LoadingState | Non-blocking / blocking variants |
| MediaPicker | Photo/video/audio entry |
| LocationPicker | Adjustable pin |
| SaferRouteCard | Safer offer CTA |
| NavigationInstructionCard | Next turn during nav |

---

## Rules

1. Min tap target **48×48**
2. Semantic labels for screen readers
3. Severity/hazard: color **and** icon/shape
4. Loading never infinite without cancel/retry affordance
5. Success patterns: compact (✓ Reported · +10 XP) — no game celebration screens on map

---

## Spec notes (key components)

### PrimaryButton
Fill primary · Sora button · radiusMd · height ≥ 52 · disabled opacity 0.4

### SearchBar
Elevated surface on map · leading search icon · placeholder “Where are you going?” · radiusLg

### Report preview sheet
Category · SeverityBadge · relative time · distance · confirmations · [Still There] [View]

### SaferRouteCard
Title “Safer route available” · Avoids N · +M min · primary Use · secondary Keep

### VerificationBadge
Simple labels only — never show confidence floats to citizens
