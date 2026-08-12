<?php

namespace App\Enums;

enum ModerationDecision: string
{
    case Approve = 'approve';
    case Reject = 'reject';
}
