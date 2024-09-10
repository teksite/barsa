<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;

use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\htaccessFileServices;
use Modules\Main\Http\Requests\Admin\UpdateHtaccessFileRequest;
use Modules\Main\Services\Facade\WebResponse;


class HtAccessFileController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }
    public function __construct(public htaccessFileServices $services)
    {
    }

    public function edit()
    {
        $results = $this->services->getFile();
        $content=$results->data;

        return view('main::pages.admin.settings.htaccess',compact('content'));
    }

    public function update(UpdateHtaccessFileRequest $request)
    {
        $result = $this->services->changeFile($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.settings.htaccess.edit')->go();
    }


}
