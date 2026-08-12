<?php

namespace App\Enums;

enum AdoptMembershipStatus: string
{
    case Active = 'active';
    case Abandoned = 'abandoned';
}
