<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseGroupRole extends Model
{
    protected $table = 'academy_group_role';

    public $timestamps=false;

    protected $fillable = ['role_id','group_id'];
}
