<?php

namespace Modules\SocialAuthentication\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Setting;
use Modules\Main\Traits\Trash\HasTrash;


class AuthenticationsSettingsServices
{
     //use HasTrash;
     //const model = Module::class;
    public function getSettingsType(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            return app(FetchServiceData::class)(fn()=> $this->getSocialAuthData($inputs['type']));
        });
    }

    public function changeSettingsType(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            return app(FetchServiceData::class)(function () use ($inputs) {
                Setting::query()->where('key', $inputs['type'].'_authentication')->update([
                    'value'=>json_encode(['client_id'=> $inputs['client_id'],'client_secret_key'=> $inputs['client_secret_key'],]),
                    'stance'=>$inputs['stance'],
                ]);
            });
        });
    }



    private function getSocialAuthData(string $type)
    {
        return  Setting::where('key', $type.'_authentication')->firstOrCreate(
            ['key' => $type.'_authentication'],
            [
                'value' => json_encode(['client_id'=>'','client_secret_key'=>'',]),
                'stance' =>'off'
             ]
        );
    }

}
