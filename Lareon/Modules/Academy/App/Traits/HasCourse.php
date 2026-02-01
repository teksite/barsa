<?php

namespace Lareon\Modules\Academy\App\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\CourseGroup;
use Teksite\Authorize\Models\Role;

trait HasCourse
{

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'academy_course_user');
    }


    public function ownedCourses(): \Illuminate\Database\Eloquent\Collection
    {
        $direct = $this->courses()->pluck('id');

        $viaRoleCourse = $this->roles()
            ->with('courses:id')
            ->get()
            ->pluck('courses')
            ->flatten()
            ->pluck('id');

        $viaRoleGroupCourse = $this->roles()
            ->with('courseGroups.courses:id,group_id')
            ->get()
            ->pluck('courseGroups')
            ->flatten()
            ->pluck('courses')
            ->flatten()
            ->pluck('id');

        $allCourseIds = $direct
            ->merge($viaRoleCourse)
            ->merge($viaRoleGroupCourse)
            ->unique();
        return Course::query()->whereIn('id', $allCourseIds)->get();

    }

    public function hasCourse(Course|null $course): bool
    {
        if (auth()->check() && auth()->user()->hasRole('administrator')) return true;
        return $course instanceof Course && in_array($course->id, $this->ownedCourses()->pluck('id')->toArray());
    }
}
