<?php

namespace Modules\Main\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Main\Http\Controllers\Services\OtpService;
use Modules\Main\Http\Requests\Auth\LoginViaOtpRequest;

class LoginByOTPsController extends Controller
{

    public function __construct(public OtpService $service)
    {
    }

    public function login(LoginViaOtpRequest $request)
    {
        if(!session()->has('login')) {
            return redirect()->route('login')->with('reply', [
                'type' => 'success',
                'message' => __('the user is not recognized, try again'),
            ]);
        }

        $loginData = session()->get('login');
        $userId = $loginData['id'];
        $remember = $loginData['remember'];

        $user = User::query()->find($userId);
        $usage = $request->validated('usage');
        $type = $request->validated('type');
        $code = $request->validated('sent_code');

        $result =$this->service->validateOtp($user ,$code , $type , $usage );
        if (isset($result->data['validation']) && $result->data['validation']) {
            auth()->login($user,$remember);
            $this->service->deleteTheOtp($user , $code);

            session()->forget('login');

            $request->session()->regenerate();


            return redirect('/')->with('reply', [
                'type' => 'success',
                'message' => __('you are logged in successfully'),
            ]);
        }

        return redirect()->back()->withErrors([
            'sent_code'=> __('wrong code')
        ]);

    }
}
