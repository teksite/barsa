<?php

namespace Modules\Captcha\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Captcha\Http\Requests\Admin\UpdateCaptchaSettingRequest;
use Modules\Main\Http\Controllers\Services\SettingsServices;
use Modules\Main\Services\Facade\WebResponse;

class SettingController extends Controller implements HasMiddleware
{
    public function __construct(public SettingsServices $settingsServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }

    public function edit()
    {
       $type=match(request()->captcha_type){
          'local'=>"local" ,
           default=>'google_v2'
       };
        $result = $this->settingsServices->getSetting('captcha_' .$type, true);
        $data = $result->data;

        return view('captcha::pages.admin.edit', compact('data'));
    }


    public function update(UpdateCaptchaSettingRequest $request): RedirectResponse
    {
        $key='captcha_'.$request->validated()['type'];
        $result = $this->settingsServices->updateSettings($request->validated() ,$key);
        return WebResponse::redirect()->byResult($result, 'admin.settings.captcha.edit')->routeParams(['captcha_type'=>$request->validated()['type']])->go();
    }


}
