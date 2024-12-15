<?php

namespace Modules\Employment\Http\Controllers\Web\Admin\Demands;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Employment\Http\Logics\DemandsLogic;
use Modules\Employment\Http\Requests\Admin\DemandRequest;
use Modules\Employment\Models\Demand;
use Modules\Employment\Models\Opportunity;
use Modules\Main\Services\Facade\WebResponse;

class DemandsController extends Controller implements HasMiddleware
{
    public function __construct(public DemandsLogic $logic)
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

    public function index(Request $request)
    {

        $trash = $this->logic->trashesCount();
        $trashCount = $trash->data;

        if ($id = $request->opportunity) {
            $opportunity = Opportunity::findOrFail($id);
            $demands = $this->logic->getAllDemandsByOpportunity($opportunity)->data;
            return view('employment::pages.admin.demands.index', compact('demands', 'trashCount' ,'opportunity'));

        } else {
            $results = $this->logic->getAllDemands();
            $demands = $results->data;
            return view('employment::pages.admin.demands.index', compact('demands', 'trashCount'));

        }

    }


    public function create()
    {
        abort(404);
    }


    public function store(Request $request)
    {
        abort(404);
    }


    public function show(Demand $demand)
    {
        if (!$demand->read_at) $this->logic->changeDemand(['read_at'=>now()], $demand);
        return view('employment::pages.admin.demands.show', compact('demand'));
    }


    public function edit(Demand $demand)
    {
        if (!$demand->read_at) $this->logic->changeDemand(['read_at'=>now()], $demand);
        return view('employment::pages.admin.demands.edit', compact('demand'));
    }


    public function update(DemandRequest $request,Demand $demand)
    {
        $result = $this->logic->changeDemand($request->validated(), $demand);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.demands.edit')->params($demand)->go();
    }


    public function destroy(Demand $demand)
    {
        $result = $this->logic->destroyDemand($demand);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.demands.index')->go();
    }
}
