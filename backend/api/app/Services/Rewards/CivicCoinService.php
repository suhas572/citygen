<?php

namespace App\Services\Rewards;

use App\Models\CivicCoinAccount;
use App\Models\CivicCoinLedgerEntry;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CivicCoinService
{
    public function balance(User $user): int
    {
        return $this->accountFor($user)->balance;
    }

    public function credit(
        User $user,
        int $amount,
        string $reason,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $idempotencyKey = null,
    ): ?CivicCoinLedgerEntry {
        if ($amount <= 0) {
            return null;
        }

        if ($idempotencyKey !== null) {
            $existing = CivicCoinLedgerEntry::query()
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing !== null) {
                return $existing;
            }
        }

        return DB::transaction(function () use ($user, $amount, $reason, $referenceType, $referenceId, $idempotencyKey): CivicCoinLedgerEntry {
            $account = $this->accountFor($user);
            $account->increment('balance', $amount);

            return CivicCoinLedgerEntry::query()->create([
                'user_id' => $user->id,
                'amount' => $amount,
                'reason' => $reason,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'idempotency_key' => $idempotencyKey,
                'created_at' => now(),
            ]);
        });
    }

    private function accountFor(User $user): CivicCoinAccount
    {
        return CivicCoinAccount::query()->firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0],
        );
    }
}
