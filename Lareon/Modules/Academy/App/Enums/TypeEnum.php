<?php

namespace Lareon\Modules\Academy\App\Enums;

enum TypeEnum: int
{
    case VIP = 1;
    case PUBLIC = 2;

    public function getName(): string
    {
        return match ($this) {
            self::VIP => 'vip',
            self::PUBLIC => 'public',
        };
    }
}
