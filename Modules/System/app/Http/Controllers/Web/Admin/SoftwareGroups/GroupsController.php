<?php

namespace Modules\System\Http\Controllers\Web\Admin\SoftwareGroups;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\System\Http\Controllers\Services\SoftwareGroupsServices;
use Modules\System\Http\Requests\Admin\NewSoftwareGroupRequest;
use Modules\System\Http\Requests\Admin\UpdateSoftwareGroupRequest;
use Modules\System\Models\SoftwareGroup;
use Modules\System\Models\Solution;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public SoftwareGroupsServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:software-read'),
            new Middleware('can:software-create', except: ['index']),
        ];
    }

    public function index(Solution $solution)
    {
        $results = $this->services->getAllGroups($solution);
        $groups = $results->data;

        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;

        return view('system::pages.admin.software_groups.index', compact('solution','groups', 'trashCount'));
    }


    public function create(Solution $solution)
    {
        return redirect()->route('admin.solutions.groups.index',$solution);
    }


    public function store(NewSoftwareGroupRequest $request ,Solution $solution): RedirectResponse
    {
        $result = $this->services->registerGroup($request->validated() , $solution);
        return WebResponse::byResult($result, 'admin.solutions.groups.index')->routeParams($solution)->go();
    }


    public function show(Solution $solution)
    {
        return $solution->path();
    }


    public function edit(Solution $solution , SoftwareGroup $group)
    {
        return view('system::pages.admin.software_groups.edit', compact('solution' ,'group'));
    }


    public function update(UpdateSoftwareGroupRequest $request, Solution $solution , SoftwareGroup $group): RedirectResponse
    {
        $result = $this->services->changeGroup($request->validated(), $group);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.groups.edit')->routeParams([$solution , $group])->go();
    }


    public function destroy(Solution $solution , SoftwareGroup $group)
    {
        $result = $this->services->destroyGroup($group);

        return WebResponse::redirect()->byResult($result, 'admin.solutions.groups.index')->routeParams($solution)->go();
    }
}
