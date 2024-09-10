<?php

namespace Modules\Employment\Http\Controllers\Web\Client\Demands;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Employment\Http\Controllers\Services\DemandsServices;
use Modules\Employment\Http\Requests\Client\NewDemandRequest;
use Modules\Main\Services\Facade\WebResponse;

class JobDemandsController extends Controller
{
    public function __construct(public DemandsServices $services)
    {
    }


    public function store(NewDemandRequest $request): RedirectResponse
    {
        $result= $this->services->registerDemand($request->validated());
        return WebResponse::redirect()->byResult($result)->go();
    }
}
