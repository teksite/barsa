<?php

namespace Lareon\Modules\Page\App\Http\Controllers\Web\Client\Pages;

use Illuminate\Support\Facades\View;
use Lareon\Modules\Page\App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;

class PagesController extends Controller
{

    public function show(Page $page)
    {
        if ($page->label && in_array($page->labe,['homepage' ,'home-page']) ){
            return redirect()->to('/');
        }
        $seo = (new SeoGeneratorLogic())->generate($page)->result;
        $extra = $page->getMeta();
        return View::first(["pages.pages.templates.$page->template", 'pages.pages.show'], compact('page','extra'  ,'seo'));
    }
}
