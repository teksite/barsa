<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;

class EpisodeRelative extends Model
{
    protected $table='course_episode_relative';
    public $timestamps=false;

    protected $fillable = ['episode_id','model_id','model_type'];


}
