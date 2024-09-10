<?php

namespace Modules\Main\Http\Controllers\Services;

use Illuminate\Support\Facades\Artisan;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Models\Setting;
use Modules\Main\Models\Tag;


class SettingsServices
{
    public function getSetting(string $key, bool $create = false)
    {
        return app(ServiceWrapper::class)(
            fn() => $create ? Setting::query()->firstOrCreate(['key' => $key], ['value' => [], 'stance' => 'off']) : Setting::query()->firstWhere('key', $key)
        );
    }

    public function updateSettings(array $inputs, string $key): ServiceResult
    {
        return app(ServiceWrapper::class)(function () use ($key, $inputs) {
            $stance = $inputs['stance'] ?? 'off';
            unset($inputs['stance']);
            $raw = Setting::query()->firstWhere('key', $key);
            $raw->update(['value' => $inputs, 'stance' => $stance]);
            return $raw;
        }
        );
    }

    public function reset(): ServiceResult
    {
        return app(ServiceWrapper::class)(function () {
                Artisan::call('app:refresh');
        }
        );
    }
}
