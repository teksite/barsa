<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;


class EpisodeRelative extends Pivot
{
    public $timestamps=false;
    protected $table='episode_relatives';

    protected $fillable = ['episode_id','model_id','model_type'];
}
