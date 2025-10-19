<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseUser extends Model
{
    protected $table = 'academy_course_user';

    public $timestamps=false;

    protected $fillable = ['user_id','course_id'];
}
