<?php

namespace App\Jobs;

use App\Enums\MediaProcessingState;
use App\Models\ReportMedia;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ProcessReportMediaJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $reportMediaId,
    ) {}

    public function handle(): void
    {
        $media = ReportMedia::query()->find($this->reportMediaId);

        if ($media === null) {
            return;
        }

        try {
            $disk = Storage::disk($media->storage_disk);
            $contents = $disk->get($media->storage_path);

            if ($media->media_type->value === 'photo') {
                $imageInfo = @getimagesizefromstring($contents);

                if (is_array($imageInfo)) {
                    $media->forceFill([
                        'width' => $imageInfo[0],
                        'height' => $imageInfo[1],
                    ])->save();
                }
            }

            $media->update([
                'processing_state' => MediaProcessingState::Ready,
            ]);
        } catch (\Throwable) {
            $media->update([
                'processing_state' => MediaProcessingState::Failed,
            ]);
        }
    }
}
