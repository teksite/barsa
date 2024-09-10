<?php

namespace Modules\Form\Http\Controllers\Web\Client\Receives;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Form\Http\Controllers\Services\FormClientServices;
use Modules\Form\Http\Requests\Client\NewFormRegistrationApiRequest;
use Modules\Form\Http\Requests\Client\NewFormRegistrationRequest;
use Modules\Main\Services\Facade\WebResponse;

class ReceivesController extends Controller
{
    public function __construct(public FormClientServices $clientServices)
    {
    }
    public function store(NewFormRegistrationRequest $request)
    {
        $result = $this->clientServices->registerNewFormRequest($request->validated());
        return WebResponse::redirect()->byResult($result)->go();
    }

}
