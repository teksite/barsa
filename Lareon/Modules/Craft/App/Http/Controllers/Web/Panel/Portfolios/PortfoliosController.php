<?php

namespace Lareon\Modules\Craft\App\Http\Controllers\Web\Panel\Portfolios;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Lareon\Modules\Craft\App\Http\Controllers\Controller;
use Lareon\Modules\Craft\App\Http\Requests\Panel\NewPortfolioRequest;
use Lareon\Modules\Craft\App\Http\Requests\Panel\UpdatePortfolioRequest;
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
            new Middleware('can:panel.portfolio.read'),
            new Middleware('can:panel.portfolio.create', only: ['create', 'store']),
            new Middleware('can:panel.portfolio.edit', only: ['edit', 'update']),
            new Middleware('can:panel.portfolio.delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $portfolios = $this->logic->getByUser(auth()->user())->result;
        return view('craft::panel.pages.portfolios.index', compact('portfolios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('craft::panel.pages.portfolios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewPortfolioRequest $request)
    {
        $res = $this->logic->register($request->validated());
        return WebResponse::byResult($res, route('panel.craft.portfolios.edit', $res->result))->go();
    }

    /**
     * Display the specified resource.
     */
    public function show(Portfolio $portfolio)
    {
        return $portfolio->path() ? redirect($portfolio->path())->go() : null;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Portfolio $portfolio)
    {
        $this->checkOwner($portfolio);
        return view('craft::panel.pages.portfolios.edit', compact('portfolio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePortfolioRequest $request, Portfolio $portfolio)
    {
        $this->checkOwner($portfolio);

        $res = $this->logic->change($request->validated(), $portfolio);
        return WebResponse::byResult($res, route('panel.craft.portfolios.edit', $portfolio))->go();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Portfolio $portfolio)
    {
        $this->checkOwner($portfolio);
        $res = $this->logic->delete($portfolio);
        return WebResponse::byResult($res, route('panel.craft.portfolios.index'))->go();
    }

    protected function checkOwner(Portfolio $portfolio)
    {
        if ($portfolio->user_id != auth()->id()) abort(403);
    }
}
