<?php

namespace App\Enums;

use App\Traits\EnumToArrayTrait;

enum StatusEnum: int
{
    use EnumToArrayTrait;
    case ACTIVE = 1;
    case SUSPENDED = 0;
}
