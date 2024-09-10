<?php

namespace Modules\System\Http\Controllers\Services;

use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Traits\Trash\HasTrash;
use Modules\System\Models\Software;
use Modules\System\Models\SoftwareGroup;
use Modules\System\Models\Solution;


class SoftwareServices
{
    use HasTrash;
    const model = Software::class;

    public function getAllSoftware(Solution $solution)
    {
        return app(ServiceWrapper::class)(function () use ($solution) {
            return app(FetchServiceData::class)($solution->software() ,['title' ,'status']);
        });
    }

    public function registerSoftware(array $inputs , Solution $solution): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($solution, $inputs) {
            $software = $solution->software()->create($inputs);
            $software->saveTags($inputs['tags'] ?? null);
            $software->saveSeo($inputs);

            return $software;

        });
    }

    public function changeSoftware(array $inputs, Software $software)
    {
        return app(ServiceWrapper::class)(function () use ($inputs, $software) {
            $software->update($inputs);
            $software->saveTags($inputs['tags'] ?? null);
            $software->saveSeo($inputs);
            return $software;
        });
    }

    public function destroySoftware(Software $software)
    {
        return app(ServiceWrapper::class)(fn()=> $software->delete());
    }
}
