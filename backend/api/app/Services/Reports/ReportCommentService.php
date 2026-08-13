<?php

namespace App\Services\Reports;

use App\Enums\MediaModerationState;
use App\Enums\XpAction;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\User;
use App\Services\Notifications\NotificationDispatcher;
use App\Services\Rewards\XpService;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

final class ReportCommentService
{
    private int $lastXpAwarded = 0;

    public function __construct(
        private readonly ReportService $reports,
        private readonly NotificationDispatcher $notifications,
        private readonly XpService $xp,
    ) {}

    public function lastXpAwarded(): int
    {
        return $this->lastXpAwarded;
    }

    /**
     * @return Collection<int, ReportComment>
     */
    public function listForReport(User $viewer, Report $report): Collection
    {
        $this->reports->findVisibleReport($viewer, $report);

        return $report->comments()
            ->with(['author.profile'])
            ->whereNull('parent_id')
            ->whereNotIn('moderation_state', [
                MediaModerationState::Rejected,
                MediaModerationState::Flagged,
            ])
            ->oldest()
            ->get();
    }

    public function create(User $author, Report $report, string $body): ReportComment
    {
        $this->reports->findVisibleReport($author, $report);
        $this->validateBody($body);

        $comment = ReportComment::query()->create([
            'report_id' => $report->id,
            'author_id' => $author->id,
            'body' => trim($body),
            'moderation_state' => MediaModerationState::Pending,
        ])->load(['author.profile']);

        $this->notifications->commentOnReport($comment);

        $entry = $this->xp->award(
            $author,
            XpAction::CommentCreated,
            'report_comment',
            $comment->id,
            "comment_created:{$comment->id}",
        );
        $this->lastXpAwarded = $entry?->amount ?? 0;

        return $comment;
    }

    public function update(User $author, ReportComment $comment, string $body): ReportComment
    {
        $this->assertAuthor($author, $comment);
        $this->validateBody($body);

        $comment->update(['body' => trim($body)]);

        return $comment->fresh(['author.profile']);
    }

    public function delete(User $author, ReportComment $comment): void
    {
        $this->assertAuthor($author, $comment);

        $comment->delete();
    }

    private function assertAuthor(User $author, ReportComment $comment): void
    {
        if ($comment->author_id !== $author->id) {
            throw ValidationException::withMessages([
                'comment' => ['You can only modify your own comments.'],
            ]);
        }
    }

    private function validateBody(string $body): void
    {
        $trimmed = trim($body);
        $maxLength = (int) config('citygen.comments.max_length', 1000);

        if ($trimmed === '') {
            throw ValidationException::withMessages([
                'body' => ['A comment cannot be empty.'],
            ]);
        }

        if (mb_strlen($trimmed) > $maxLength) {
            throw ValidationException::withMessages([
                'body' => ["Comments may not exceed {$maxLength} characters."],
            ]);
        }
    }
}
