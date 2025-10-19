<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\CourseGroups;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Http\Requests\Admin\NewGroupRequest;
use Lareon\Modules\Academy\App\Http\Requests\Admin\UpdateGroupRequest;
use Lareon\Modules\Academy\App\Logic\CourseGroupLogic;
use Lareon\Modules\Academy\App\Models\CourseGroup;
use Teksite\Lareon\Facade\WebResponse;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public CourseGroupLogic $logic)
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
        $groups = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;
        return view('academy::admin.pages.groups.index', compact('groups' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->action($this->index());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewGroupRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.academy.groups.index'))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(CourseGroup $group)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseGroup $group)
    {
        return view('academy::admin.pages.groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, CourseGroup $group)
    {
        $res = $this->logic->change($request->validated(), $group);
        return WebResponse::byResult($res, route('admin.academy.groups.edit', $group))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseGroup $group)
    {
        $res = $this->logic->delete($group);
        return WebResponse::byResult($res, route('admin.academy.groups.index'))->go();
    }
}
