<?php

namespace Modules\Theme\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\Theme\Models\ThemeSetting;


class ThemeServices
{
     //use HasTrash;
     //const model = Module::class;

    public function changeThemeSetting(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {

            ThemeSetting::query()->updateOrCreate(
                ['key'=>'homepage_banners'],
                ['value'=>$inputs['banners'] ?? [] ,'stance'=>'on',]
            )->updateOrCreate(
                ['key'=>'homepage_customers'],
                ['value'=>$inputs['customers'] ?? [] ,'stance'=>'on',]
            )->updateOrCreate(
                ['key'=>'homepage_solutions'],
                ['value'=>$inputs['solutions'] ?? [] ,'stance'=>'on',]
            );


        });
    }

}
