<?php

namespace Lareon\Modules\Craft\App\Http\Controllers\Web\Admin\PortfolioGroups;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Craft\App\Http\Controllers\Controller;
use Lareon\Modules\Craft\App\Http\Requests\Admin\NewPortfolioGroupRequest;
use Lareon\Modules\Craft\App\Http\Requests\Admin\UpdatePortfolioGroupRequest;
use Lareon\Modules\Craft\App\Logic\PortfolioGroupLogic;
use Lareon\Modules\Craft\App\Models\Group;
use Teksite\Lareon\Facade\WebResponse;

class GroupsController extends Controller implements HasMiddleware
{
    public function __construct(public PortfolioGroupLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.portfolio.read'),
            new Middleware('can:admin.portfolio.create', only: ['create', 'store']),
            new Middleware('can:admin.portfolio.edit', only: ['edit', 'update']),
            new Middleware('can:admin.portfolio.delete', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = $this->logic->get()->result;
        return view('craft::admin.pages.groups.index', compact('groups' ,));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('craft::admin.pages.groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewPortfolioGroupRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.craft.groups.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        return $group->path() ? redirect($group->path()) : abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group)
    {
        return view('craft::admin.pages.groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePortfolioGroupRequest $request, Group $group)
    {
        $res = $this->logic->change($request->validated(), $group);
        return WebResponse::byResult($res, route('admin.craft.groups.edit', $group))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        $res = $this->logic->delete($group);
        return WebResponse::byResult($res, route('admin.craft.groups.index'))->go();
    }
}
