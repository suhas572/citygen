<?php

namespace App\Enums;

enum SosEventType: string
{
    case Medical = 'medical';
    case Safety = 'safety';
    case Fire = 'fire';
    case Other = 'other';
}
