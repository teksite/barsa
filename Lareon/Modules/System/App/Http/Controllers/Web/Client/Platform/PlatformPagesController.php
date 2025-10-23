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


    public function index()
    {
        $page=Page::where('label','platform-index')->first() ?? null;
        $seo = $page ? (new SeoGeneratorLogic())->generate($page)->result : null;

        return view('pages.systems.platform.index',compact('seo' ,'page'));
    }

    public function show(PlatformPage $page)
    {
        $seo =  (new SeoGeneratorLogic())->generate($page)->result;
        $extra = $page->getMeta() ?? [];
        return View::first(
            ['pages.system.platform.templates.' . $page->template, 'pages.system.platform.show'],
             compact('page', 'extra', 'seo')
        );
    }
}
