<?php

namespace Lareon\Modules\Theme\App\Http\Controllers\Api\V1\Admin\Users;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;
use Lareon\CMS\App\Http\Requests\Admin\UpdateUserApirRequest;
use Lareon\CMS\App\Http\Resources\UserResource;
use Lareon\CMS\App\Logic\UserLogic;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Theme\App\Http\Controllers\Controller;
use Teksite\Lareon\Facade\JsonResponse;

class UsersController extends Controller
{
    public function __construct(public UserLogic $logic)
    {

    }

    public function index()
    {
        abort(404);
    }



    public function store(/*UsersApiRequest*/Request $request)
    {
        App::setLocale('en'); // Force validation messages to be in English
        Config::set('app.locale', 'en');
        $validator=Validator::make($request->all(),[
            'token' => 'required|string',
            "name" => 'required|string',
            "email" => 'required|email|unique:users,email',
            "phone" => 'required|string|unique:users,phone',
        ]);
        if ($validator->fails()) {
            $errorsString = implode(", ", $validator->errors()->all());

            return response()->json(['message' => [$errorsString] ,'status'=>422, 'data'=>[], "result"=>"Unprocessable Content"], 422);
        }


        if(request()->get('token') != '$2y$10$XHmdRIr94RHi0iTwKSQAf.Ih3DmjWZBnv98AI5tCMg82zZbk646bi') {
            return response()->json(['message' => 'error in the token' ,'status'=>422, 'data'=>[], "result"=>"Unprocessable Content"], 422);
        }

        $inputs = array_merge($validator->validated() , ['password'=>$request->phone, 'email'=>strtolower($request->input('email'))]);
        $result=$this->logic->register($inputs);
       if($result->success){
           return response()->json([
               'message' => 'success',
               'status' => 201,
               'data' => $result->result ??  [],
           ])->setStatusCode(201);
       }else{
           return response()->json([
               'message' => 'failed',
               'status' =>500,
               'data' => [],
           ])->setStatusCode(500);
       }
    }


    public function show(User $user)
    {
        abort(404);
//        if(request()->get('token') != '$2y$10$XHmdRIr94RHi0iTwKSQAf.Ih3DmjWZBnv98AI5tCMg82zZbk646bi') abort(422);
//
//        return JsonResponse::response()->appendData((new UserResource($user)))->statusCode(200)->statusMessage(200)->reply();
    }


    public function update(UpdateUserApirRequest $request,User $user)
    {
        App::setLocale('en'); // Force validation messages to be in English
        Config::set('app.locale', 'en');
        if(request()->get('token') != '$2y$10$XHmdRIr94RHi0iTwKSQAf.Ih3DmjWZBnv98AI5tCMg82zZbk646bi') abort(422);

        $result=$this->logic->change($request->validated() ,$user);;
        return JsonResponse::response()->byResult($result)->reply();
    }


    public function destroy(User $user)
    {
        abort(404);
//        if(request()->get('token') != '$2y$10$XHmdRIr94RHi0iTwKSQAf.Ih3DmjWZBnv98AI5tCMg82zZbk646bi') abort(422);
//
//        $result=$this->logic->destroyUser($user);;
//        return JsonResponse::response()->byResult($result)->reply();
    }
}
