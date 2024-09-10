<?php

namespace Modules\Employment\Http\Controllers\Web\Admin\Demands;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Employment\Http\Controllers\Services\DemandsServices;
use Modules\Employment\Http\Requests\Admin\UpdateDemendRequest;
use Modules\Employment\Models\OccupationDemand;
use Modules\Main\Services\Facade\WebResponse;

class DemandsController extends Controller implements HasMiddleware
{
    public function __construct(public DemandsServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:job-demand-read'),
            new Middleware('can:job-demand-create', only: ['create', 'store']),
            new Middleware('can:job-demand-edit', only: ['edit', 'update']),
            new Middleware('can:job-demand-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllDemands();
        $demands = $results->data;
        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;
        return view('employment::pages.admin.demands.index', compact('demands', 'trashCount'));
    }


    public function create()
    {
       abort(404);
    }


    public function store(Request $request): RedirectResponse
    {
        abort(404);

    }


    public function show(OccupationDemand $demand)
    {
        if (!$demand->read_at) $this->services->changeDemand(['read_at'=>now()], $demand);
        return view('employment::pages.admin.demands.show', compact('demand'));
    }


    public function edit(OccupationDemand $demand)
    {
        if (!$demand->read_at) $this->services->changeDemand(['read_at'=>now()], $demand);
        return view('employment::pages.admin.demands.edit', compact('demand'));
    }


    public function update(UpdateDemendRequest $request,OccupationDemand $demand): RedirectResponse
    {
        $result = $this->services->changeDemand($request->validated(), $demand);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.demands.edit')->routeParams($demand)->go();
    }


    public function destroy(OccupationDemand $demand)
    {
        $result = $this->services->destroyDemand($demand);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.demands.index')->go();
    }
}
