<?php

namespace Lareon\Modules\Catalog\App\Http\Controllers\Web\Admin\Catalogs;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Lareon\Modules\Catalog\App\Http\Controllers\Controller;
use Lareon\Modules\Catalog\App\Http\Requests\Admin\NewCatalogRequest;
use Lareon\Modules\Catalog\App\Http\Requests\Admin\UpdateCatalogRequest;
use Lareon\Modules\Catalog\App\Logic\CatalogLogic;
use Lareon\Modules\Catalog\App\Models\Catalog;
use Teksite\Lareon\Facade\WebResponse;

class CatalogsController extends Controller implements HasMiddleware
{
    public function __construct(public CatalogLogic $logic)
    {
    }

    public static function middleware()
    {
        return [
            new Middleware('can:admin.catalog.read'),
            new Middleware('can:admin.catalog.create', only: ['create', 'store']),
            new Middleware('can:admin.catalog.edit', only: ['edit', 'update']),
            new Middleware('can:admin.catalog.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catalogs = $this->logic->get()->result;
        $count = $this->logic->trashCount()->result;

        return view('catalog::admin.pages.catalogs.index', compact('catalogs' ,'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('catalog::admin.pages.catalogs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewCatalogRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res ,route('admin.catalogs.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Catalog $catalog)
    {
        return redirect($catalog?->file);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Catalog $catalog)
    {
        return view('catalog::admin.pages.catalogs.edit', compact('catalog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCatalogRequest $request, Catalog $catalog)
    {
        $res = $this->logic->change($request->validated(), $catalog);
        return WebResponse::byResult($res, route('admin.catalogs.edit', $catalog))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catalog $catalog)
    {
        $res = $this->logic->delete($catalog);
        return WebResponse::byResult($res, route('admin.catalogs.index'))->go();
    }
}
