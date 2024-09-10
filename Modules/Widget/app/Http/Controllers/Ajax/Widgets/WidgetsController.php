<?php

namespace Modules\Widget\Http\Controllers\Ajax\Widgets;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Services\Facade\apiResponse;
use Modules\Widget\Http\Controllers\Services\ParserWidgetsServices;
use Modules\Widget\Http\Requests\Client\ParsingWidgetRequest;
use Modules\Widget\Models\Widget;

class WidgetsController extends Controller
{
    public function __construct(public ParserWidgetsServices $service)
    {
    }

    public function parser(ParsingWidgetRequest $request)
    {
        $result =$this->service->parsing($request->validated());

        return apiResponse::response()->byResult($result)->reply();


   }
}
