<?php

namespace App\Services\Auth;

use App\Contracts\Auth\OtpSender;
use Illuminate\Support\Facades\Log;

final class LogOtpSender implements OtpSender
{
    public function send(string $phone, string $code): void
    {
        Log::info('CityGen OTP dispatched', [
            'phone' => $phone,
            'code' => $code,
        ]);
    }
}
