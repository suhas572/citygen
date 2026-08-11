<?php

namespace App\Enums;

enum ReputationTier: string
{
    case Newbie = 'newbie';
    case Reliable = 'reliable';
    case Trusted = 'trusted';
    case HighlyTrusted = 'highly_trusted';

    public function label(): string
    {
        return match ($this) {
            self::Newbie => 'New citizen',
            self::Reliable => 'Reliable',
            self::Trusted => 'Trusted',
            self::HighlyTrusted => 'Highly trusted',
        };
    }
}
