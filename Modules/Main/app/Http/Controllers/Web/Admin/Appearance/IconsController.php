<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Appearance;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class IconsController extends Controller
{

    public function index()
    {
        return view('main::pages.admin.appearance.icons-index');
    }

}
