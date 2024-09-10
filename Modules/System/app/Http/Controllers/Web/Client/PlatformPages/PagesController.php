<?php

namespace Modules\System\Http\Controllers\Web\Client\PlatformPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Modules\Main\Traits\Seo\SeoGenerator;
use Modules\System\Models\PlatformPage;

class PagesController extends Controller
{
    use SeoGenerator;

    public function index()
    {
        $seo =$this->generateSeo([
            'seo_type'=>'webPage',
            'title'=>'سیستم ساز' . ' - ' .config('app.name'),
            'description'=>'سیستم ساز برسا اولین پلتفرم کم/بدون کد در ایران که می توان با آن انواع سستم های اطلاعتی سازمانی را طراحی و توسعه داد',
            'featured_image'=>'/uploads/images/software/platform/landing-page-cover-system.jpg',
            'breadcrumb'=>[
                'سیستم ساز'=>route('platforms.pages.index')
            ],
        ]);
        return view('pages.systems.platform_pages.index' ,compact('seo'));
    }
    public function show(PlatformPage $page)
    {
        $seo = $page->generateSeo();
        $meta=$page->metaArray();
        return View::first(["pages.systems.platform_pages.templates.$page->template", 'pages.pages.show'], compact('page' ,'seo' ,'meta'));
    }

}
