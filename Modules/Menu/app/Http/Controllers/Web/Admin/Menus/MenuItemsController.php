<?php

namespace Modules\Menu\Http\Controllers\Web\Admin\Menus;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Menu\Http\Controllers\Services\MenuItemsServices;
use Modules\Menu\Http\Controllers\Services\MenusServices;
use Modules\Menu\Http\Requests\Admin\NewMenuItemRequest;
use Modules\Menu\Http\Requests\Admin\UpdateMenuItemRequest;
use Modules\Menu\Models\Menu;

class MenuItemsController extends Controller
{
    public function __construct(public MenuItemsServices $menuItemsServices)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware(['can:menu-read' , 'can:menu-edit']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Menu $menu)
    {
        $result = $this->menuItemsServices->getAllMenuItems($menu);
        $items=$result->data;
        return view('menu::pages.admin.menus.items.index' ,compact('menu','items'));
    }



    public function store(NewMenuItemRequest $request , Menu $menu): RedirectResponse
    {
        $result = $this->menuItemsServices->registerMenuItem($request->validated() , $menu);

        return WebResponse::byResult($result, 'admin.appearance.menus.items.index')->routeParams($menu)->go();
    }


    public function update(UpdateMenuItemRequest $request, Menu $menu): RedirectResponse
    {
        $result = $this->menuItemsServices->changeMenuItems($request->validated() , $menu);

        return WebResponse::byResult($result, 'admin.appearance.menus.items.index')->routeParams($menu)->go();
    }

}
