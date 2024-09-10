<?php

namespace Modules\Main\Http\Controllers\Services;

use Illuminate\Support\Facades\Artisan;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Tag;
use Spatie\ResponseCache\Facades\ResponseCache;


class CachesServices
{
    public function saveCache(array $input): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => Artisan::call($input['type'] . ":cache"));
    }

    public function destroyCache(array $input)
    {
        if (in_array($input['type'], ['cache', 'view', 'config', 'route', 'event','optimize'])) {
            return app(ServiceWrapper::class)(fn() => Artisan::call($input['type'] . ":clear"));
        }
        if($input['type'] ===' response'){
            return app(ServiceWrapper::class)(fn() =>   ResponseCache::clear());

        }

    }

}
