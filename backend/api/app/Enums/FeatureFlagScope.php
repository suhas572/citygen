<?php

namespace App\Enums;

enum FeatureFlagScope: string
{
    case Global = 'global';
    case Region = 'region';
}
