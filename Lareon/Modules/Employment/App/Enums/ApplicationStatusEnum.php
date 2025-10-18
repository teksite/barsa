<?php

namespace Lareon\Modules\Employment\App\Enums;

enum ApplicationStatusEnum: int
{
    case PENDING = 1;
    case REJECTED = 2;
    case ACCEPTED = 3;
    case CONSIDERED = 4;

    public function getName(): string
    {
        return match ($this) {
            self::PENDING => 'pending',
            self::REJECTED => 'rejected',
            self::ACCEPTED => 'accepted',
            self::CONSIDERED => 'considered',
        };
    }

    public static function getValues(): array
    {
        return [
            1, 2, 3, 4
        ];
    }
}
