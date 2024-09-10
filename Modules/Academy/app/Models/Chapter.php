<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{

    protected $fillable = ['course_id', 'order', 'title',];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
