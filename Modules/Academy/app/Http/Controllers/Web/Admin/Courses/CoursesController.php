<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Logics\CoursesLogic;
use Modules\Academy\Http\Requests\Admin\CourseRequest;
use Modules\Academy\Models\Course;
use Modules\Main\Services\Facade\WebResponse;

class CoursesController extends Controller implements HasMiddleware
{
    public function __construct(public CoursesLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:course-read'),
            new Middleware('can:course-create', only: ['create', 'store']),
            new Middleware('can:course-edit', only: ['edit', 'update']),
            new Middleware('can:course-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->logic->getAllCourses();
        $courses = $results->data;

        $res = $this->logic->trashesCount();
        $trashCount = $res->data;

        return view('academy::pages.admin.courses.index', compact('courses', 'trashCount'));
    }


    public function create()
    {
        return view('academy::pages.admin.courses.create');
    }


    public function store(CourseRequest $request)
    {
        $result = $this->logic->registerCourse($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.academy.courses.edit')->params($result->data)->go();
    }


    public function show(Course $course)
    {
        return redirect($course->path());
    }


    public function edit(Course $course)
    {
        return view('academy::pages.admin.courses.edit', compact('course'));
    }


    public function update(CourseRequest $request, Course $course)
    {
        $result = $this->logic->changeCourse($request->validated(), $course);
        return WebResponse::redirect()->byResult($result, 'admin.academy.courses.edit')->params($course)->go();
    }


    public function destroy(Course $course)
    {
        $result = $this->logic->destroyCourse($course);
        return WebResponse::redirect()->byResult($result, 'admin.academy.courses.index')->go();
    }
}
