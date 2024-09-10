<?php

namespace Modules\Main\Http\Controllers\Api\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Main\Http\Controllers\Services\UsersServices;
use Modules\Main\Http\Requests\Admin\NewUserApiRequest;
use Modules\Main\Http\Requests\Admin\UpdateUserApiRequest;
use Modules\Main\Services\Facade\apiResponse;
use Modules\Main\Transformers\Users\UserResource;
use Modules\Main\Transformers\Users\UsersResourceCollection;

class UsersController extends Controller
{
    public function __construct(public UsersServices $services)
    {
    }

    public function index()
    {
        return apiResponse::response()->appendData((new UsersResourceCollection(User::paginate())))->statusCode(200)->statusMessage(200)->reply();
    }



    public function store(NewUserApiRequest $request)
    {
        $result=$this->services->registerUser($request->validated());
        $result->data=new UserResource($result->data);
        return apiResponse::response()->byResult($result)->reply();
    }


    public function show(User $user)
    {
        return apiResponse::response()->appendData((new UserResource($user)))->statusCode(200)->statusMessage(200)->reply();
    }


    public function update(UpdateUserApiRequest $request,User $user)
    {
        $result=$this->services->changeUser($user,$request->validated());;
        $result->data=new UserResource($result->data);
        return apiResponse::response()->byResult($result)->reply();
    }


    public function destroy(User $user)
    {
        $result=$this->services->destroyUser($user);;
        return apiResponse::response()->byResult($result)->reply();
    }
}
