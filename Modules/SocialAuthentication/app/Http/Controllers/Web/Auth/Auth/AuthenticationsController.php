<?php

namespace Modules\SocialAuthentication\Http\Controllers\Web\Auth\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Modules\Main\Http\Controllers\Services\UsersServices;

class AuthenticationsController extends Controller
{
    public function redirect(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:google,twitter,linkedin,github,gitlab,facebook'],
        ]);
        $type = $data['type'];

        return Socialite::driver($type)->redirect();

    }

    public function callback(Request $request)
    {
        $type = $request->get('type');
        if (!$type) return redirect('/login');

        try {
            $userData = Socialite::driver($type)->stateless()->user();
            $user = User::where('email', $userData->email)->first();
            if (!$user) {
                $inputs=[
                    'name'=>$userData->name ?? $userData->nickname,
                    'nickname'=>$userData->nickname ?? $userData->name,
                    'email'=>$userData->email ,
                    'phone' => $userData->phone ?? time(),
                    'avatar' => $userData->avatar,
                    'password'=>Str::random(),
                ];
                $result =(new UsersServices())->registerUser($inputs , true);
                $user =$result->data;
            }
            auth()->loginUsingId($user->id);
        } catch (\Exception  $e) {
            Log::error($e);
            return redirect()->route('login')->with('reply', ['type' => 'error',
                'message' => __('something is wrong, try again later or call site administrator') . '!!!'
            ]);
        }

        return redirect()->route('panel.index')->with('reply', [
            'type' => 'success',
            'message' => __('you are logged in successfully') . '!!!'
        ]);

    }
}
