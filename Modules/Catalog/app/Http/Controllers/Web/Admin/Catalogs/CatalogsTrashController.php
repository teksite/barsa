<?php

namespace Modules\Catalog\Http\Controllers\Web\Admin\Catalogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Catalog\Http\Logics\CatalogsLogic;
use Modules\Main\Services\Facade\WebResponse;

class CatalogsTrashController extends Controller implements HasMiddleware
{
    public function __construct(public CatalogsLogic $logic)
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
        $res =$this->logic->getAllTrashes();
        $catalogs=$res->data;

        return view('catalog::pages.admin.catalogs.trash',compact('catalogs'));
    }


    public function undo($id): RedirectResponse
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, 'admin.catalogs.trash.index')->go();
    }


    public function prune($id): RedirectResponse
    {
        $result = $this->logic->deleteOne($id);
        return WebResponse::byResult($result, 'admin.catalogs.trash.index')->go();
    }


    public function restore(): RedirectResponse
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, 'admin.catalogs.index')->go();
    }

    public function flush(): RedirectResponse
    {
        $result = $this->logic->deleteAll();
        return WebResponse::byResult($result, 'admin.catalogs.index')->go();
    }

}
