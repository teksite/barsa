<?php

namespace Modules\Form\Http\Controllers\Ajax\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Form\Http\Controllers\Services\FormClientServices;
use Modules\Form\Http\Requests\Client\NewFormRegistrationApiRequest;
use Modules\Main\Services\Facade\apiResponse;

class FormRegistrationController extends Controller
{
    public function __construct(public FormClientServices $clientServices)
    {
    }
    public function store(NewFormRegistrationApiRequest $request)
    {
        $result = $this->clientServices->registerNewFormRequest($request->validated());
        return ApiResponse::response()->byResult($result)->reply();
    }
}
