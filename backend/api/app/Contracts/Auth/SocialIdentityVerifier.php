<?php

namespace App\Contracts\Auth;

interface SocialIdentityVerifier
{
    /**
     * @return array{provider_user_id: string, email: ?string, name: ?string}
     */
    public function verify(string $provider, string $idToken): array;
}
