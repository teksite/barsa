<?php

namespace Modules\Employment\Http\Controllers\Web\Admin\Opportunities;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Employment\Http\Logics\OpportunitiesLogic;
use Modules\Employment\Http\Requests\Admin\OpportunityRequest;
use Modules\Employment\Models\Opportunity;
use Modules\Main\Services\Facade\WebResponse;

class OpportunitiesController extends Controller implements HasMiddleware
{
    public function __construct(public OpportunitiesLogic $logic)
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
        $results = $this->logic->getAllOpportunities();
        $opportunities = $results->data;

        $trash = $this->logic->trashesCount();
        $trashCount = $trash->data;
        return view('employment::pages.admin.opportunities.index', compact('opportunities', 'trashCount'));
    }


    public function create()
    {
        return view('employment::pages.admin.opportunities.create');
    }


    public function store(OpportunityRequest $request)
    {
        $result = $this->logic->registerOpportunity($request->validated());
        return WebResponse::byResult($result, 'admin.occupations.opportunities.edit')->params($result->data)->go();
    }


    public function show(Opportunity $opportunities)
    {
        abort(404);
    }


    public function edit(Opportunity $opportunity)
    {
        return view('employment::pages.admin.opportunities.edit', compact('opportunity'));
    }


    public function update(OpportunityRequest $request, Opportunity $opportunity)
    {
        $result = $this->logic->changeOpportunity($request->validated(), $opportunity);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.opportunities.edit')->params($opportunity)->go();
    }


    public function destroy(Opportunity $opportunity)
    {
        $result = $this->logic->destroyOpportunity($opportunity);
        return WebResponse::redirect()->byResult($result, 'admin.occupations.opportunities.index')->go();
    }
}
