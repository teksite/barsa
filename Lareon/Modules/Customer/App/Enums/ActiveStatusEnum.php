<?php

namespace Lareon\Modules\Customer\App\Enums;

enum ActiveStatusEnum: int
{
    case NO_PAGE = 0;
    case HAS_PAGE = 1;


    public function getName(): string
    {
        return match ($this) {
            self::NO_PAGE => 'no page',
            self::HAS_PAGE => 'has page',
        };
    }
}
