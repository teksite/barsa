<?php

namespace Modules\Theme\Http\Controllers\Web\Admin\HomePageSettings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Theme\Http\Controllers\Services\ThemeServices;
use Modules\Theme\Models\ThemeSetting;

class HomeController extends Controller
{
    public function __construct(public ThemeServices $services)
    {
    }

    public function edit()
    {
        return view('theme::pages.admin.appearance.edit');
    }

    public function update(Request $request)
    {
        $result = $this->services->changeThemeSetting($request->toArray());
        return WebResponse::redirect()->byResult($result)->go();
    }
}
