<?php

namespace App\Enums;

enum AuthProviderType: string
{
    case Email = 'email';
    case Phone = 'phone';
    case Google = 'google';
    case Apple = 'apple';
}
