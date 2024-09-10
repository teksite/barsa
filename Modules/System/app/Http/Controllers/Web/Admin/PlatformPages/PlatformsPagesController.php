<?php

namespace Modules\System\Http\Controllers\Web\Admin\PlatformPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\System\Http\Controllers\Services\PlatformPagesServices;
use Modules\System\Http\Requests\Admin\NewPlatformPageRequest;
use Modules\System\Http\Requests\Admin\UpdatePlatformPageRequest;
use Modules\System\Models\PlatformPage;

class PlatformsPagesController extends Controller implements HasMiddleware
{

    public function __construct(public PlatformPagesServices  $services)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:software-read'),
            new Middleware('can:software-create', except: ['index']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllPages();
        $pages = $results->data;

        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;

        return view('system::pages.admin.platform_pages.index', compact('pages','trashCount'));
    }


    public function create()
    {
        return view('system::pages.admin.platform_pages.create');
    }


    public function store(NewPlatformPageRequest $request)
    {
        $result = $this->services->registerPage($request->validated());
        return WebResponse::redirect()->byResult($result, 'admin.platforms.platformPages.edit')->routeParams($result->data)->go();

    }


    public function show(PlatformPage $page)
    {
        return redirect($page->path());
    }


    public function edit(PlatformPage $page)
    {

        return view('system::pages.admin.platform_pages.edit', compact('page'));
    }


    public function update(UpdatePlatformPageRequest $request ,PlatformPage $page): RedirectResponse
    {
        $meta=[
            'faq'=>$request->faq ,
            'benefits'=>$request->benefits,
            'plugins'=>$request->plugins,
        ];

        $result = $this->services->changePage($request->validated(), $page ,$meta);
        return WebResponse::byResult($result, 'admin.platforms.platformPages.edit')->routeParams($page)->go();
    }


    public function destroy(PlatformPage $page)
    {
        $result = $this->services->destroyPage($page);
        return WebResponse::redirect()->byResult($result, 'admin.platforms.platformPages.index')->go();
    }
}
