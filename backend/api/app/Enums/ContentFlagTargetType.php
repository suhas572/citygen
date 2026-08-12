<?php

namespace App\Enums;

enum ContentFlagTargetType: string
{
    case ReportComment = 'report_comment';
    case ReportMedia = 'report_media';
    case Report = 'report';
}
