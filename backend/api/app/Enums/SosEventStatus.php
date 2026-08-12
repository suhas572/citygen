<?php

namespace App\Enums;

enum SosEventStatus: string
{
    case Active = 'active';
    case Acknowledged = 'acknowledged';
    case Closed = 'closed';
}
