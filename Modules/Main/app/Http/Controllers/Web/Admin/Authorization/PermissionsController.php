<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Authorization;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Schema;
use Modules\Main\Http\Controllers\Services\PermissionsServices;
use Modules\Main\Http\Requests\Admin\NewPermissionRequest;
use Modules\Main\Http\Requests\Admin\NewUserRequest;
use Modules\Main\Http\Requests\Admin\UpdatePermissionRequest;
use Modules\Main\Models\Permission;
use Modules\Main\Services\Facade\WebResponse;

class PermissionsController extends Controller implements HasMiddleware
{
    public function __construct(public PermissionsServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:permission-read'),
            new Middleware('can:permission-create', only: ['create', 'store']),
            new Middleware('can:permission-edit', only: ['edit', 'update']),
            new Middleware('can:permission-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllPermissions();
        $permissions=$results->data;
        return view('main::pages.admin.permissions.index', compact('permissions'));
    }


    public function create()
    {
        return view('main::pages.admin.permissions.create');
    }


    public function store(NewPermissionRequest $request)
    {
        $result = $this->services->registerPermission($request->validated());
        cache()->forget('allPermissionsGates');
        cache()->forever('allPermissionsGates', Permission::query()->pluck('title'));
        return WebResponse::byResult($result, 'admin.permissions.edit')->routeParams($result->data)->go();
    }


    public function show(Permission $permission)
    {
        abort (404);
    }


    public function edit(Permission $permission)
    {
        return view('main::pages.admin.permissions.edit', compact('permission'));
    }


    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        $result = $this->services->changePermission($request->validated(), $permission);
        return WebResponse::redirect()->byResult($result, 'admin.permissions.edit')->routeParams($result->data)->go();
    }

    public function destroy(Permission $permission)
    {
        $result = $this->services->destroyPermission($permission);
        return WebResponse::redirect()->byResult($result, 'admin.permissions.index')->go();
    }


}
