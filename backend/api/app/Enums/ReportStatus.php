<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Reported = 'reported';
    case NeedsVerification = 'needs_verification';
    case CommunityVerified = 'community_verified';
    case Resolved = 'resolved';
    case Expired = 'expired';
}
