<?php

namespace App\Enums;

enum XpAction: string
{
    case ReportCreated = 'report_created';
    case VerificationSubmitted = 'verification_submitted';
    case CommentCreated = 'comment_created';
}
