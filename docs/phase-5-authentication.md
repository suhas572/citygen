# Phase 5 — Authentication

## Objective

Implement citizen authentication across the Laravel API and Flutter app: email/password, phone OTP, and social sign-in (Google/Apple), with secure token sessions.

## Delivered

| Item | Location |
|------|----------|
| Auth migrations | `users` (uuid, phone, status), `auth_providers`, `otp_challenges`, `personal_access_tokens` |
| Email register/login | `POST /api/v1/auth/register`, `POST /api/v1/auth/login` |
| Phone OTP | `POST /api/v1/auth/otp/request`, `POST /api/v1/auth/otp/verify` |
| Social sign-in | `POST /api/v1/auth/social/{google\|apple}` |
| Session | Sanctum bearer tokens, `POST /api/v1/auth/logout`, `GET /api/v1/me` |
| Rate limiting | `throttle:auth` on sign-in endpoints |
| Flutter auth flow | Bootstrap → welcome → sign in / sign up / phone OTP |
| Secure storage | `flutter_secure_storage` for token persistence |
| API client | Dio with bearer interceptor |

## Explicitly not in Phase 5

- User profile editing (Phase 6)
- Forgot-password email flow (later)
- Production SMS / full Apple JWT signature verification (configure in deployment)
- Google/Apple SDK wiring on device (UI entry points ready; platform keys required)

## Next

**PHASE 6 — USER PROFILE FOUNDATION**
