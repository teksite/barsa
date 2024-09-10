<?php

namespace Modules\Catalog\Http\Controllers\Web\Admin\Catalogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Catalog\Http\Controllers\Services\CatalogsServices;
use Modules\Main\Services\Facade\WebResponse;
use Modules\Page\Http\Controllers\Services\PagesServices;

class CatalogsTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CatalogsServices $services)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:catalog-force-delete'),
        ];
    }

    public function index()
    {
        $res =$this->services->getAllTrashes();
        $catalogs=$res->data;

        return view('catalog::pages.admin.catalogs.trash',compact('catalogs'));
    }

    /**
     * restore one instance from trash
     */
    public function undo($id): RedirectResponse
    {
        $result = $this->services->restoreOne($id);
        return WebResponse::byResult($result, 'admin.catalogs.trash.index')->go();
    }

    /**
     * delete one instance from DB
     */
    public function prune($id): RedirectResponse
    {
        $result = $this->services->deleteOne($id);
        return WebResponse::byResult($result, 'admin.catalogs.trash.index')->go();
    }

    /**
     *  restore all instances.
     */
    public function restore(): RedirectResponse
    {
        $result = $this->services->restoreAll();
        return WebResponse::byResult($result, 'admin.catalogs.index')->go();
    }

    /**
     * delete all instances.
     */
    public function flush(): RedirectResponse
    {
        $result = $this->services->deleteAll();
        return WebResponse::byResult($result, 'admin.catalogs.index')->go();
    }


}
