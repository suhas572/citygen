# Phase 15 — Community Verification

## Objective

Server-side "Still there?" YES/NO verification with anti-farming rules; wire Flutter verify buttons to the API and promote reports to community verified when enough confirmations arrive.

## Delivered

| Item | Location |
|------|----------|
| `report_verifications` table | One vote per user per report |
| `POST /api/v1/reports/{uuid}/verifications` | Submit `still_there` or `not_there` |
| `ReportVerificationService` | Proximity check, self-verify block, status recalculation |
| Status promotion | `>= threshold` confirmations → `community_verified` |
| Report payloads | `confirmations` count on detail + map discovery |
| Flutter wiring | Detail screen + map preview sheet verify via API |
| Tests | 4 Pest (64 API passing) · 28 Flutter passing |

## API example

```bash
POST /api/v1/reports/{uuid}/verifications
Authorization: Bearer <token>
{
  "response": "still_there",
  "latitude": 12.9716,
  "longitude": 77.5946
}
```

## Configuration

```env
CITYGEN_VERIFICATION_COMMUNITY_THRESHOLD=3
```

## Rules

- Reporters cannot verify their own report
- Verifier must be within 500 m when lat/lng provided
- Only active statuses (`reported`, `needs_verification`, `community_verified`) accept votes
- One vote per user; updating response replaces prior vote

## Explicitly not in Phase 15

- Scheduled revalidation / expiry (delivered in Phase 16)
- Confidence score changes from verification (Phase 17)
- XP or reputation rewards for verifying (Phase 26–27)

## Next

**PHASE 17 — CONFIDENCE ENGINE**
