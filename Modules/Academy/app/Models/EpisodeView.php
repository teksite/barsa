<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class EpisodeView extends Pivot
{
    protected $table = 'episode_viewed_by_user';
    protected $fillable = ['user_id', 'episode_id', 'time', 'stance',];
}
