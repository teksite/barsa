<?php

namespace Modules\Academy\Http\Controllers\Web\Panel\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CoursesController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $courses = $user->courses;
        foreach ($user->roles as $role) {
            $courses = $courses->merge($role->courses)->unique();
        }
        return view('academy::pages.panel.courses.index', compact('courses'));
    }
}
