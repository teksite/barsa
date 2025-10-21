<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Client\Platform;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Blog\App\Models\Post;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Models\PlatformPage;

class PlatformPagesController extends Controller
{

    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page=Page::where('label','platform-index')->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;

        return view('pages.systems.platform.index',compact('seo' ,'page'));
    }

    public function show(PlatformPage $page)
    {
        $seo =$this->seo->generate($post)->result;
        return View::first(["pages.systems.platform.templates.$page->template", 'pages.pages.show'] ,compact('page' , 'seo'));
    }
}
