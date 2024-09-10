<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Groups;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\GroupsServices;
use Modules\Academy\Http\Requests\Admin\NewCourseGroupRequest;
use Modules\Academy\Http\Requests\Admin\UpdateCourseGroupRequest;
use Modules\Academy\Models\CourseGroup;
use Modules\Main\Services\Facade\WebResponse;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public GroupsServices $services)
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
        $results = $this->services->getAllGroups();
        $groups = $results->data;

        return view('academy::pages.admin.groups.index', compact('groups'));
    }


    public function create()
    {
        return redirect()->route('admin.courses.groups.index');
    }


    public function store(NewCourseGroupRequest $request): RedirectResponse
    {
        $result = $this->services->registerGroup($request->validated());
        return WebResponse::byResult($result, 'admin.courses.groups.index')->go();
    }


    public function show(CourseGroup $group)
    {
        abort(404);
    }


    public function edit(CourseGroup $group)
    {
        return view('academy::pages.admin.groups.edit', compact('group'));
    }


    public function update(UpdateCourseGroupRequest $request, CourseGroup $group): RedirectResponse
    {
        $result = $this->services->changeGroup($request->validated(), $group);
        return WebResponse::redirect()->byResult($result, 'admin.courses.groups.index')->routeParams($group)->go();
    }


    public function destroy(CourseGroup $group)
    {
        $result = $this->services->destroyGroup($group);
        return WebResponse::redirect()->byResult($result, 'admin.courses.groups.index')->go();
    }
}
