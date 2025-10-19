<?php

namespace Lareon\Modules\Academy\App\Models;


use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Lareon\CMS\App\Models\User;

class UserCourse extends User
{
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    public function hasCourse(Course $course): bool
    {
        return in_array($course->id, $this->courses->pluck('id')->toArray()) || $this->roleHasCourse($course) || $this->roleHasCourseGroup($course->group);
    }
    public function roleHasCourse(Course $course): bool
    {
        $res = false;
        foreach ($this->roles as $role) {
            $res = in_array($course->id, $role->courses->pluck('id')->toArray());
            if ($res) break;
        }
        return $res;
    }
    public function roleHasCourseGroup(CourseGroup $group): bool
    {
        $res = false;
        foreach ($this->roles as $role) {
            $res = in_array($group->id, $role->courseGroups->pluck('id')->toArray());
            if ($res) break;
        }
        return $res;
    }
}
