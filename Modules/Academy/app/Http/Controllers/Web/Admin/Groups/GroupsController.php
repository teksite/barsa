<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Groups;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Logics\CourseGroupsLogic;
use Modules\Academy\Http\Requests\Admin\GroupCourseRequest;
use Modules\Academy\Models\CourseGroup;
use Modules\Main\Services\Facade\WebResponse;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public CourseGroupsLogic $logic)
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
        $results = $this->logic->getAllGroups();
        $groups = $results->data;

        return view('academy::pages.admin.groups.index', compact('groups'));
    }


    public function create()
    {
        return redirect()->route('admin.academy.groups.index');
    }


    public function store(GroupCourseRequest $request)
    {
        $result = $this->logic->registerGroup($request->validated());
        return WebResponse::byResult($result, 'admin.academy.groups.index')->go();
    }


    public function show(CourseGroup $group)
    {
        abort(404);
    }


    public function edit(CourseGroup $group)
    {
        return view('academy::pages.admin.groups.edit', compact('group'));
    }


    public function update(GroupCourseRequest $request, CourseGroup $group)
    {
        $result = $this->logic->changeGroup($request->validated(), $group);
        return WebResponse::redirect()->byResult($result, 'admin.academy.groups.index')->params($group)->go();
    }


    public function destroy(CourseGroup $group)
    {
        $result = $this->logic->destroyGroup($group);
        return WebResponse::redirect()->byResult($result, 'admin.academy.groups.index')->go();
    }
}
