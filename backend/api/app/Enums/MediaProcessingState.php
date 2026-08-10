<?php

namespace App\Enums;

enum MediaProcessingState: string
{
    case Pending = 'pending';
    case Ready = 'ready';
    case Failed = 'failed';
}
