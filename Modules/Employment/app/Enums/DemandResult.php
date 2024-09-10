<?php

namespace Modules\Employment\Enums;

enum DemandResult: string
{
    case PENDING = 'pending';
    case ACCEPT = 'accepted';
    case REJECTED = 'rejected';
}
