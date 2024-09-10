<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\SeoGeneralServices;
use Modules\Main\Http\Requests\Admin\UpdateSeoGeneralRequest;
use Modules\Main\Models\SeoGeneral;
use Modules\Main\Services\Facade\WebResponse;

class GeneralSeoController extends Controller implements HasMiddleware
{
    public function __construct(public SeoGeneralServices $services)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:seo-edit'),
        ];
    }

    public function edit()
    {
        if (!isset(request()->type) || !in_array(request()->type, ['seo_general', 'seo_organization', 'seo_localBusiness']))
            abort(404);

        $result = $this->services->getGeneralSeo(request()->type);
        $seo = $result->data;

        return view('main::pages.admin.seo.general', compact('seo'));
    }


    public function update(UpdateSeoGeneralRequest $request): RedirectResponse
    {
        $result = $this->services->changeGeneralSeo($request->validated());
        return WebResponse::redirect()->byResult($result)->go();
    }

}
