<?php

namespace Modules\Main\Http\Controllers\Web\Admin\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Http\Controllers\Services\SitemapServices;
use Modules\Main\Services\Facade\WebResponse;

class SitemapController extends Controller implements HasMiddleware
{
    public function __construct(public SitemapServices $services)
    {
    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:seo-edit'),
        ];
    }
    public function index()
    {
        $this->services->makeSitemapsDir();
        return view('main::pages.admin.seo.sitemap');
    }


    public function generate()
    {
        $result =$this->services->generateSitemaps();
        return WebResponse::redirect()->byResult($result)->go();


    }

}
