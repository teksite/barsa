<?php

namespace Lareon\Modules\Employment\App\Http\Controllers\Ajax\Client\Applications;

use Illuminate\Http\Request;
use Lareon\Modules\Employment\App\Events\NewApplicationEvent;
use Lareon\Modules\Employment\App\Http\Controllers\Controller;
use Lareon\Modules\Employment\App\Http\Requests\NewApplicationApiRequest;
use Lareon\Modules\Employment\App\Logic\ApplicationLogic;
use Teksite\Lareon\Facade\JsonResponse;

class ApplicationsController extends Controller
{
    public function __construct(public ApplicationLogic $logic)
    {
    }

    public function store(NewApplicationApiRequest $request)
    {
        if (!request()->ajax()) abort(404);
        $result= $this->logic->register($request->validated());
        if ($result->success){
            event(new NewApplicationEvent($result->result));
        }
        return JsonResponse::response()->byResult($result)->reply();

    }
}
