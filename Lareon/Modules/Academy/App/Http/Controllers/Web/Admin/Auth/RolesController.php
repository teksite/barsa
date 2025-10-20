<?php

namespace Lareon\Modules\Academy\App\Http\Controllers\Web\Admin\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Academy\App\Http\Controllers\Controller;
use Lareon\Modules\Academy\App\Http\Requests\Admin\CourserRoleRequest;
use Lareon\Modules\Academy\App\Http\Requests\Admin\GroupRoleRequest;
use Lareon\Modules\Academy\App\Logic\AuthorizeLogic;
use Teksite\Authorize\Models\Role;
use Teksite\Lareon\Facade\WebResponse;

class RolesController extends Controller implements HasMiddleware
{

    public function __construct(public AuthorizeLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.course.access.read'),
            new Middleware('can:admin.course.access.create', only: ['create', 'store']),
            new Middleware('can:admin.course.access.edit', only: ['edit', 'update']),
            new Middleware('can:admin.course.access.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles=$this->logic->getRoles()->result;
        return view('academy::admin.pages.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('academy::admin.pages.roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourserRoleRequest $request, Role $role)
    {
        $res = $this->logic->chaneRoleAccess($role , $request->validated());
        return WebResponse::byResult($res, route('admin.academy.roles.edit', $role))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        abort(404);
    }
}
