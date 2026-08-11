<?php

namespace App\Enums;

enum NotificationType: string
{
    case Comment = 'comment';
    case VerificationRequest = 'verification_request';
    case ReportUpdate = 'report_update';
    case Resolution = 'resolution';
    case Badge = 'badge';
    case NavigationHazard = 'navigation_hazard';
    case Challenge = 'challenge';
    case GovernmentUpdate = 'government_update';
    case SystemAnnouncement = 'system_announcement';
}
