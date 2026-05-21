<?php

declare(strict_types=1);

namespace App\Enums;

enum ApplicationStatus: string
{
    case WISHLIST = 'wishlist';
    case APPLIED = 'applied';
    case HR_SCREENING = 'hr_screening';
    case TECHNICAL_INTERVIEW = 'technical_interview';
    case ASSESSMENT = 'assessment';
    case FINAL_INTERVIEW = 'final_interview';
    case OFFER = 'offer';
    case REJECTED = 'rejected';
    case ACCEPTED = 'accepted';
}
