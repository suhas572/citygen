<?php

namespace App\Services\Moderation;

use App\Enums\ContentFlagReason;
use App\Enums\ContentFlagStatus;
use App\Enums\ContentFlagTargetType;
use App\Enums\MediaModerationState;
use App\Enums\ModerationDecision;
use App\Models\ContentFlag;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\ReportMedia;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

final class ModerationService
{
    public function __construct(
        private readonly AuditLogService $audit,
    ) {}

    /**
     * @return Collection<int, ReportMedia>
     */
    public function pendingMedia(int $limit = 50): Collection
    {
        return ReportMedia::query()
            ->with(['report', 'uploader'])
            ->whereIn('moderation_state', [
                MediaModerationState::Pending,
                MediaModerationState::Flagged,
            ])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, ReportComment>
     */
    public function pendingComments(int $limit = 50): Collection
    {
        return ReportComment::query()
            ->with(['report', 'author'])
            ->whereIn('moderation_state', [
                MediaModerationState::Pending,
                MediaModerationState::Flagged,
            ])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * @return array{media: int, comments: int, flags: int}
     */
    public function queueSummary(): array
    {
        return [
            'media' => ReportMedia::query()
                ->whereIn('moderation_state', [
                    MediaModerationState::Pending,
                    MediaModerationState::Flagged,
                ])
                ->count(),
            'comments' => ReportComment::query()
                ->whereIn('moderation_state', [
                    MediaModerationState::Pending,
                    MediaModerationState::Flagged,
                ])
                ->count(),
            'flags' => ContentFlag::query()
                ->where('status', ContentFlagStatus::Open)
                ->count(),
        ];
    }

    public function moderateMedia(
        User $moderator,
        ReportMedia $media,
        ModerationDecision $decision,
        ?string $notes = null,
    ): ReportMedia {
        $before = ['moderation_state' => $media->moderation_state?->value];

        $state = match ($decision) {
            ModerationDecision::Approve => MediaModerationState::Approved,
            ModerationDecision::Reject => MediaModerationState::Rejected,
        };

        $media->update([
            'moderation_state' => $state,
        ]);

        $this->resolveOpenFlags(ContentFlagTargetType::ReportMedia, $media->id, $moderator);

        $this->audit->record(
            'moderation.media.'.$decision->value,
            ReportMedia::class,
            (string) $media->id,
            $before,
            ['moderation_state' => $state->value, 'notes' => $notes],
            actor: $moderator,
        );

        return $media->fresh(['report', 'uploader']);
    }

    public function moderateComment(
        User $moderator,
        ReportComment $comment,
        ModerationDecision $decision,
        ?string $notes = null,
    ): ReportComment {
        $before = ['moderation_state' => $comment->moderation_state?->value];

        $state = match ($decision) {
            ModerationDecision::Approve => MediaModerationState::Approved,
            ModerationDecision::Reject => MediaModerationState::Rejected,
        };

        $comment->update([
            'moderation_state' => $state,
            'moderated_by_id' => $moderator->id,
            'moderated_at' => now(),
            'moderation_notes' => $notes,
        ]);

        $this->resolveOpenFlags(ContentFlagTargetType::ReportComment, $comment->id, $moderator);

        $this->audit->record(
            'moderation.comment.'.$decision->value,
            ReportComment::class,
            (string) $comment->id,
            $before,
            ['moderation_state' => $state->value, 'notes' => $notes],
            actor: $moderator,
        );

        return $comment->fresh(['report', 'author']);
    }

    public function flagTarget(
        User $reporter,
        ContentFlagTargetType $targetType,
        int $targetId,
        ContentFlagReason $reason,
        ?string $details = null,
    ): ContentFlag {
        $this->assertFlaggableTarget($targetType, $targetId);

        $existing = ContentFlag::query()
            ->where('reporter_id', $reporter->id)
            ->where('target_type', $targetType)
            ->where('target_id', $targetId)
            ->where('status', ContentFlagStatus::Open)
            ->first();

        if ($existing !== null) {
            throw ValidationException::withMessages([
                'target' => ['You have already flagged this content.'],
            ]);
        }

        $flag = ContentFlag::query()->create([
            'reporter_id' => $reporter->id,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'reason' => $reason,
            'details' => $details !== null ? trim($details) : null,
            'status' => ContentFlagStatus::Open,
        ]);

        $this->markTargetFlagged($targetType, $targetId);

        return $flag;
    }

    private function assertFlaggableTarget(ContentFlagTargetType $targetType, int $targetId): void
    {
        $exists = match ($targetType) {
            ContentFlagTargetType::ReportComment => ReportComment::query()->whereKey($targetId)->exists(),
            ContentFlagTargetType::ReportMedia => ReportMedia::query()->whereKey($targetId)->exists(),
            ContentFlagTargetType::Report => Report::query()->whereKey($targetId)->exists(),
        };

        if (! $exists) {
            throw ValidationException::withMessages([
                'target' => ['The selected content could not be found.'],
            ]);
        }
    }

    private function markTargetFlagged(ContentFlagTargetType $targetType, int $targetId): void
    {
        match ($targetType) {
            ContentFlagTargetType::ReportComment => ReportComment::query()
                ->whereKey($targetId)
                ->whereNot('moderation_state', MediaModerationState::Rejected)
                ->update(['moderation_state' => MediaModerationState::Flagged]),
            ContentFlagTargetType::ReportMedia => ReportMedia::query()
                ->whereKey($targetId)
                ->whereNot('moderation_state', MediaModerationState::Rejected)
                ->update(['moderation_state' => MediaModerationState::Flagged]),
            ContentFlagTargetType::Report => null,
        };
    }

    private function resolveOpenFlags(
        ContentFlagTargetType $targetType,
        int $targetId,
        User $moderator,
    ): void {
        ContentFlag::query()
            ->where('target_type', $targetType)
            ->where('target_id', $targetId)
            ->where('status', ContentFlagStatus::Open)
            ->update([
                'status' => ContentFlagStatus::Resolved,
                'resolved_by_id' => $moderator->id,
                'resolved_at' => now(),
            ]);
    }
}
