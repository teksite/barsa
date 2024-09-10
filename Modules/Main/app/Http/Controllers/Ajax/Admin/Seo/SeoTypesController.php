<?php

namespace Modules\Main\Http\Controllers\Ajax\Admin\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Main\Http\Controllers\Services\SeoTypesSertvices;
use Modules\Main\Http\Requests\Admin\getSeoTypeRequest;
use Modules\Main\Services\Facade\apiResponse;

class SeoTypesController extends Controller
{
    public function __construct(public SeoTypesSertvices $service)
    {
    }

    public function get(getSeoTypeRequest $request)
    {
        $result = $this->service->getView($request->validated());
        return apiResponse::response()->byResult($result)->reply();

    }
}
