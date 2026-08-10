<?php

namespace App\Enums;

enum MediaModerationState: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Flagged = 'flagged';
}
