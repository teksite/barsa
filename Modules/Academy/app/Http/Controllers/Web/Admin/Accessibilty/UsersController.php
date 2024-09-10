<?php

namespace Modules\Academy\Http\Controllers\Web\Admin\Accessibilty;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Academy\Http\Controllers\Services\AccessibilityServices;
use Modules\Academy\Http\Requests\Admin\UsersAccessRequest;
use Modules\Main\Http\Controllers\Services\UsersServices;
use Modules\Main\Services\Facade\WebResponse;

class UsersController extends Controller implements HasMiddleware
{
    public function __construct(public AccessibilityServices $services )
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
        $result=(new UsersServices())->getAllUsers();
        $users=$result->data;
        return view('academy::pages.admin.accessibility.users.index',compact('users'));
    }



    public function edit(User $user)
    {
        return view('academy::pages.admin.accessibility.users.edit',compact('user'));
    }


    public function update(UsersAccessRequest $request, User $user): RedirectResponse
    {
        $result = $this->services->changeUserAccess($request->validated() ,$user);
        return WebResponse::redirect()->byResult($result, 'admin.courses.users.edit')->routeParams($user)->go();
    }

}
