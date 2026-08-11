<?php

namespace App\Enums;

enum ChallengeCriteriaType: string
{
    case ReportsCount = 'reports_count';
    case VerificationsCount = 'verifications_count';
}
