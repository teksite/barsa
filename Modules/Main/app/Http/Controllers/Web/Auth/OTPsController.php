<?php

namespace Modules\Main\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Modules\Main\Http\Controllers\Services\OtpService;
use Modules\Main\Http\Requests\Auth\SendOtpAjaxRequest;
use Modules\Main\Http\Requests\Auth\SendOtpRequest;
use Modules\Main\Services\Facade\apiResponse;

class OTPsController extends Controller implements HasMiddleware
{
    public function __construct(public OtpService $service)
    {
    }

    public static function middleware()
    {

    }

    public function send(SendOtpAjaxRequest $request)
    {
        if (!session()->has('login')) {
            return response()->json([
                'data' => [],
                'message' => ['user' => 'user can not be recognized'],
                'code' => 403,
                'result' => 'failed'
            ])->setStatusCode(403);
        }

        $loginData = session()->get('login');

        $userid = $loginData['id'];
        $remember = $loginData['remember'];
        $usage = $request->validated('usage');
        $via = $request->validated('via');
        $type = $request->validated('type');

        $user = User::query()->find($userid);

        $result = $this->service->sendOtp($user, $via, $type, $usage);

        return apiResponse::response()->byResult($result)->reply();

    }


}
