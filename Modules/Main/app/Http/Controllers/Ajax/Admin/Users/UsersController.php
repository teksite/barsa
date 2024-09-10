<?php

namespace Modules\Main\Http\Controllers\Ajax\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Modules\Main\Http\Controllers\Services\UsersServices;
use Modules\Main\Services\Facade\apiResponse;

class UsersController extends Controller
{
    public function __construct(public UsersServices $services)
    {
    }

    public function index(Request $request)
    {
        $validated=Validator::make($request->all() ,['title'=>'required|string'])->validate();
        $result = $this->services->fetchUsers($validated);
        return ApiResponse::response()->byResult($result)->reply();
    }
}
