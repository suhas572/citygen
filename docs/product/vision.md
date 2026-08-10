# CityGen — Product Vision

## What CityGen is

CityGen is a **map-first civic intelligence and safer navigation application**.

People report what is happening around them. Others see those reports. The community can confirm whether hazards still exist. People can optionally comment. CityGen uses those reports to warn travelers and, when appropriate, recommend a safer route. Authorities can receive and resolve civic reports. Citizens receive simple recognition for helping their city.

---

## Three-word philosophy

| Pillar | Meaning |
|--------|---------|
| **SEE** | Open the app → full-screen map → understand what is happening nearby |
| **REPORT** | Spot a problem → report in ~10–20 seconds → done |
| **GO SAFER** | Search a destination → CityGen checks hazards → offer a safer route when it matters |

If a feature makes these three experiences unnecessarily complicated, redesign it.

---

## Experience principle

**Powerful system underneath. Extremely simple user experience above it.**

The backend may calculate GPS distance, spatial queries, confidence, reputation, aging, duplicates, route geometry, hazard intersections, safety scores, government routing, and rewards.

Citizens should see:

- “Confirmed by 14 people”
- “Reported 20 minutes ago”
- “Still there?”
- “2 hazards ahead”
- “Safer route available · Adds 3 min”
- “+10 XP”

Never expose algorithms or technical terminology in the citizen UI.

---

## Target user understanding (first session)

Within seconds a first-time user should understand:

1. This map shows what is happening around me.
2. I can report something.
3. When I search for a destination, CityGen can help me avoid reported hazards.

No training should be required for basic use.

---

## Visual & product character

CityGen should feel: modern, clean, trustworthy, safe, friendly, fast, premium, civic, map-first.

It must **not** feel like: a government portal, an ERP, a generic admin dashboard, a social network, a game, or a default Material demo.

Gamification (XP, badges, leaderboard, reputation) is **secondary** recognition — never the primary reason to open the app.

---

## Citizen vs admin tension (intentional)

| Citizen | Admin |
|---------|--------|
| Simple | Highly configurable |
| Map-first | Rule-first |
| Minimal taps | Full control of business rules |
| Human language | Policies, thresholds, audit |

**Simple citizen. Powerful admin.**

---

## Success definition (core product)

A user can:

1. Open CityGen and immediately see nearby hazards on a map.
2. Report a pothole with a photo in under 20 seconds and return to the map.
3. Search a destination, see a safer route when meaningful, and navigate with live hazard warnings.
4. Confirm “Is this still there?” when nearby.
5. Open Profile and see **Your Impact** — not a gaming dashboard.

---

## Non-goals (for core / MVP)

- Replacing official emergency services
- Becoming a social media platform
- Requiring AI for core flows
- Hardcoding one city’s government structure
- Putting XP, coins, polls, or AI chrome on the home map

---

## Relationship to previous CityGen

Previous product work establishes **idea and desired features only**.

This repository is a complete greenfield rebuild: new architecture, UI/UX, design system, Flutter app, Laravel API, MySQL schema, admin, workflows, and deployment.
