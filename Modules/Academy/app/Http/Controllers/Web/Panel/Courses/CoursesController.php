<?php

namespace Modules\Academy\Http\Controllers\Web\Panel\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoursesController extends Controller
{

    public function index()
    {
        $user = auth()->user()->load([
            'courses',
            'roles.courses',
            'roles.courseGroups.courses',
        ]);

        $courses = $user->courses;

        $roleCourses = $user->roles->flatMap(function ($role) {
            return $role->courses->merge(
                $role->courseGroups->flatMap(fn($group) => $group->courses)
            );
        });

        $courses = $courses->merge($roleCourses)->unique('id');

        return view('academy::pages.panel.courses.index', compact('courses'));
    }


}
