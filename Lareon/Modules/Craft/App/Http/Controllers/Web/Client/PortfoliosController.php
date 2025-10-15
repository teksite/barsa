<?php

namespace Lareon\Modules\Craft\App\Http\Controllers\Web\Client;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\CMS\App\Models\User;
use Lareon\Modules\Craft\App\Http\Controllers\Controller;
use Lareon\Modules\Craft\App\Models\Group;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;

class PortfoliosController extends Controller
{
    public function __construct(public SeoGeneratorLogic $seo)
    {
    }

    public function index()
    {
        $page = Page::where('label', 'portfolios index')->first() ?? null;
        $seo = $page ? $this->seo->generate($page)->result : null;
        $groups = Group::query()->whereHas('portfolios')->get();
        $authors = User::query()->whereHas('portfolios')->get();
        $g= request()->get('group' , null);
        $a= request()->get('author' , null);
        $portfolios = Portfolio::query()->when($g, function (Builder $q) use ($g) {
            $q->whereHas('group', function (Builder $q) use ($g) {
                return$q->where('title', $g);
            });
        })->when($a, function (Builder $q) use ($a) {
            $q->whereHas('user', function (Builder $q) use ($a) {
                return$q->where('name', $a);
            });
        })->paginate(25);

        return view('pages.portfolios.index', compact('seo', 'page', 'portfolios', 'groups' ,'authors'));
    }

    public function show(Portfolio $portfolio)
    {
        $seo = $this->seo->generate($portfolio)->result;
        return view('pages.portfolios.show', compact('portfolio', 'seo'));
    }
}
