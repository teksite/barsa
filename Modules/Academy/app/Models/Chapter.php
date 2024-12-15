<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chapter extends Model
{
    protected $table = 'course_chapters';
//    use SoftDeletes;
    protected $fillable = ['course_id', 'order', 'title','soft_delete'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
