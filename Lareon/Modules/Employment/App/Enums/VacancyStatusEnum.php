<?php

namespace Lareon\Modules\Employment\App\Enums;

enum VacancyStatusEnum: int
{
    case OPENED = 1;
    case CLOSED = 2;
    case HIDDEN = 3;

    public function getName(): string
    {
        return match ($this) {
            self::OPENED => 'opened',
            self::CLOSED => 'closed',
            self::HIDDEN => 'hidden',
        };
    }
}
