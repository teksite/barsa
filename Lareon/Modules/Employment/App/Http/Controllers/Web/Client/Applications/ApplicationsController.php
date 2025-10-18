<?php

namespace Lareon\Modules\Employment\App\Http\Controllers\Web\Client\Applications;

use Illuminate\Http\Request;
use Lareon\Modules\Employment\App\Http\Controllers\Controller;
use Lareon\Modules\Employment\App\Http\Requests\NewApplicationRequest;
use Lareon\Modules\Employment\App\Logic\ApplicationLogic;
use Teksite\Lareon\Facade\WebResponse;

class ApplicationsController extends Controller
{
    public function __construct(public ApplicationLogic $logic)
    {
    }


    public function store(NewApplicationRequest $request)
    {
        $result= $this->logic->register($request->validated());
        return WebResponse::redirect()->byResult($result)->go();
    }
}
