<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\UsersServices;
use Modules\Main\Http\Requests\Admin\NewUserRequest;
use Modules\Main\Http\Requests\Admin\UpdateUserRequest;
use Modules\Main\Models\Permission;
use Modules\Main\Models\Role;
use Modules\Main\Services\Facade\WebResponse;

class UsersController extends Controller
{
    public function __construct(public UsersServices $usersServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:user-read'),
            new Middleware('can:user-create', only: ['create', 'store']),
            new Middleware('can:user-edit', only: ['edit', 'update']),
            new Middleware('can:user-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $res = $this->usersServices->getAllUsers();

        $users = $res->data;

        return view('main::pages.admin.users.index', compact('users'));
    }


    public function create()
    {
        return view('main::pages.admin.users.create');
    }


    public function store(NewUserRequest $request)
    {
        $result = $this->usersServices->registerUser($request->validated());
        return WebResponse::byResult($result, 'admin.users.edit')->routeParams($result->data)->go();
    }


    public function show(User $user)
    {
        return view('main::show');
    }


    public function edit(User $user)
    {
        $roles=Role::query()->get(['id','title']);
        $permissions=Permission::query()->get(['id','title']);
        return view('main::pages.admin.users.edit', compact('user','roles','permissions'));
    }


    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $result = $this->usersServices->changeUser($request->validated(), $user);
        return WebResponse::redirect()->byResult($result, 'admin.users.edit')->routeParams($result->data)->go();
    }

    public function destroy(User $user)
    {
        $result = $this->usersServices->destroyUser($user);
        return WebResponse::redirect()->byResult($result, 'admin.users.index')->go();

    }

}
