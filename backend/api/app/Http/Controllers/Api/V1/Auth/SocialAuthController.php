<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\AuthProviderType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SocialAuthRequest;
use App\Services\Auth\AuthAccountService;
use App\Services\Auth\AuthTokenService;
use App\Services\Auth\SocialIdentityVerifierService;
use Illuminate\Http\JsonResponse;

class SocialAuthController extends Controller
{
    public function __invoke(
        string $provider,
        SocialAuthRequest $request,
        SocialIdentityVerifierService $verifier,
        AuthAccountService $accounts,
        AuthTokenService $tokens,
    ): JsonResponse {
        if (! in_array($provider, ['google', 'apple'], true)) {
            abort(404);
        }

        $identity = $verifier->verify($provider, $request->string('id_token')->toString());

        $user = $accounts->findOrCreateSocialUser(
            provider: AuthProviderType::from($provider),
            providerUserId: $identity['provider_user_id'],
            email: $identity['email'],
            name: $identity['name'],
        );

        return $tokens->issueTokenResponse(
            $user,
            $request->string('device_name', 'mobile')->toString(),
        );
    }
}
