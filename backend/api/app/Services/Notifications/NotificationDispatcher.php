<?php

namespace App\Services\Notifications;

use App\Enums\NotificationType;
use App\Enums\VerificationResponse;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\User;

final class NotificationDispatcher
{
    public function __construct(
        private readonly NotificationService $notifications,
    ) {}

    public function commentOnReport(ReportComment $comment): void
    {
        $comment->loadMissing(['report.reporter', 'author.profile']);
        $report = $comment->report;
        $reporter = $report?->reporter;

        if ($report === null || $reporter === null || $reporter->id === $comment->author_id) {
            return;
        }

        $authorName = $comment->author?->profile?->display_name
            ?? $comment->author?->name
            ?? 'Someone';

        $this->notifications->notify(
            $reporter,
            NotificationType::Comment,
            'New comment on your report',
            "\"{$comment->body}\" — {$authorName}",
            [
                'report_uuid' => $report->uuid,
                'comment_uuid' => $comment->uuid,
            ],
        );
    }

    public function verificationOnReport(Report $report, User $verifier): void
    {
        $report->loadMissing('reporter');
        $reporter = $report->reporter;

        if ($reporter === null || $reporter->id === $verifier->id) {
            return;
        }

        $confirmations = $report->verifications()
            ->where('response', VerificationResponse::StillThere->value)
            ->count();

        $this->notifications->notify(
            $reporter,
            NotificationType::ReportUpdate,
            'Your report was confirmed',
            "{$confirmations} people confirmed",
            [
                'report_uuid' => $report->uuid,
            ],
        );
    }

    public function governmentUpdate(Report $report, string $title, string $body): void
    {
        $report->loadMissing('reporter');
        $reporter = $report->reporter;

        if ($reporter === null) {
            return;
        }

        $this->notifications->notify(
            $reporter,
            NotificationType::GovernmentUpdate,
            $title,
            $body,
            [
                'report_uuid' => $report->uuid,
            ],
        );
    }
}
