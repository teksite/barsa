<?php

namespace Modules\Catalog\Http\Controllers\Web\Admin\Catalogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Catalog\Http\Logics\CatalogsLogic;
use Modules\Catalog\Http\Requests\Admin\CatalogRequest;
use Modules\Catalog\Models\Catalog;
use Modules\Main\Services\Facade\WebResponse;

class CatalogsController extends Controller implements HasMiddleware
{
    public function __construct(public CatalogsLogic $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:catalog-read'),
            new Middleware('can:catalog-create', only: ['create', 'store']),
            new Middleware('can:catalog-edit', only: ['edit', 'update']),
            new Middleware('can:catalog-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $result = $this->services->getAllCatalogs();
        $catalogs=$result->data;

        $res=$this->services->trashesCount();
        $trashCount=$res->data;
        return view('catalog::pages.admin.catalogs.index', compact('catalogs', 'trashCount'));
    }


    public function create()
    {
        return view('catalog::pages.admin.catalogs.create');
    }


    public function store(CatalogRequest $request)
    {
        $result = $this->services->registerCatalog($request->validated());

        return WebResponse::byResult($result, 'admin.catalogs.edit')->params($result->data)->go();

    }


    public function show(Catalog $catalog)
    {
        abort(404);
    }


    public function edit(Catalog $catalog)
    {
        return view('catalog::pages.admin.catalogs.edit', compact('catalog'));
    }


    public function update(CatalogRequest $request, Catalog $catalog)
    {
        $result = $this->services->changeCatalog($request->validated(), $catalog);
        return WebResponse::redirect()->byResult($result, 'admin.catalogs.edit')->params($catalog)->go();
    }


    public function destroy(Catalog $catalog)
    {
        $result = $this->services->destroyCatalog($catalog);
        return WebResponse::redirect()->byResult($result, 'admin.catalogs.index')->go();
    }

}
