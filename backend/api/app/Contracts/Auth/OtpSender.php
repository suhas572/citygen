<?php

namespace App\Contracts\Auth;

interface OtpSender
{
    public function send(string $phone, string $code): void;
}
