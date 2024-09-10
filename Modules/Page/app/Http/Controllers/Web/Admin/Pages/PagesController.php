<?php

namespace Modules\Page\Http\Controllers\Web\Admin\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Page\Http\Controllers\Services\PagesServices;
use Modules\Page\Http\Requests\Admin\NewPageRequest;
use Modules\Page\Http\Requests\Admin\UpdatePageRequest;
use Modules\Page\Models\page;

class PagesController extends Controller implements HasMiddleware
{
    public function __construct(public PagesServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:page-read'),
            new Middleware('can:page-create', only: ['create', 'store']),
            new Middleware('can:page-edit', only: ['edit', 'update']),
            new Middleware('can:page-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllPages();
        $pages = $results->data;
        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;
        return view('page::pages.admin.pages.index', compact('pages', 'trashCount'));
    }


    public function create()
    {
        return view('page::pages.admin.pages.create');
    }


    public function store(NewPageRequest $request): RedirectResponse
    {
        $result = $this->services->registerPage($request->validated());
        return WebResponse::byResult($result, 'admin.pages.edit')->routeParams($result->data)->go();
    }


    public function show(Page $page)
    {
        return redirect($page->path());
    }


    public function edit(Page $page)
    {
        return view('page::pages.admin.pages.edit', compact('page'));
    }


    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $result = $this->services->changePage($request->validated(), $page);
        return WebResponse::redirect()->byResult($result, 'admin.pages.edit')->routeParams($result->data)->go();
    }


    public function destroy(Page $page)
    {
        $result = $this->services->destroyPage($page);
        return WebResponse::redirect()->byResult($result, 'admin.pages.index')->go();
    }
}
