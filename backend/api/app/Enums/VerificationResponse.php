<?php

namespace App\Enums;

enum VerificationResponse: string
{
    case StillThere = 'still_there';
    case NotThere = 'not_there';
}
