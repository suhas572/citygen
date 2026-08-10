# Post-MVP Feature Matrix

Modules after the citizen core is excellent (§104). Architecture may reserve feature flags, domains, and empty seams earlier — implementation attention comes later.

---

## Phase group: Community depth

| Module | Intent | Admin control |
|--------|--------|---------------|
| Civic Coins | Secondary recognition ledger (not crypto) | Earn rates, enable/disable, campaigns |
| Weekly Challenges | Optional “verify 3 nearby” style goals | Create, rewards, schedule |
| Moderation expansion | Deeper media/comment queues, appeals | Policies, SLA, roles |

---

## Phase group: Government

| Module | Intent | Admin control |
|--------|--------|---------------|
| Government organizations | Configurable org hierarchy (not one-country model) | Orgs, municipalities |
| Departments + officers + jurisdictions | Routing & accountability | Zones, wards, teams, officers |
| Report assignment workflow | Assign, escalate, official updates, proof | Status machine, category→dept maps |
| Public transparency | Aggregate civic metrics without PII | Dashboards, publish rules |

Citizen-visible statuses remain simple: Reported · Community Verified · Sent to Department · In Progress · Resolved.

---

## Phase group: Safety & community programs

| Module | Intent | Notes |
|--------|--------|-------|
| Emergency SOS | Distinct from ordinary reporting | Never replaces official emergency services |
| Adopt-a-Street | Area stewardship | Off primary map chrome |
| Civic Polls | Jurisdiction-aware polls | Secondary to map |

---

## Phase group: Intelligence & scale

| Module | Intent | Notes |
|--------|--------|-------|
| AI enhancements | Quiet smarter product | Category suggest, duplicate, moderation assist — not UI chrome |
| Advanced analytics | Trends, department performance | Privacy-aware |
| Multi-city / multi-region depth | Per-region config variance | Built on early multi-city schema |

---

## Phase group: Hardening & ship

| Module | Intent |
|--------|--------|
| Security hardening | Full review + security tests |
| Performance & scalability | Map, queries, media, routing |
| Complete regression | Citizen + admin + government journeys |
| Production preparation | Staging, CI/CD, monitoring, backups, release config |

---

## Dependency rule

Do not delay:

1. Map
2. Report (+ media)
3. Verification
4. Safer navigation

…in order to finish SOS, polls, AI, or deep government hierarchy.
