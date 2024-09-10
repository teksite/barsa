<?php

namespace Modules\System\Http\Controllers\Web\Client\Solutions;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Modules\System\Models\Software;
use Modules\System\Models\Solution;

class SoftwareController extends Controller
{

    public function show(Solution $solution , Software $software)
    {
        $seo =$software->generateSeo();
        return View::first(["pages.systems.software.templates.$software->template", 'pages.systems.software.show'], compact('solution','software' ,'seo'));
    }

}
