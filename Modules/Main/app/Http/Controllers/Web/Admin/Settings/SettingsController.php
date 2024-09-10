<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\SettingsServices;
use Modules\Main\Http\Requests\Admin\UpdateSettingsRequest;
use Modules\Main\Services\Facade\WebResponse;

class SettingsController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }
    public function __construct(public SettingsServices $settingsServices)
    {
    }

    public function edit()
    {
        return view('main::pages.admin.settings.settings');
    }

    public function update(UpdateSettingsRequest $request)
    {
//
//        $result =  $this->settingsServices->updateSettings($request->validated());
//        return WebResponse::byResult($result, 'admin.settings.index')->go();
    }

    public function resetSite()
    {
        $this->settingsServices->reset();
        return WebResponse::toRoute('admin.settings.edit')->go();
    }

}
