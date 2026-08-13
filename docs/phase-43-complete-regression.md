# Phase 43 — Complete Regression

## Objective

Formalize full-stack regression coverage with CI workflows, a local runner script, and API smoke tests for critical citizen journeys.

## Delivered

| Item | Location |
|------|----------|
| `mobile.yml` CI | Flutter analyze + test on mobile changes |
| `regression.yml` CI | Full API + mobile suite on `main` PRs/pushes |
| `scripts/run-all-tests.sh` | Local one-command regression runner |
| `RegressionSmokeTest` | Auth, config, categories, nearby, health, transparency |
| Tests | 3 Pest smoke (193 API total) · 38 Flutter |

## Run locally

```bash
./scripts/run-all-tests.sh
```

## CI matrix

| Workflow | When |
|----------|------|
| `api.yml` | `backend/api/**` changes |
| `mobile.yml` | `apps/mobile/**` changes |
| `regression.yml` | All PRs/pushes to `main` |

## Next

**PHASE 44 — Production Preparation**
