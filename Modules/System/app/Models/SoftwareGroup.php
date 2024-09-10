<?php

namespace Modules\System\Models;

use Illuminate\Database\Eloquent\Model;


class SoftwareGroup extends Model
{

    protected $fillable = ['solution_id', 'title', 'body', 'featured_image', 'icon',];

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

    public function software()
    {
        return $this->hasMany(Software::class , 'group_id');
    }


}
