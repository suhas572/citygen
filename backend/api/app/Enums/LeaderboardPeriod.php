<?php

namespace App\Enums;

enum LeaderboardPeriod: string
{
    case Week = 'week';
    case Month = 'month';
    case All = 'all';
}
