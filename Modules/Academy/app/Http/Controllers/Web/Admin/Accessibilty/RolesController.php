<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Accessibilty;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\AccessibilityServices;
use Modules\Academy\Http\Requests\Admin\UsersAccessRequest;
use Modules\Main\Http\Controllers\Services\RolesServices;
use Modules\Main\Http\Controllers\Services\UsersServices;
use Modules\Main\Models\Role;
use Modules\Main\Services\Facade\WebResponse;

class RolesController extends Controller implements HasMiddleware
{
    public function __construct(public AccessibilityServices $services)
    {
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:course-user-edit'),
        ];
    }

    public function index()
    {
        $result=(new RolesServices())->getAllRoles();
        $roles=$result->data;
        return view('academy::pages.admin.accessibility.roles.index',compact('roles'));
    }


    public function edit(Role $role)
    {
        return view('academy::pages.admin.accessibility.roles.edit',compact('role'));
    }


    public function update(UsersAccessRequest $request, Role $role): RedirectResponse
    {
        $result = $this->services->changeRoleAccess($request->validated() ,$role);
        return WebResponse::redirect()->byResult($result, 'admin.courses.roles.edit')->routeParams($role)->go();
    }
}
