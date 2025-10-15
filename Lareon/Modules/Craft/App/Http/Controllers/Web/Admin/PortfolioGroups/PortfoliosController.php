<?php

namespace Lareon\Modules\Craft\App\Http\Controllers\Web\Admin\PortfolioGroups;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Craft\App\Http\Controllers\Controller;
use Lareon\Modules\Craft\App\Http\Requests\Admin\NewPortfolioRequest;
use Lareon\Modules\Craft\App\Http\Requests\Admin\UpdatePortfolioRequest;
use Lareon\Modules\Craft\App\Logic\PortfolioLogic;
use Lareon\Modules\Craft\App\Models\Group;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Teksite\Lareon\Facade\WebResponse;

class PortfoliosController extends Controller implements HasMiddleware
{
    public function __construct(public PortfolioLogic $logic)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:admin.portfolio.read'),
            new Middleware('can:admin.portfolio.create', only: ['create', 'store']),
            new Middleware('can:admin.portfolio.edit', only: ['edit', 'update']),
            new Middleware('can:admin.portfolio.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Group $group)
    {
        $portfolios = $this->logic->getByGroup($group)->result;
        return view('craft::admin.pages.portfolios.index', compact('group', 'portfolios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Group $group)
    {
        return view('craft::admin.pages.portfolios.create', compact('group'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewPortfolioRequest $request, Group $group)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('admin.craft.groups.portfolios.edit', [$group, $res->result]))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group, Portfolio $portfolio)
    {
        return $portfolio->path() ? redirect($portfolio->path())->go() : null;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group, Portfolio $portfolio)
    {
        return view('craft::admin.pages.portfolios.edit', compact('group' ,'portfolio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePortfolioRequest $request, Group $group, Portfolio $portfolio)
    {
        $res = $this->logic->change($request->validated() , $portfolio, $group );
        return WebResponse::byResult($res, route('admin.craft.groups.portfolios.edit', [$group ,$portfolio]))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group, Portfolio $portfolio)
    {
        $res = $this->logic->delete($portfolio);
        return WebResponse::byResult($res, route('admin.craft.groups.index'))->go();
    }
}
