# Media Architecture

## Selected approach

Reports support **photos, videos, and audio** via `report_media` metadata in MySQL and binaries in **object storage** (local disk in dev; S3-compatible in staging/prod).

```
Client compress (when possible)
  → Request upload (policy + signed URL or multipart API)
  → Store object
  → Create report_media (processing=pending)
  → Queue: thumbnail / transcode / virus-ish validation hooks
  → processing=ready | failed
  → Moderation state separate
```

## Metadata fields

Type · storage path · thumbnail path · MIME · size · duration · dimensions · processing state · moderation state · timestamps

## What / Why

| Decision | Selected | Why | Alternatives |
|----------|----------|-----|--------------|
| Storage | Flysystem abstraction (S3-compatible) | Swap vendors; no DB BLOBs | DB blobs — rejected |
| Upload | Signed direct upload when possible | Offload bandwidth from API | Always proxy through Laravel — simpler but heavier |
| Processing | Queued jobs | User isn’t blocked | Sync processing — poor UX |
| Validation | MIME/size/duration server-side | Don’t trust client | Client-only — insecure |

## Client UX

- Upload progress
- Compression before upload (images; video when feasible)
- Retry on failure
- Draft persistence if submit interrupted

## Security

- Authenticated uploads only
- Per-type allowlists
- Size/duration caps (admin-configurable where sensible)
- Signed short-lived read URLs for private moderation objects; public thumbs for approved report media as policy dictates
- EXIF stripping policy for privacy (strip precise device serials; keep orientation)

## Moderation

`moderation_state`: pending · approved · rejected · flagged  
Admin/moderator tools act on queue; audit trail required.
