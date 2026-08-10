<?php

namespace App\Services\Auth;

use App\Contracts\Auth\OtpSender;
use App\Models\OtpChallenge;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class OtpService
{
    public function __construct(private readonly OtpSender $sender) {}

    public function request(string $phone): void
    {
        $code = (string) random_int(100000, 999999);

        OtpChallenge::query()
            ->where('phone', $phone)
            ->whereNull('consumed_at')
            ->delete();

        OtpChallenge::query()->create([
            'phone' => $phone,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(config('citygen.auth.otp_ttl_minutes')),
        ]);

        $this->sender->send($phone, $code);
    }

    public function verify(string $phone, string $code): void
    {
        $challenge = OtpChallenge::query()
            ->where('phone', $phone)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if ($challenge === null) {
            throw ValidationException::withMessages([
                'code' => ['No active verification code for this phone number.'],
            ]);
        }

        if ($challenge->isExpired()) {
            throw ValidationException::withMessages([
                'code' => ['Verification code has expired.'],
            ]);
        }

        $maxAttempts = (int) config('citygen.auth.otp_max_attempts');

        if ($challenge->hasExceededAttempts($maxAttempts)) {
            throw ValidationException::withMessages([
                'code' => ['Too many invalid attempts. Request a new code.'],
            ]);
        }

        if (! Hash::check($code, $challenge->code_hash)) {
            $challenge->increment('attempts');

            throw ValidationException::withMessages([
                'code' => ['Invalid verification code.'],
            ]);
        }

        $challenge->forceFill(['consumed_at' => now()])->save();
    }
}
