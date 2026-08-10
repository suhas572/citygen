<?php

namespace App\Enums;

enum NavigationImpact: string
{
    case None = 'none';
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
}
