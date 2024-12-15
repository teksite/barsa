<?php

namespace Modules\Academy\Models;

use Illuminate\Database\Eloquent\Model;

class CourseGroup extends Model
{
    protected $fillable = ['title' ,'body','icon','order'];

    public function courses()
    {
        return $this->hasMany(Course::class ,'group_id');
    }
}
