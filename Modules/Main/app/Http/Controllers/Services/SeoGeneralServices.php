<?php

namespace Modules\Main\Http\Controllers\Services;

use Illuminate\Support\Arr;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Illuminate\Support\Facades\File;
use Modules\Main\Models\SeoGeneral;


class SeoGeneralServices
{
    public function getGeneralSeo(string $type)
    {
        return app(ServiceWrapper::class)(fn() =>SeoGeneral::query()->firstOrCreate(['title' => $type],['value' => null ,'stance' => 'off']));
    }

    public function changeGeneralSeo(array $inputs)
    {
        return app(ServiceWrapper::class)(function () use ($inputs) {
            $general = SeoGeneral::query()->firstWhere('title',  $inputs['type']);
            $general->update([
                'stance'=>$inputs['stance'],
                'value'=>$inputs['web'],
            ]);
        });
    }

}
