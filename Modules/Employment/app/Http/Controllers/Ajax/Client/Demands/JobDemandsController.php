<?php

namespace Modules\Employment\Http\Controllers\Ajax\Client\Demands;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Employment\Http\Controllers\Services\DemandsServices;
use Modules\Employment\Http\Requests\Client\NewDemandApiRequest;
use Modules\Main\Services\Facade\apiResponse;
use Modules\Main\Services\Facade\WebResponse;

class JobDemandsController extends Controller
{

    public function __construct(public DemandsServices $services)
    {
    }

    public function store(NewDemandApiRequest $request)
    {
        $result= $this->services->registerDemand($request->validated());
        return apiResponse::response()->byResult($result)->reply();

    }
}
