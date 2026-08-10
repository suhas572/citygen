<?php

namespace App\Enums;

enum ReportMediaType: string
{
    case Photo = 'photo';
    case Video = 'video';
    case Audio = 'audio';
}
