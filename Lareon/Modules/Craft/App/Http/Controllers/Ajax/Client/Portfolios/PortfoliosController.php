<?php

namespace Lareon\Modules\Craft\App\Http\Controllers\Ajax\Client\Portfolios;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Lareon\Modules\Craft\App\Http\Controllers\Controller;
use Lareon\Modules\Craft\App\Http\Resources\PortfolioResource;
use Lareon\Modules\Craft\App\Models\Portfolio;

class PortfoliosController extends Controller
{
    public function get(request $request ,string|int $id)
    {
        $portfolio = Portfolio::with('user')->findOrFail($id);

        return new PortfolioResource($portfolio);
    }

    public function getMore(request $request)
    {
        $portfolios = Portfolio::with('user')
            ->when($request->has('user'), function (Builder $query) use ($request) {
                $query->where('user_id', $request->user);
            })
            ->offset($request->offset ?? 0)
            ->limit(15)
            ->get();

        return PortfolioResource::collection($portfolios);
    }
}
