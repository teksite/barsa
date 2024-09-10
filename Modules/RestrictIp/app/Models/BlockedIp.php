<?php

namespace Modules\RestrictIp\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\RestrictIp\Database\Factories\BlockedIpFactory;

class BlockedIp extends Model
{

    protected $fillable = ['attempt', 'attempt_times', 'time','ip_address'];

}
