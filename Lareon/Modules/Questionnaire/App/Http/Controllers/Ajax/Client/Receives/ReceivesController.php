<?php

namespace Lareon\Modules\Questionnaire\App\Http\Controllers\Ajax\Client\Receives;

use Illuminate\Support\Facades\Log;
use Lareon\Modules\Questionnaire\App\Events\NewFormRegisteredEvent;
use Lareon\Modules\Questionnaire\App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Lareon\Modules\Questionnaire\App\Http\Requests\NewRegistrationApiRequest;
use Lareon\Modules\Questionnaire\App\Http\Requests\NewRegistrationRequest;
use Lareon\Modules\Questionnaire\App\Logic\InboxLogic;
use Teksite\Lareon\Facade\JsonResponse;
use Teksite\Lareon\Facade\WebResponse;

class ReceivesController extends Controller
{
    public function __construct(public InboxLogic $logic)
    {
    }

    public function store(NewRegistrationApiRequest $request)
    {
        if (!$request->ajax()) abort(404);

        $res = $this->logic->register($request->form, $request->validated());
        if ($res?->success) {
            try {
                $result = $res->result;
                event(new NewFormRegisteredEvent($result['form'], $result['inbox']));
            } catch (\Exception $exception) {
                Log::error($exception);
            }
        }


        return JsonResponse::byResult($res)->reply();
    }
}
