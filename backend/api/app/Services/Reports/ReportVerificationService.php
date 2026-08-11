<?php

namespace App\Services\Reports;

use App\Enums\ReportStatus;
use App\Enums\VerificationResponse;
use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\ReportVerification;
use App\Models\User;
use App\Enums\XpAction;
use App\Services\Notifications\NotificationDispatcher;
use App\Services\Badges\BadgeService;
use App\Services\Challenges\ChallengeService;
use App\Services\Reputation\ReputationService;
use App\Services\Rewards\XpService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ReportVerificationService
{
    private const PROXIMITY_RADIUS_METERS = 500;

    private int $lastXpAwarded = 0;

    public function __construct(
        private readonly ReportService $reports,
        private readonly ReportConfidenceService $confidence,
        private readonly NotificationDispatcher $notifications,
        private readonly XpService $xp,
        private readonly ReputationService $reputation,
        private readonly BadgeService $badges,
        private readonly ChallengeService $challenges,
    ) {}

    public function lastXpAwarded(): int
    {
        return $this->lastXpAwarded;
    }

    /**
     * @param  array{
     *     response: string,
     *     latitude?: float|null,
     *     longitude?: float|null
     * }  $payload
     */
    public function submit(User $verifier, Report $report, array $payload): ReportVerification
    {
        $this->reports->findVisibleReport($verifier, $report);

        if ($report->reporter_id === $verifier->id) {
            throw ValidationException::withMessages([
                'report' => ['You cannot verify your own report.'],
            ]);
        }

        if (! in_array($report->status, [
            ReportStatus::Reported,
            ReportStatus::NeedsVerification,
            ReportStatus::CommunityVerified,
        ], true)) {
            throw ValidationException::withMessages([
                'report' => ['This report cannot be verified.'],
            ]);
        }

        $response = VerificationResponse::from($payload['response']);

        if (isset($payload['latitude'], $payload['longitude'])) {
            $this->assertWithinProximity(
                (float) $payload['latitude'],
                (float) $payload['longitude'],
                $report,
            );
        }

        $verification = DB::transaction(function () use ($verifier, $report, $response, $payload): ReportVerification {
            return ReportVerification::query()->updateOrCreate(
                [
                    'report_id' => $report->id,
                    'verifier_id' => $verifier->id,
                ],
                [
                    'response' => $response,
                    'latitude' => $payload['latitude'] ?? null,
                    'longitude' => $payload['longitude'] ?? null,
                ],
            );
        });

        $report = $report->fresh(['category']);
        $this->recalculateReportStatus($report, $verifier);

        if ($response === VerificationResponse::StillThere) {
            $this->extendVerificationDueAt($report);
        }

        $this->confidence->recalculate($report->fresh(['category', 'media', 'verifications']));

        $this->notifications->verificationOnReport($report->fresh(), $verifier);

        $entry = $this->xp->award(
            $verifier,
            XpAction::VerificationSubmitted,
            'report_verification',
            $verification->id,
            "verification:{$report->id}:{$verifier->id}",
        );
        $this->lastXpAwarded = $entry?->amount ?? 0;
        $this->reputation->recalculate($verifier);

        $report->loadMissing('reporter');
        if ($report->reporter !== null) {
            $this->reputation->recalculate($report->reporter);
            $this->badges->evaluateAndAward($report->reporter);
        }

        $this->badges->evaluateAndAward($verifier);
        $this->challenges->recordVerification($verifier);

        return $verification;
    }

    public function confirmationCount(Report $report): int
    {
        return ReportVerification::query()
            ->where('report_id', $report->id)
            ->where('response', VerificationResponse::StillThere->value)
            ->count();
    }

    private function recalculateReportStatus(Report $report, User $actor): void
    {
        $confirmations = $this->confirmationCount($report);
        $threshold = (int) config('citygen.verification.community_threshold', 3);
        $previousStatus = $report->status;

        if ($confirmations >= $threshold) {
            $nextStatus = ReportStatus::CommunityVerified;
        } elseif ($confirmations > 0) {
            $nextStatus = ReportStatus::NeedsVerification;
        } else {
            $notThereCount = ReportVerification::query()
                ->where('report_id', $report->id)
                ->where('response', VerificationResponse::NotThere->value)
                ->count();

            $nextStatus = $notThereCount > 0
                ? ReportStatus::NeedsVerification
                : ReportStatus::Reported;
        }

        if ($previousStatus === $nextStatus) {
            return;
        }

        $report->update(['status' => $nextStatus]);

        ReportStatusHistory::query()->create([
            'report_id' => $report->id,
            'from_status' => $previousStatus,
            'to_status' => $nextStatus,
            'actor_id' => $actor->id,
            'note' => 'Status updated from community verification.',
        ]);
    }

    private function extendVerificationDueAt(Report $report): void
    {
        $interval = $report->category?->verification_interval_hours;

        if (! $interval) {
            return;
        }

        $report->update([
            'verification_due_at' => now()->addHours($interval),
        ]);
    }

    private function assertWithinProximity(
        float $latitude,
        float $longitude,
        Report $report,
    ): void {
        $distance = $this->distanceMeters(
            $latitude,
            $longitude,
            $report->latitude,
            $report->longitude,
        );

        if ($distance > self::PROXIMITY_RADIUS_METERS) {
            throw ValidationException::withMessages([
                'location' => ['You must be near the report to verify it.'],
            ]);
        }
    }

    private function distanceMeters(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2,
    ): float {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $latTo = deg2rad($lat2);
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
