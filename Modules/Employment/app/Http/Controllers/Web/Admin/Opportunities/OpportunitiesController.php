<?php

namespace Modules\Employment\Http\Controllers\Web\Admin\Opportunities;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Employment\Http\Controllers\Services\OpportunitiesServices;
use Modules\Employment\Http\Requests\Admin\NewOpportunityRequest;
use Modules\Employment\Http\Requests\Admin\UpdateOpportunityRequest;
use Modules\Employment\Models\OccupationOpportunity;
use Modules\Main\Services\Facade\WebResponse;

class OpportunitiesController extends Controller implements HasMiddleware
{
    public function __construct(public OpportunitiesServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:job-opportunity-read'),
            new Middleware('can:job-opportunity-create', only: ['create', 'store']),
            new Middleware('can:job-opportunity-edit', only: ['edit', 'update']),
            new Middleware('can:job-opportunity-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllOpportunities();
        $opportunities = $results->data;
        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;
        return view('employment::pages.admin.opportunities.index', compact('opportunities', 'trashCount'));
    }


    public function create()
    {
        return view('employment::pages.admin.opportunities.create');
    }


    public function store(NewOpportunityRequest $request): RedirectResponse
    {
        $result = $this->services->registerOpportunity($request->validated());
        return WebResponse::byResult($result, 'admin.occupations.opportunities.edit')->routeParams($result->data)->go();
    }


    public function show(OccupationOpportunity $opportunities)
    {
        abort(404);
    }


    public function edit(OccupationOpportunity $opportunity)
    {
        return view('employment::pages.admin.opportunities.edit', compact('opportunity'));
    }


    public function update(UpdateOpportunityRequest $request, OccupationOpportunity $opportunity): RedirectResponse
    {
        $result = $this->services->changeOpportunity($request->validated(), $opportunity);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.opportunities.edit')->routeParams($result->data)->go();
    }


    public function destroy(OccupationOpportunity $opportunity)
    {
        $result = $this->services->destroyOpportunity($opportunity);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.opportunities.index')->go();
    }
}
