<?php

namespace App\Services\Ai;

use App\Models\Report;
use App\Models\ReportCategory;
use App\Services\Platform\FeatureFlagService;
use App\Services\Reports\DuplicateReportDetector;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AiAssistService
{
    public function __construct(
        private readonly FeatureFlagService $flags,
        private readonly DuplicateReportDetector $duplicates,
    ) {}

    public function isEnabled(): bool
    {
        return $this->flags->isEnabled('ai');
    }

    public function assertEnabled(): void
    {
        if (! $this->isEnabled()) {
            throw ValidationException::withMessages([
                'ai' => ['AI enhancements are not enabled for this city.'],
            ]);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function suggestCategory(string $description): ?array
    {
        $this->assertEnabled();

        $normalized = Str::lower(trim($description));

        if ($normalized === '') {
            return null;
        }

        $keywords = config('citygen.ai.category_keywords', []);
        $bestSlug = null;
        $bestScore = 0;
        $matched = [];

        foreach ($keywords as $slug => $terms) {
            $score = 0;

            foreach ($terms as $term) {
                if (str_contains($normalized, Str::lower($term))) {
                    $score++;
                    $matched[] = $term;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestSlug = $slug;
            }
        }

        if ($bestSlug === null || $bestScore === 0) {
            return null;
        }

        $category = ReportCategory::query()
            ->availableForClient()
            ->where('slug', $bestSlug)
            ->first();

        if ($category === null) {
            return null;
        }

        $confidence = min(0.95, 0.45 + ($bestScore * 0.15));

        return [
            'category_slug' => $category->slug,
            'category_name' => $category->name,
            'confidence' => round($confidence, 2),
            'matched_terms' => array_values(array_unique($matched)),
            'explanation' => 'Matched keywords in your description.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function duplicateAnalysis(
        string $categorySlug,
        float $latitude,
        float $longitude,
        ?string $description = null,
    ): array {
        $this->assertEnabled();

        $candidates = $this->duplicates->findCandidates(
            $categorySlug,
            $latitude,
            $longitude,
        );

        $analysis = $candidates->map(function (Report $report) use ($description): array {
            $risk = $this->duplicateRiskScore($report, $description);

            return [
                'report_uuid' => $report->uuid,
                'ai_risk_score' => $risk,
                'reason' => $risk >= 70
                    ? 'Very similar location and timing.'
                    : 'Nearby report in the same category.',
            ];
        })->values();

        $topRisk = $analysis->max('ai_risk_score') ?? 0;

        return [
            'has_duplicates' => $candidates->isNotEmpty(),
            'ai_duplicate_risk' => $topRisk,
            'candidates' => $analysis,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function moderationHint(string $content, string $targetType = 'comment'): array
    {
        $this->assertEnabled();

        $normalized = Str::lower(trim($content));
        $flags = [];
        $risk = 10;

        if ($normalized === '') {
            $flags[] = 'empty_content';
            $risk = 80;
        }

        if (strlen($normalized) < 4) {
            $flags[] = 'very_short';
            $risk = max($risk, 55);
        }

        foreach (config('citygen.ai.moderation_terms', []) as $term) {
            if (str_contains($normalized, Str::lower($term))) {
                $flags[] = 'flagged_language';
                $risk = max($risk, 85);
                break;
            }
        }

        if (preg_match('/(https?:\/\/|www\.)/i', $content) === 1) {
            $flags[] = 'contains_link';
            $risk = max($risk, 60);
        }

        $suggestion = match (true) {
            in_array('flagged_language', $flags, true) => 'Review for abusive language.',
            in_array('contains_link', $flags, true) => 'Verify link safety before approving.',
            in_array('very_short', $flags, true) => 'Low context — consider requesting detail.',
            default => 'No strong moderation signals detected.',
        };

        return [
            'target_type' => $targetType,
            'risk_score' => $risk,
            'flags' => array_values(array_unique($flags)),
            'suggestion' => $suggestion,
        ];
    }

    private function duplicateRiskScore(Report $report, ?string $description): int
    {
        $base = 55;

        if ($description === null || trim($description) === '') {
            return $base;
        }

        $reportText = Str::lower(trim((string) $report->description));

        if ($reportText === '') {
            return $base + 10;
        }

        $inputWords = collect(preg_split('/\s+/', Str::lower(trim($description))) ?? [])
            ->filter(fn (string $word): bool => strlen($word) >= 4)
            ->unique()
            ->values();

        $overlap = $inputWords->filter(
            fn (string $word): bool => str_contains($reportText, $word),
        )->count();

        return min(95, $base + ($overlap * 12));
    }
}
