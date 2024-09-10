<?php

namespace Modules\Main\Http\Controllers\Web\Client\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UsersController extends Controller
{

    public function show(User $user)
    {
        return view('pages.users.show');
    }
}
