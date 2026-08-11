<?php

namespace App\Services\Rewards;

use App\Enums\XpAction;
use App\Models\User;
use App\Models\XpLedgerEntry;
use Illuminate\Support\Facades\DB;

final class XpService
{
    public function __construct(
        private readonly LevelService $levels,
    ) {}

    public function award(
        User $user,
        XpAction $action,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $idempotencyKey = null,
    ): ?XpLedgerEntry {
        $amount = (int) config("citygen.xp.{$action->value}", 0);

        if ($amount <= 0) {
            return null;
        }

        if ($idempotencyKey !== null) {
            $existing = XpLedgerEntry::query()
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing !== null) {
                return $existing;
            }
        }

        if ($this->exceedsDailyCap($user, $amount)) {
            return null;
        }

        return XpLedgerEntry::query()->create([
            'user_id' => $user->id,
            'action' => $action,
            'amount' => $amount,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'idempotency_key' => $idempotencyKey,
            'created_at' => now(),
        ]);
    }

    public function totalXp(User $user): int
    {
        return (int) XpLedgerEntry::query()
            ->where('user_id', $user->id)
            ->sum('amount');
    }

    /**
     * @return array{
     *     number: int,
     *     name: string,
     *     xp: int,
     *     xp_to_next: int,
     *     progress: float,
     *     total_xp: int
     * }
     */
    public function levelSummary(User $user): array
    {
        return $this->levels->resolveForTotalXp($this->totalXp($user));
    }

    public function amountFor(XpAction $action): int
    {
        return (int) config("citygen.xp.{$action->value}", 0);
    }

    private function exceedsDailyCap(User $user, int $amount): bool
    {
        $cap = (int) config('citygen.xp.daily_cap', 0);

        if ($cap <= 0) {
            return false;
        }

        $earnedToday = (int) XpLedgerEntry::query()
            ->where('user_id', $user->id)
            ->where('created_at', '>=', now()->startOfDay())
            ->sum('amount');

        return ($earnedToday + $amount) > $cap;
    }
}
