<?php

namespace Modules\Newsletter\Http\Controllers\Web\Client\Newsletters;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Main\Services\Facade\apiResponse;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Newsletter\Http\Controllers\Services\NewsletterService;
use Modules\Newsletter\Http\Requests\Client\NewApiMailRequest;
use Modules\Newsletter\Http\Requests\Client\NewMailRequest;

class NewsletterController extends Controller
{
    public function __construct(public NewsletterService $service)
    {
    }

    public function store(NewApiMailRequest $request)
    {
       $result=$this->service->registerMail($request->validated());
       return apiResponse::response()->byResult($result)->reply();
    }

}
