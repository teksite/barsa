<?php

namespace Modules\Menu\Http\Controllers\Web\Admin\Menus;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Menu\Http\Controllers\Services\MenusServices;
use Modules\Menu\Http\Requests\Admin\NewMenuRequest;
use Modules\Menu\Http\Requests\Admin\UpdateMenuRequest;
use Modules\Menu\Models\Menu;

class MenusController extends Controller implements HasMiddleware
{
    public function __construct(public MenusServices $menusServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:menu-read'),
            new Middleware('can:menu-create', only: ['create', 'store']),
            new Middleware('can:menu-edit', only: ['edit', 'update']),
            new Middleware('can:menu-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->menusServices->getAllMenus();
        $menus=$results->data;
        return view('menu::pages.admin.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->action([MenusController::class,'index']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewMenuRequest $request): RedirectResponse
    {
        $result = $this->menusServices->registerMenu($request->validated());
        return WebResponse::byResult($result, 'admin.appearance.menus.index')->go();
    }

    /**
     * Show the specified resource.
     */
    public function show(Menu $menu)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        return view('menu::pages.admin.menus.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $result = $this->menusServices->changeMenu($request->validated(), $menu);
        return WebResponse::redirect()->byResult($result, 'admin.appearance.menus.edit')->routeParams($result->data)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $result = $this->menusServices->destroyMenu($menu);
        return WebResponse::redirect()->byResult($result, 'admin.appearance.menus.index')->go();
    }
}
