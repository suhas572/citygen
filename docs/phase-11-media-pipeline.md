# Phase 11 — Media Pipeline

## Objective

Enable authenticated photo uploads for citizen reports with object storage, processing jobs, and mobile capture integration.

## Delivered

| Item | Location |
|------|----------|
| `report_media` table | Storage metadata, processing/moderation states |
| `POST /api/v1/reports/{uuid}/media` | Multipart photo upload |
| `GET /api/v1/reports/{uuid}/media` | List media for owned report |
| `GET /api/v1/reports/{uuid}/media/{media}` | Stream ready media |
| `ReportMediaService` | MIME/size validation, object storage write |
| `ProcessReportMediaJob` | Marks photos ready + extracts dimensions |
| Flutter `PhotoEvidencePicker` | Camera capture via `image_picker` |
| Report flow | Uploads photo after report creation |
| Tests | 5 Pest media tests (45 API total) |

## Configuration

```env
CITYGEN_MEDIA_MAX_SIZE_KB=10240
CITYGEN_MEDIA_DISK=media
```

## Explicitly not in Phase 11

- Video/audio capture UI (schema supports; upload API accepts types)
- Thumbnail generation / transcoding
- Moderation queue UI
- Avatar upload for profile (reuses pipeline later)
- Signed direct-to-S3 uploads

## Next

**PHASE 12 — MAP REPORT DISCOVERY**
