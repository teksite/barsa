<?php

namespace Modules\Captcha\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Captcha\Action\Facade\Captcha;

class CaptchaController extends Controller
{
    public function getCaptcha(Captcha $captcha, string $config = 'default')
    {
        if (ob_get_contents()) {
            ob_clean();
        }

        return Captcha::create($config);
    }

    public function show()
    {

    }

    public function reload(Request $request , $config = 'math')
    {
        if (ob_get_contents()) {
            ob_clean();
        }

        return response()->json([
            'message'=>'success',
            'data'=>Captcha::src($config),
            'code'=>200
        ])->setStatusCode(200);
    }
}
