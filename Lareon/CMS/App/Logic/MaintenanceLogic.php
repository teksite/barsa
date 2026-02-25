<?php

namespace Lareon\CMS\App\Logic;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Teksite\Authorize\Models\Role;
use Teksite\Handler\Actions\ServiceResult;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Handler\Services\FetchDataService;

class MaintenanceLogic
{
    public function up(): ServiceResult
    {
        return app(ServiceWrapper::class)(function () {
            Artisan::call('up');
        });
    }

    public function down(string $secret): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($secret) {
            Artisan::call('down', ['--secret' => $secret]);
        });
    }
}


