<?php

namespace App\Services\Media;

use App\Contracts\Storage\ObjectStorageGateway;
use App\Enums\MediaModerationState;
use App\Enums\MediaProcessingState;
use App\Enums\ReportMediaType;
use App\Jobs\ProcessReportMediaJob;
use App\Models\Report;
use App\Models\ReportMedia;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ReportMediaService
{
    public function __construct(
        private readonly ObjectStorageGateway $storage,
    ) {}

    public function upload(
        Report $report,
        User $uploader,
        UploadedFile $file,
        ReportMediaType $mediaType = ReportMediaType::Photo,
    ): ReportMedia {
        $this->ensureReporterOwnsReport($report, $uploader);
        $this->validateUpload($file, $mediaType);

        return DB::transaction(function () use ($report, $uploader, $file, $mediaType): ReportMedia {
            $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'bin';
            $filename = Str::uuid().'.'.strtolower($extension);
            $path = sprintf('reports/%s/%s', $report->uuid, $filename);

            $stored = $this->storage->put(
                $path,
                $file->get(),
                ['visibility' => 'private'],
            );

            if (! $stored) {
                throw ValidationException::withMessages([
                    'file' => ['The media file could not be stored.'],
                ]);
            }

            $media = ReportMedia::query()->create([
                'report_id' => $report->id,
                'uploader_id' => $uploader->id,
                'media_type' => $mediaType,
                'storage_disk' => $this->storage->disk(),
                'storage_path' => $path,
                'mime_type' => (string) $file->getMimeType(),
                'size_bytes' => $file->getSize(),
                'original_filename' => $file->getClientOriginalName(),
                'processing_state' => MediaProcessingState::Pending,
                'moderation_state' => MediaModerationState::Pending,
            ]);

            ProcessReportMediaJob::dispatch($media->id);

            return $media->fresh(['report']);
        });
    }

    private function ensureReporterOwnsReport(Report $report, User $uploader): void
    {
        if ($report->reporter_id !== $uploader->id) {
            throw ValidationException::withMessages([
                'report' => ['You may only upload media to your own reports.'],
            ]);
        }
    }

    private function validateUpload(UploadedFile $file, ReportMediaType $mediaType): void
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'file' => ['The uploaded file is invalid.'],
            ]);
        }

        $maxKb = (int) config('citygen.media.max_size_kb', 10240);
        $maxBytes = $maxKb * 1024;

        if ($file->getSize() > $maxBytes) {
            throw ValidationException::withMessages([
                'file' => ["Media must be {$maxKb} KB or smaller."],
            ]);
        }

        $allowedMimes = config('citygen.media.allowed_mimes.'.$mediaType->value, []);

        if ($allowedMimes !== [] && ! in_array($file->getMimeType(), $allowedMimes, true)) {
            throw ValidationException::withMessages([
                'file' => ['This media type is not allowed.'],
            ]);
        }
    }
}
