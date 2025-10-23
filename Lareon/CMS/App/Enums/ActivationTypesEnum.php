<?php

namespace Lareon\CMS\App\Enums;

enum ActivationTypesEnum: int
{
    case ACTIVATED = 1;
    case DEACTIVATED = 2;

    public function getName(): string
    {
        return match ($this) {
            self::ACTIVATED => 'activated',
            self::DEACTIVATED => 'deactivated',
        };
    }
}
