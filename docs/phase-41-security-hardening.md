# Phase 41 — Security Hardening

## Objective

Harden the API with defensive headers, write-path rate limits, token revocation patterns, and a mandatory security regression suite aligned with `docs/security/security-model.md`.

## Delivered

| Item | Location |
|------|----------|
| `SecurityHeaders` middleware | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cache-Control`, optional HSTS |
| Rate limiters | `reports`, `verifications`, `media`, `writes` (configurable via `citygen.security.rate_limits`) |
| Route throttles | Report create, verifications, media upload, comments, flags, SOS, adopt, polls |
| `TokenRevocationService` | Centralized Sanctum token revocation helper |
| Security test suite | Headers, admin boundary, comment IDOR, ID leakage, rate limit, token revoke |
| Tests | 6 Pest (187 API total) · 38 Flutter (unchanged) |

## Config

```env
CITYGEN_RATE_LIMIT_REPORTS=20
CITYGEN_RATE_LIMIT_VERIFICATIONS=30
CITYGEN_RATE_LIMIT_MEDIA=15
CITYGEN_RATE_LIMIT_WRITES=60
CITYGEN_SECURITY_HSTS_ENABLED=false
```

## Explicitly not in Phase 41

- Admin 2FA (future production prep)
- WAF / DDoS edge protection
- Malware scanning on media
- Flutter certificate pinning

## Next

**PHASE 42 — Performance + Scalability**
