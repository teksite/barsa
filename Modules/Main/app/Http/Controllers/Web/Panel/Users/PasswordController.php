<?php

namespace Modules\Main\Http\Controllers\Web\Panel\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\UsersServices;
use Modules\Main\Http\Requests\Panel\UpdateUserPasswordRequest;
use Modules\Main\Http\Requests\Panel\UpdateUserRequest;
use Modules\Main\Services\Facade\WebResponse;

class PasswordController extends Controller
{
    public function __construct(public UsersServices $usersServices)
    {
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:client-edit'),
        ];
    }

    public function edit()
    {
        $user=auth()->user();
        return view('main::pages.panel.users.password', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserPasswordRequest $request): RedirectResponse
    {
        $result = $this->usersServices->changePassword($request->validated(), auth()->user());
        return WebResponse::redirect()->toRoute('login')->go();
    }
}
