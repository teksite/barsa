<?php

namespace Lareon\Modules\Theme\App\Http\Controllers\Web\Client\Pages;

use App\Jobs\ResizeImageJob;
use Illuminate\Http\Request;
use Lareon\Modules\Craft\App\Models\Portfolio;
use Lareon\Modules\Page\App\Models\Page;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\Tag\App\Models\Tag;
use Lareon\Modules\Testimonial\App\Models\Testimonial;
use Lareon\Modules\Theme\App\Http\Controllers\Controller;
use Lareon\Modules\Theme\App\Logic\SearchLogic;

class SearchController extends Controller
{
    public function __construct(public SearchLogic $logic)
    {
    }

    public function search(Request $request)
    {
        $page = Page::where('label', 'search-page')->first() ?? null;
        $seo = $page ? (new SeoGeneratorLogic())->generate($page)->result : null;


        $keyword = $request->has('q') ? $request->input('q') : null;
        $label = $request->has('label') ? $request->input('label') : null;
        $result = $keyword ? (new SearchLogic())->search($keyword, $label)->result : [];


        return view('pages.search', compact('seo', 'page', 'result'));
    }
}
