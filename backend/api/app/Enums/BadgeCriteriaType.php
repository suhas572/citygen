<?php

namespace App\Enums;

enum BadgeCriteriaType: string
{
    case ReportsCount = 'reports_count';
    case VerificationsCount = 'verifications_count';
    case ConfirmationsReceived = 'confirmations_received';
    case ResolvedReports = 'resolved_reports';
    case LevelNumber = 'level_number';
}
