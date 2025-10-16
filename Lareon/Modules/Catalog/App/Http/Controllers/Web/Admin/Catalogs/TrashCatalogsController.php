<?php

namespace Lareon\Modules\Catalog\App\Http\Controllers\Web\Admin\Catalogs;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Catalog\App\Http\Controllers\Controller;
use Lareon\Modules\Catalog\App\Logic\CatalogLogic;
use Teksite\Lareon\Facade\WebResponse;

class TrashCatalogsController extends Controller implements HasMiddleware
{
    public function __construct(public CatalogLogic $logic)
    {

    }
    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.catalog.delete'),
            new Middleware('can:admin.catalog.trash' ,only:['prune','flush']),
        ];
    }

    public function index()
    {
        $catalogs =$this->logic->getTrashes()->result;
        return view('catalog::admin.pages.catalogs.trash', compact('catalogs'));
    }


    public function reinstate($id)
    {
        $result = $this->logic->restoreOne($id);
        return WebResponse::byResult($result, route('admin.catalogs.trash.index'))->go();
    }


    public function prune($id)
    {
        $result = $this->logic->wipeOne($id);
        return WebResponse::byResult($result, route('admin.catalogs.trash.index'))->go();
    }

    public function restore()
    {
        $result = $this->logic->restoreAll();
        return WebResponse::byResult($result, route('admin.catalogs.index'))->go();
    }


    public function flush()
    {
        $result = $this->logic->wipeAll();
        return WebResponse::byResult($result, route('admin.catalogs.index'))->go();
    }

}
