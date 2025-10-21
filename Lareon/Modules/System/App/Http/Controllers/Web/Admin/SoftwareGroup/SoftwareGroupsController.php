<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Admin\SoftwareGroup;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Http\Requests\Admin\NewGroupRequest;
use Lareon\Modules\System\App\Http\Requests\Admin\NewSoftwareRequest;
use Lareon\Modules\System\App\Http\Requests\Admin\UpdateGroupRequest;
use Lareon\Modules\System\App\Http\Requests\Admin\UpdateSoftwareRequest;
use Lareon\Modules\System\App\Logic\GroupLogic;
use Lareon\Modules\System\App\Logic\SoftwareLogic;
use Lareon\Modules\System\App\Models\Software;
use Lareon\Modules\System\App\Models\SoftwareGroup;
use Lareon\Modules\System\App\Models\Solution;
use Teksite\Lareon\Facade\WebResponse;

class SoftwareGroupsController extends Controller implements HasMiddleware
{
    public function __construct(public GroupLogic $logic)
{
}

    public static function middleware(): array
{
    return [
        new Middleware('can:admin.software.read'),
        new Middleware('can:admin.software.create', only: ['create', 'store']),
        new Middleware('can:admin.software.edit', only: ['edit', 'update']),
        new Middleware('can:admin.software.delete', only: ['destroy']),
    ];
}

    /**
     * Display a listing of the resource.
     */
    public function index(Solution $solution)
{
    $groups = $this->logic->getBySolution($solution)->result;

    return view('system::admin.pages.groups.index', compact('solution','groups'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(Solution $solution)
{
    return redirect()->action('Admin\SoftwareGroup\SoftwareGroupsController@index', $solution);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewGroupRequest $request, Solution $solution)
{
    $res = $this->logic->registerBySolution($request->validated() , $solution);
    return WebResponse::byResult($res, route('admin.system.solutions.groups.index', $solution))->go();
}

    /**
     * Display the specified resource.
     */
    public function show(Solution $solution, SoftwareGroup $group)
{
    return redirect($solution->path());
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Solution $solution, SoftwareGroup $group)
{

    return view('system::admin.pages.groups.edit', compact('solution','group','solution'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, Solution $solution, SoftwareGroup $group)
{
    $res = $this->logic->change($request->validated(), $group);
    return WebResponse::byResult($res, route('admin.system.solutions.groups.edit', [$solution, $group]))->go();
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Solution $solution,SoftwareGroup $group)
{
    $res = $this->logic->delete($group);
    return WebResponse::byResult($res, route('admin.system.solutions.groups.index',$solution))->go();
}
}
