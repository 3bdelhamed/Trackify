<?php

declare(strict_types=1);

namespace App\Enums;

enum WorkMode: string
{
    case REMOTE = 'remote';
    case HYBRID = 'hybrid';
    case ON_SITE = 'on_site';
}
