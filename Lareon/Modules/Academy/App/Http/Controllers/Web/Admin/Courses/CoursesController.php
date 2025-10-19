<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Http\Requests\Admin\NewCourseRequest;
use Lareon\Modules\Academy\App\Http\Requests\Admin\UpdateCourseRequest;
use Lareon\Modules\Academy\App\Logic\CourseLogic;
use Lareon\Modules\Academy\App\Models\Course;
use Teksite\Lareon\Facade\WebResponse;

class CoursesController extends Controller implements HasMiddleware
{
    public function __construct(public CourseLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.course.read'),
            new Middleware('can:admin.course.create', only: ['create', 'store']),
            new Middleware('can:admin.course.edit', only: ['edit', 'update']),
            new Middleware('can:admin.course.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('academy::admin.pages.courses.index', compact('courses' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('academy::admin.pages.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewCourseRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.academy.courses.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return redirect($course->path());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('academy::admin.pages.courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $res = $this->logic->change($request->validated(), $course);
        return WebResponse::byResult($res, route('admin.academy.courses.edit', $course))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $res = $this->logic->delete($course);
        return WebResponse::byResult($res, route('admin.academy.courses.index'))->go();
    }
}
