<?php

namespace Modules\Main\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Main\Database\Factories\BatchFactory;

class Batch extends Model
{
    protected $table= 'job_batches';

}
