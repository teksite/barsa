<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Artisan;
use Modules\Main\Http\Controllers\Services\ModulesServices;
use Modules\Main\Services\Facade\WebResponse;
use Nwidart\Modules\Facades\Module;

class ModulesController extends Controller
{

    public function __construct(public ModulesServices $modulesServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }

    public function index()
    {
        $res = $this->modulesServices->getAllModules();
        $modules = $res->data;
        return view('main::pages.admin.settings.modules', compact('modules'));
    }


    public function enable(string $module)
    {
        $res = $this->modulesServices->enableModule($module);
        return WebResponse::byResult($res, 'admin.modules.index' ,successMessage:__('module :title is enabled successfully' ,['title'=>$module]))->go();
    }


    public function disable(string $module)
    {
        $res = $this->modulesServices->disableModule($module);
        return WebResponse::byResult($res, 'admin.modules.index' ,successMessage:__('module :title is disables successfully' ,['title'=>$module]))->go();
    }


    public function delete(string $module)
    {

        $res = $this->modulesServices->deleteModule($module);

        return WebResponse::byResult($res, 'admin.modules.index' ,successMessage:__('module :title is deleted successfully' ,['title'=>$module]))->go();
    }


    public function wipe(Request $request)
    {
        return view('main::edit');
    }


}
