<?php

namespace Lareon\Modules\Questionnaire\App\Http\Controllers\Ajax\Admin\Inboxes;

use Illuminate\Http\Request;
use Lareon\Modules\Questionnaire\App\Http\Controllers\Controller;
use Lareon\Modules\Questionnaire\App\Logic\AnalyticInboxLogic;
use Teksite\Lareon\Facade\JsonResponse;

class AnalyticsController extends Controller
{
    public function __construct(public AnalyticInboxLogic $logic)
    {
    }
    public function get(Request $request)
    {
        $res=$this->logic->getForChart($request->get('fromDate'), $request->get('toDate'), $request->get('range' ,'day'));
        return JsonResponse::byResult($res)->reply();
    }
}
