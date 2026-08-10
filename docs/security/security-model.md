# Security Model

## Goals

Protect accounts, APIs, media, admin power, and **location privacy** while keeping citizen UX simple.

---

## Authentication & sessions

| Control | Approach |
|---------|----------|
| Passwords | Strong hashing (Argon2id / bcrypt via Laravel) |
| Tokens | Sanctum; revocation on logout/ban/password change |
| OTP | Expiry, retry limits, throttle |
| Social | Google / Apple via verified tokens |
| Login | Throttling / lockout heuristics |
| Admin | Separate session guard; optional 2FA in hardening phase |

---

## API security

- Form Request validation (never trust Flutter alone)
- Policies on resources
- Rate limiting (auth, OTP, reports, verifications, media)
- Mass-assignment protection (`$fillable` / DTOs)
- Consistent errors without leaking internals
- Request IDs for support/tracing
- HTTPS only in deployed environments

---

## Authorization

- RBAC for admin/gov
- Citizen can only mutate owned resources within rules
- No IDOR: UUID public IDs + policy checks
- Feature flags enforced server-side

---

## Verification & rewards anti-abuse

Server checks: distance · cooldown · self-verify block · reputation · velocity · duplicate vote prevention  
Do not expose formulas to clients.

---

## Media

MIME/size/duration allowlists · authenticated upload · signed URLs · moderation states · malware scanning hooks later

---

## Location privacy

| Public | Private |
|--------|---------|
| Report incident location | Verifier exact coordinates |
| Coarse “nearby” for UX | Continuous movement history by default |
| Official resolution proof per policy | Raw navigation traces |

---

## Admin accountability

Mandatory **audit log** for sensitive actions: actor · action · entity · id · before/after · timestamp · request/session context.

Safe delete: archive / soft delete / deactivate.

---

## Secrets & environments

- `.env` local only; never commit production secrets
- Separate local / staging / production
- Restricted map/nav API keys

---

## Security tests (mandatory suite over time)

Unauthorized access · cross-user access · admin/gov boundaries · ID enumeration · media validation · rate limiting · token invalidation · mass assignment · privilege escalation · unsafe admin ops

Full hardening pass: Phase 41.
