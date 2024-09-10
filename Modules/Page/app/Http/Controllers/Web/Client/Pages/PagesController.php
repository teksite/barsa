<?php

namespace Modules\Page\Http\Controllers\Web\Client\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Modules\Page\Models\page;

class PagesController extends Controller
{
    public function show(page $page)
    {
        $seo = $page->generateSeo();
        return View::first(["pages.pages.templates.$page->template", 'pages.pages.show'], compact('page' ,'seo'));
    }


}
