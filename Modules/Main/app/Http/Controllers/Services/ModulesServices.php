<?php

namespace Modules\Main\Http\Controllers\Services;

use Illuminate\Support\Facades\Artisan;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Tag;
use Nwidart\Modules\Facades\Module;


class ModulesServices
{
    public function getAllModules(): ServiceResult
    {
        return app(ServiceWrapper::class)(fn() => Module::all());
    }

    public function enableModule(string $module): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($module) {
            $module = Module::find($module);
            $module->enable();
        }, hasTransaction: false);
    }

    public function disableModule(string $module): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($module) {
            $module = Module::find($module);
            if (Module::canDisable($module)) {
                $module->disable();
            }
        }, hasTransaction: false);
    }

    public function deleteModule(string $module): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($module) {
            $module = Module::find($module);
            if (Module::canDelete($module)) {
                $module->delete();
            }
        }, hasTransaction: false);
    }
}
