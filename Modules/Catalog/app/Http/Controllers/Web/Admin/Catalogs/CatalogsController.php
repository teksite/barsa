<?php

namespace Modules\Catalog\Http\Controllers\Web\Admin\Catalogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Catalog\Http\Controllers\Services\CatalogsServices;

use Modules\Catalog\Http\Requests\Admin\NewCatalogRequest;
use Modules\Catalog\Http\Requests\Admin\UpdateCatalogRequest;
use Modules\Catalog\Models\Catalog;
use Modules\Main\Services\Facade\WebResponse;

class CatalogsController extends Controller implements HasMiddleware
{
    public function __construct(public CatalogsServices $services)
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


    public function store(NewCatalogRequest $request): RedirectResponse
    {
        $result = $this->services->registerCatalog($request->validated());

        return WebResponse::byResult($result, 'admin.catalogs.edit')->routeParams($result->data)->go();

    }

    /**
     * Show the specified resource.
     */
    public function show(Catalog $catalog)
    {
        abort(404);
    }


    public function edit(Catalog $catalog)
    {
        return view('catalog::pages.admin.catalogs.edit', compact('catalog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCatalogRequest $request, Catalog $catalog): RedirectResponse
    {
        $result = $this->services->changeCatalog($request->validated(), $catalog);
        return WebResponse::redirect()->byResult($result, 'admin.catalogs.edit')->routeParams($result->data)->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catalog $catalog)
    {
        $result = $this->services->destroyCatalog($catalog);
        return WebResponse::redirect()->byResult($result, 'admin.catalogs.index')->go();
    }
}
