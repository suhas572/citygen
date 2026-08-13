<?php

namespace App\Services\Security;

use App\Models\User;

final class TokenRevocationService
{
    public function revokeAllTokens(User $user): int
    {
        return $user->tokens()->delete();
    }

    public function revokeCurrentToken(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token !== null) {
            $token->delete();
        }
    }
}
