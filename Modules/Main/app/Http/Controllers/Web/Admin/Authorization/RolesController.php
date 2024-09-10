<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Authorization;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\RolesServices;
use Modules\Main\Http\Requests\Admin\NewRoleRequest;
use Modules\Main\Http\Requests\Admin\UpdateRoleRequest;
use Modules\Main\Models\Permission;
use Modules\Main\Models\Role;
use Modules\Main\Services\Facade\WebResponse;

class RolesController extends Controller
{
    public function __construct(public RolesServices $services)
    {
    }

    public function index()
    {
        $res = $this->services->getAllRoles();

        $roles = $res->data;

        return view('main::pages.admin.roles.index', compact('roles'));
    }


    public function create()
    {
        $permissions =Permission::query()->get(['id','title']);
        return view('main::pages.admin.roles.create',compact('permissions'));
    }


    public function store(NewRoleRequest $request)
    {
        $result = $this->services->registerRole($request->validated());

        return WebResponse::byResult($result, 'admin.roles.edit')->routeParams($result->data)->go();

    }


    public function show(Role $role)
    {
        abort (404);
    }


    public function edit(Role $role)
    {
        $permissions =Permission::query()->get(['id','title']);

        return view('main::pages.admin.roles.edit', compact('role' ,'permissions'));
    }


    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $result = $this->services->changeRole($request->validated(), $role);

        return WebResponse::redirect()->byResult($result, 'admin.roles.edit')->routeParams($result->data)->go();
    }

    public function destroy(Role $role)
    {

        $result = $this->services->destroyRole($role);

        return WebResponse::redirect()->byResult($result, 'admin.roles.index')->go();

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:role-read'),
            new Middleware('can:role-create', only: ['create', 'store']),
            new Middleware('can:role-edit', only: ['edit', 'update']),
            new Middleware('can:role-delete', only: ['destroy']),
        ];
    }
}
