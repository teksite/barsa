<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\SeoRobotServices;
use Modules\Main\Http\Requests\Admin\UpdateRobotFileRequest;
use Modules\Main\Http\Requests\Admin\UpdateRoleRequest;
use Modules\Main\Services\Facade\WebResponse;

class RobotDotTxtController extends Controller implements HasMiddleware
{
    public function __construct(public SeoRobotServices $services)
    {
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:seo-edit'),
        ];
    }

    public function edit()
    {
        $results = $this->services->getFileRobotContent();
        $content=$results->data;

        return view('main::pages.admin.seo.robot',compact('content'));
    }


    public function update(UpdateRobotFileRequest $request): RedirectResponse
    {
        $result = $this->services->changeFileRobotContent($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.seo.robot.edit')->routeParams($result->data)->go();
    }
}
