# Testing Strategy

Testing is mandatory. Do not claim green without running tests. Do not disable tests to force pass.

---

## Flutter

| Layer | Focus |
|-------|-------|
| Unit | Confidence display mappers, duplicate heuristics clients, pure route selectors if shared |
| Widget | Design components, report flow steps, preview sheet, safer route card |
| Repository | Mock → API contract |
| Service / state | Notifiers for report draft, nav session |
| Flows | SEE / REPORT / GO SAFER happy paths |
| Navigation critical | See checklist below |

### Critical navigation tests

- Route with no hazards
- One hazard / multiple hazards
- Alternative safer route
- No meaningful safety advantage
- Unreasonable alternative delay
- Low-confidence hazard ignored
- Resolved / expired ignored
- Hazard appearing during navigation
- Reroute offer
- Keep fastest / choose safer
- Selected preview route actually starts navigation

---

## Laravel

| Layer | Focus |
|-------|-------|
| Unit | ReportConfidenceService, SaferRouteSelector, aging, rewards eligibility |
| Feature / API | Auth, CRUD, validation, pagination |
| Authorization | Policies, RBAC matrices |
| Lifecycle | Report create → verify → age → expire/resolve |
| Government | Assignment, status history integrity |
| Security | IDOR, mass assignment, rate limit, token revoke |

---

## Admin

Permission-gated actions · audit written · archive vs hard delete · config delivery reflects changes

---

## Tooling (planned)

| Stack | Tools |
|-------|-------|
| Flutter | `flutter test`, analyzer, optional golden |
| Laravel | PHPUnit / Pest (prefer **Pest** for readability), Laravel Pint |
| CI | Run both on PR (Phase 44 formalizes; introduce earlier when apps exist) |

**Why Pest:** Expressive PHP tests, Laravel-first. PHPUnit remains compatible underneath.

---

## Phase discipline

Each phase adds tests for what it introduces. Prototype (Phase 2) tests UI/flows against mocks. Backend phases add API + unit coverage before moving on.
