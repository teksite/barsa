<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class EpisodeRelative extends Model
{
    protected $table = 'academy_episode_relatives';

    public $timestamps=false;

    protected $fillable = ['episode_id','model_id','model_type'];
}
