<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\MediaModerationState;
use App\Enums\MediaProcessingState;
use App\Enums\ReportMediaType;
use App\Enums\ReportVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\UploadReportMediaRequest;
use App\Http\Resources\ReportMediaResource;
use App\Models\Report;
use App\Models\ReportMedia;
use App\Services\Media\ReportMediaService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportMediaController extends Controller
{
    public function store(
        UploadReportMediaRequest $request,
        Report $report,
        ReportMediaService $media,
    ): JsonResponse {
        $mediaType = ReportMediaType::tryFrom(
            (string) $request->validated('media_type', ReportMediaType::Photo->value),
        ) ?? ReportMediaType::Photo;

        $uploaded = $media->upload(
            $report,
            $request->user(),
            $request->file('file'),
            $mediaType,
        );

        return ApiResponse::success(new ReportMediaResource($uploaded), status: 201);
    }

    public function index(Request $request, Report $report): JsonResponse
    {
        abort_unless($report->reporter_id === $request->user()->id, 403);

        $items = $report->media()->latest()->get();

        return ApiResponse::success(ReportMediaResource::collection($items));
    }

    public function show(Request $request, Report $report, ReportMedia $media): StreamedResponse
    {
        abort_unless($media->report_id === $report->id, 404);
        abort_unless($this->canViewMedia($request, $report, $media), 403);

        $disk = Storage::disk($media->storage_disk);

        abort_unless($disk->exists($media->storage_path), 404);

        return $disk->response($media->storage_path, $media->original_filename, [
            'Content-Type' => $media->mime_type,
        ]);
    }

    private function canViewMedia(Request $request, Report $report, ReportMedia $media): bool
    {
        if ($report->reporter_id === $request->user()->id) {
            return true;
        }

        if ($report->visibility !== ReportVisibility::Public) {
            return false;
        }

        if ($media->processing_state !== MediaProcessingState::Ready) {
            return false;
        }

        return ! in_array($media->moderation_state, [
            MediaModerationState::Rejected,
            MediaModerationState::Flagged,
        ], true);
    }
}
