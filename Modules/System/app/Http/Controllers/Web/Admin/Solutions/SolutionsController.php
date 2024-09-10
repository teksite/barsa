<?php

namespace Modules\System\Http\Controllers\Web\Admin\Solutions;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Main\Services\Facade\WebResponse;
use Modules\System\Http\Controllers\Services\SolutionsServices;
use Modules\System\Http\Requests\Admin\NewSolutionRequest;
use Modules\System\Http\Requests\Admin\UpdateSolutionRequest;
use Modules\System\Models\Solution;

class SolutionsController extends Controller implements HasMiddleware
{
    public function __construct(public SolutionsServices $services)
    {

    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:software-read'),
            new Middleware('can:software-create', only: ['create', 'store']),
            new Middleware('can:software-edit', only: ['edit', 'update']),
            new Middleware('can:software-delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $results = $this->services->getAllSolutions();
        $solutions = $results->data;

        $trash = $this->services->trashesCount();
        $trashCount = $trash->data;

        return view('system::pages.admin.solutions.index', compact('solutions', 'trashCount'));
    }


    public function create()
    {
        return view('system::pages.admin.solutions.create');
    }


    public function store(NewSolutionRequest $request): RedirectResponse
    {
        $result = $this->services->registerSolution($request->validated());
        return WebResponse::byResult($result, 'admin.solutions.edit')->routeParams($result->data)->go();
    }


    public function show(Solution $solution)
    {
        return redirect($solution->path());
    }


    public function edit(Solution $solution)
    {
        return view('system::pages.admin.solutions.edit', compact('solution'));
    }


    public function update(UpdateSolutionRequest $request, Solution $solution): RedirectResponse
    {
        $result = $this->services->changeSolution($request->validated(), $solution);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.edit')->routeParams($result->data)->go();
    }


    public function destroy(Solution $solution)
    {
        $result = $this->services->destroySolution($solution);
        return WebResponse::redirect()->byResult($result, 'admin.solutions.index')->go();
    }
}
