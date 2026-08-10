<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OtpRequestRequest;
use App\Http\Requests\Auth\OtpVerifyRequest;
use App\Services\Auth\AuthAccountService;
use App\Services\Auth\AuthTokenService;
use App\Services\Auth\OtpService;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class OtpController extends Controller
{
    public function request(OtpRequestRequest $request, OtpService $otp): JsonResponse
    {
        $otp->request($request->string('phone')->toString());

        return ApiResponse::success(message: 'Verification code sent.');
    }

    public function verify(
        OtpVerifyRequest $request,
        OtpService $otp,
        AuthAccountService $accounts,
        AuthTokenService $tokens,
    ): JsonResponse {
        $phone = $request->string('phone')->toString();
        $otp->verify($phone, $request->string('code')->toString());

        $user = $accounts->findOrCreatePhoneUser($phone);

        return $tokens->issueTokenResponse(
            $user,
            $request->string('device_name', 'mobile')->toString(),
        );
    }
}
