<?php

namespace App\Enums;

enum ContentFlagReason: string
{
    case Spam = 'spam';
    case Harassment = 'harassment';
    case Inappropriate = 'inappropriate';
    case Misinformation = 'misinformation';
    case Other = 'other';
}
