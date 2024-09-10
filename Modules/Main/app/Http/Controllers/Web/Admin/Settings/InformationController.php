<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\Middleware;

class InformationController extends Controller
{
    public function index()
    {
        return view('main::pages.admin.settings.information');
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:app-setting'),
        ];
    }


}
