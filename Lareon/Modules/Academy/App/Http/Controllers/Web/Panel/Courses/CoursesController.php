<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Panel\Courses;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Logic\CourseLogic;

class CoursesController extends Controller implements HasMiddleware
{
    public function __construct(public CourseLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:panel.course.read'),
            new Middleware('can:panel.course.create', only: ['create', 'store']),
            new Middleware('can:panel.course.edit', only: ['edit', 'update']),
            new Middleware('can:panel.course.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = $this->logic->ownedByUser()->result;
        return view('academy::panel.pages.courses.index', compact('courses'));
    }

}
