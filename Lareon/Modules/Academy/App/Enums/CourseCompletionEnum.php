<?php

namespace Lareon\Modules\Academy\App\Enums;

enum CourseCompletionEnum: int
{
    case RECODING = 0;
    case COMPLETED = 1;

    public function getName(): string
    {
        return match ($this) {
            self::RECODING => 'recoding',
            self::COMPLETED => 'completed',
        };
    }
}
