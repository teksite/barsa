<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Courses;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\CoursesServices;
use Modules\Academy\Http\Requests\Admin\NewCourseRequest;
use Modules\Academy\Http\Requests\Admin\UpdateCourseRequest;
use Modules\Academy\Models\Course;
use Modules\Main\Services\Facade\WebResponse;

class CoursesController extends Controller implements HasMiddleware
{
    public function __construct(public CoursesServices $services)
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
        $results = $this->services->getAllCourses();
        $courses = $results->data;

        $res = $this->services->trashesCount();
        $trashCount = $res->data;

        return view('academy::pages.admin.courses.index', compact('courses', 'trashCount'));
    }


    public function create()
    {
        return view('academy::pages.admin.courses.create');
    }


    public function store(NewCourseRequest $request): RedirectResponse
    {
        $result = $this->services->registerCourse($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.courses.edit')->routeParams($result->data)->go();
    }


    public function show(Course $course)
    {
        return redirect($course->path());
    }


    public function edit(Course $course)
    {
        return view('academy::pages.admin.courses.edit', compact('course'));
    }


    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $result = $this->services->changeCourse($request->validated(), $course);
        return WebResponse::redirect()->byResult($result, 'admin.courses.edit')->routeParams($course)->go();
    }


    public function destroy(Course $course)
    {
        $result = $this->services->destroyCourse($course);
        return WebResponse::redirect()->byResult($result, 'admin.courses.index')->go();
    }
}
