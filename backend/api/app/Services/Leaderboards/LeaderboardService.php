<?php

namespace App\Services\Leaderboards;

use App\Enums\LeaderboardPeriod;
use App\Models\User;
use App\Models\XpLedgerEntry;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class LeaderboardService
{
    /**
     * @return array{
     *     period: string,
     *     entries: list<array{
     *         rank: int,
     *         display_name: string,
     *         xp: int,
     *         is_current_user: bool
     *     }>,
     *     current_user_rank: int|null
     * }
     */
    public function board(User $viewer, LeaderboardPeriod $period): array
    {
        $limit = (int) config('citygen.leaderboard.limit', 50);
        $totals = $this->xpTotals($period, $limit);
        $entries = $this->formatEntries($totals, $viewer);

        return [
            'period' => $period->value,
            'entries' => $entries,
            'current_user_rank' => $this->rankForUser($viewer, $period),
        ];
    }

    public function rankForUser(User $user, LeaderboardPeriod $period = LeaderboardPeriod::Week): ?int
    {
        $userXp = $this->userXpInPeriod($user, $period);

        if ($userXp <= 0) {
            return null;
        }

        $higherCount = (int) DB::table('xp_ledger')
            ->select('user_id')
            ->when($period !== LeaderboardPeriod::All, function ($query) use ($period): void {
                $query->where('created_at', '>=', $this->periodStart($period));
            })
            ->groupBy('user_id')
            ->havingRaw('SUM(amount) > ?', [$userXp])
            ->get()
            ->count();

        return $higherCount + 1;
    }

    /**
     * @return Collection<int, object{user_id: int, xp_total: int}>
     */
    private function xpTotals(LeaderboardPeriod $period, int $limit): Collection
    {
        return XpLedgerEntry::query()
            ->select('user_id')
            ->selectRaw('SUM(amount) as xp_total')
            ->when($period !== LeaderboardPeriod::All, function ($query) use ($period): void {
                $query->where('created_at', '>=', $this->periodStart($period));
            })
            ->groupBy('user_id')
            ->orderByDesc('xp_total')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  Collection<int, object{user_id: int, xp_total: int}>  $totals
     * @return list<array{
     *     rank: int,
     *     display_name: string,
     *     xp: int,
     *     is_current_user: bool
     * }>
     */
    private function formatEntries(Collection $totals, User $viewer): array
    {
        if ($totals->isEmpty()) {
            return [];
        }

        $users = User::query()
            ->with('profile')
            ->whereIn('id', $totals->pluck('user_id'))
            ->get()
            ->keyBy('id');

        $entries = [];
        $rank = 1;

        foreach ($totals as $row) {
            $user = $users->get($row->user_id);

            if ($user === null) {
                continue;
            }

            $entries[] = [
                'rank' => $rank,
                'display_name' => $user->profile?->display_name ?? $user->name,
                'xp' => (int) $row->xp_total,
                'is_current_user' => $user->id === $viewer->id,
            ];

            $rank++;
        }

        return $entries;
    }

    private function userXpInPeriod(User $user, LeaderboardPeriod $period): int
    {
        return (int) XpLedgerEntry::query()
            ->where('user_id', $user->id)
            ->when($period !== LeaderboardPeriod::All, function ($query) use ($period): void {
                $query->where('created_at', '>=', $this->periodStart($period));
            })
            ->sum('amount');
    }

    private function periodStart(LeaderboardPeriod $period): Carbon
    {
        return match ($period) {
            LeaderboardPeriod::Week => now()->startOfWeek(),
            LeaderboardPeriod::Month => now()->startOfMonth(),
            LeaderboardPeriod::All => now()->subYears(100),
        };
    }
}
