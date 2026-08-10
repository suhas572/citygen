<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthAccountService;
use App\Services\Auth\AuthTokenService;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __invoke(
        LoginRequest $request,
        AuthAccountService $accounts,
        AuthTokenService $tokens,
    ): JsonResponse {
        $user = $accounts->loginWithEmail(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
        );

        return $tokens->issueTokenResponse(
            $user,
            $request->string('device_name', 'mobile')->toString(),
        );
    }
}
