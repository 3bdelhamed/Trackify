<?php

declare(strict_types=1);

namespace App\Enums;

enum InterviewType: string
{
    case HR = 'hr';
    case TECHNICAL = 'technical';
    case BEHAVIORAL = 'behavioral';
    case ASSESSMENT = 'assessment';
    case FINAL = 'final';
}
