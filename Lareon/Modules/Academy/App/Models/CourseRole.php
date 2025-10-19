<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseRole extends Model
{
    protected $table = 'academy_course_role';

    public $timestamps=false;

    protected $fillable = ['role_id','course_id'];
}
