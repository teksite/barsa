<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Courses;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Logic\CourseLogic;
use Teksite\Lareon\Facade\WebResponse;

class CoursesTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CourseLogic $logic)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.course.delete'),
            new Middleware('can:admin.course.trash', only: ['prune', 'flush']),

        ];
    }

    public function index()
    {
        $courses = $this->logic->getTrashes()->result;
        return view('academy::admin.pages.courses.trash', compact('courses'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.academy.courses.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.academy.courses.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.academy.courses.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.academy.courses.index'))->go();
    }

}
