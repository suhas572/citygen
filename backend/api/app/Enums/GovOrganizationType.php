<?php

namespace App\Enums;

enum GovOrganizationType: string
{
    case Municipal = 'municipal';
    case Regional = 'regional';
    case State = 'state';
    case National = 'national';
    case Other = 'other';
}
