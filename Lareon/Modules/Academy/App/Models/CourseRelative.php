<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseRelative extends Model
{
    protected $table = 'academy_course_relatives';

    public $timestamps=false;

    protected $fillable = ['course_id','model_id','model_type'];
}
