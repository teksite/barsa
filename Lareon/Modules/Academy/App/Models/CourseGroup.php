<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseGroup extends Model
{
    protected $table = 'academy_groups';

    protected $fillable = ['title', 'body', 'icon', 'order'];

    public static function rules():array
    {
        return [
            'title' => 'required|string|unique:academy_groups,title',
            'body' => 'sometimes|nullable|string',
            'icon' => 'sometimes|nullable|string',
            'order' => 'sometimes|nullable|string',
        ];
    }
    public function courses()
    {
        return $this->hasMany(Course::class, 'group_id');
    }
}
