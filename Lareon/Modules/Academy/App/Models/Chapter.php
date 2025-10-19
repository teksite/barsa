<?php

namespace Lareon\Modules\Academy\App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $table = 'academy_course_chapters';

    protected $fillable = ['course_id', 'order', 'title','soft_delete'];

    public static function rulesForModel()
    {
        return [
            'chapters' =>'nullable|array',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
