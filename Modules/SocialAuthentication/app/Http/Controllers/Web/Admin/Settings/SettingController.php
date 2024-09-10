<?php

namespace Modules\SocialAuthentication\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\PermissionsServices;
use Modules\Main\Services\Facade\WebResponse;
use Modules\SocialAuthentication\Http\Controllers\Services\AuthenticationsSettingsServices;
use Modules\SocialAuthentication\Http\Requests\Admin\AuthnticationsTypesRequest;
use Modules\SocialAuthentication\Http\Requests\Admin\UpdateAuthnticationTypeRequest;

class SettingController extends Controller implements HasMiddleware
{
    public function __construct(public AuthenticationsSettingsServices $authenticationsServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }
    public function edit(AuthnticationsTypesRequest $request)
    {
        $results = $this->authenticationsServices->getSettingsType($request->validated());
        $data=$results->data;
        return view('socialauthentication::pages.admin.edit' ,compact('data'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAuthnticationTypeRequest $request): RedirectResponse
    {
        $result = $this->authenticationsServices->changeSettingsType($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.settings.socialAuth.edit')->routeParams(['type'=>$request->type])->go();
    }


}
