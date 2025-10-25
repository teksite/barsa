<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Client\Softwares;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Models\Software;
use Lareon\Modules\System\App\Models\Solution;

class SoftwareController extends Controller
{
    public function index()
    {

   }

    public function show(Solution $solution ,Software $software)
    {
        $seo =  (new SeoGeneratorLogic())->generate($software)->result;

        return View::first( ['pages.system.software.templates.' . $solution->template, 'pages.system.software.show'],
            compact('solution','software' ,'seo')
        );
    }
}
