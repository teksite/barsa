<?php

namespace Lareon\Modules\Service\App\Http\Controllers\Web\Client\Service;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\Service\App\Http\Controllers\Controller;
use Lareon\Modules\Service\App\Models\Service;

class ServicesController extends Controller
{

    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page=Page::where('label','services index')?->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;
        $services=Service::query()->paginate(config('handler-settings.client-pagination' , 25));


        return view('pages.services.index',compact('seo' ,'page' ,'services'));
    }


    public function show(Service $service)
    {
        $seo = (new SeoGeneratorLogic())->generate($service)->result;
        $portfolios=$service->randomPortfolios(8);

        return View::first(["pages.services.templates.$service->template", 'pages.services.show'], compact('service'  ,'seo' ,'portfolios'));
    }


}
