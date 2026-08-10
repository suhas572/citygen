# Citizen User Flows

All flows preserve **SEE → REPORT → GO SAFER**. Tap counts are kept low; automatic fields are never asked.

---

## Journey A — SEE

```
Open CityGen
  → Auth session? (restore or auth)
  → Location permission OK?
  → Full-screen MAP
  → Nearby markers load (viewport)
  → Tap marker
  → Preview sheet:
        Category · Severity · Age · Distance · Confirmations
        [Still There] [View]
  → Optional: Full report → comment / verify
  → Dismiss → back to map
```

**Success:** User understands the hazard without training and can leave after the preview.

---

## Journey B — REPORT

```
MAP
  → + REPORT
  → Pin on map (GPS; adjustable)
  → Choose problem (categories from API)
  → Evidence / severity / short description (per category rules)
  → If likely duplicate → View / Confirm / Report anyway
  → SUBMIT
  → ✓ Reported · +XP
  → Return to MAP (marker placed)
```

**Success:** Simple issue reported in ~10–20 seconds.

---

## Journey C — GO SAFER

```
MAP
  → Search “Where are you going?”
  → Select destination
  → Routes calculated (incl. alternatives)
  → RouteHazardEvaluator on each candidate
  → If meaningful safer route:
        SAFER ROUTE AVAILABLE
        Avoids N hazards · +M min
        [Use safer] [Keep fastest]
  → Else clean preview: duration · distance · START
  → START navigation
  → Live: instruction · ETA · hazard ahead (deduped)
  → If new hazard + better alt: reroute offer (optional)
  → Arrive / Exit
```

**Success:** User avoids serious hazards without complex scoring UI.

---

## Journey D — VERIFY

```
Preview or full report (user nearby)
  → “Is this still there?”
  → YES or NO
  → Server validates distance/cooldown/trust
  → ✓ Thanks · +XP (if eligible)
  → Confidence updates (internal)
```

---

## Journey E — PROFILE / IMPACT

```
PROFILE
  → See trust label · level · XP
  → YOUR IMPACT (reports, verifications, resolved, helped)
  → Badges · leaderboard snippet
  → Settings / history as needed
```

User never needs to “play” CityGen to feel contribution.

---

## Supporting flows

### Auth
Sign in / up / OTP / social → permission primer → map.

### Activity
Open Activity → tap item → deep link to report / verification / badge.

### Offline / failure
Draft report → retry upload · clear error · never infinite spinner.

### Badge earned
Non-blocking modal (not during active navigation) → View / Dismiss.

---

## Anti-patterns (forbidden in flows)

- XP bar permanently on map
- Multi-step forms for data GPS already has
- Forced comments
- Forced safer route without consent
- Social-feed-first home
